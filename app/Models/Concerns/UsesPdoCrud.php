<?php

namespace App\Models\Concerns;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use PDO;
use Throwable;

/**
 * Provides reusable PDO connection and CRUD/pagination helpers for Eloquent models.
 */
trait UsesPdoCrud
{
    /**
     * Get the active PDO instance for this model's configured connection.
     */
    public static function pdo(): PDO
    {
        return DB::connection(self::modelInstance()->getConnectionName())->getPdo();
    }

    /**
     * Find a single record by primary key via PDO.
     */
    public static function findPdo(int $id): ?object
    {
        $model = self::modelInstance();
        $table = self::quoteIdentifier($model->getTable());
        $primaryKey = self::quoteIdentifier($model->getKeyName());
        $columns = self::selectColumnList($model);

        $stmt = static::pdo()->prepare(
            "SELECT {$columns} FROM {$table} WHERE {$primaryKey} = ? LIMIT 1"
        );
        $stmt->execute([$id]);

        $row = $stmt->fetch(PDO::FETCH_OBJ);

        return is_object($row) ? $row : null;
    }

    /**
     * Paginate records with optional keyword search across searchableColumns() via PDO.
     *
     * @return array{items: list<object>, total: int, currentPage: int, totalPages: int}
     */
    public static function paginatePdo(string $search = '', int $page = 1, int $perPage = 10): array
    {
        $model = self::modelInstance();
        $pdo = static::pdo();
        $table = self::quoteIdentifier($model->getTable());
        $primaryKey = self::quoteIdentifier($model->getKeyName());
        $columns = self::selectColumnList($model);
        $perPage = max(1, $perPage);

        [$whereSql, $bindings] = self::buildSearchWhere($search);

        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM {$table}{$whereSql}");
        $countStmt->execute($bindings);
        $total = (int) $countStmt->fetchColumn();

        $totalPages = max(1, (int) ceil($total / $perPage));
        $currentPage = min(max(1, $page), $totalPages);
        $offset = ($currentPage - 1) * $perPage;

        $stmt = $pdo->prepare(
            "SELECT {$columns} FROM {$table}{$whereSql} ORDER BY {$primaryKey} DESC LIMIT ? OFFSET ?"
        );

        $index = 1;
        foreach ($bindings as $value) {
            $stmt->bindValue($index++, $value, PDO::PARAM_STR);
        }
        $stmt->bindValue($index++, $perPage, PDO::PARAM_INT);
        $stmt->bindValue($index, $offset, PDO::PARAM_INT);

        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_OBJ);

        return [
            'items' => array_values(array_filter($rows, is_object(...))),
            'total' => $total,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
        ];
    }

    /**
     * Insert a record using the model's fillable columns via PDO and return its ID.
     *
     * @param  array<string, mixed>  $data
     */
    public static function insertPdo(array $data): int
    {
        $model = self::modelInstance();
        $attributes = self::onlyFillable($model, $data);

        if ($attributes === []) {
            throw new InvalidArgumentException('No fillable attributes provided for PDO insert.');
        }

        $table = self::quoteIdentifier($model->getTable());
        $columns = implode(', ', array_map(self::quoteIdentifier(...), array_keys($attributes)));
        $placeholders = implode(', ', array_fill(0, count($attributes), '?'));

        $pdo = static::pdo();
        $stmt = $pdo->prepare("INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})");
        $stmt->execute(array_values($attributes));

        return (int) $pdo->lastInsertId();
    }

    /**
     * Update a record by primary key using the model's fillable columns via PDO.
     *
     * @param  array<string, mixed>  $data
     */
    public static function updatePdo(int $id, array $data): bool
    {
        $model = self::modelInstance();
        $attributes = self::onlyFillable($model, $data);

        if ($attributes === []) {
            return false;
        }

        $table = self::quoteIdentifier($model->getTable());
        $primaryKey = self::quoteIdentifier($model->getKeyName());
        $assignments = implode(', ', array_map(
            static fn (string $column): string => self::quoteIdentifier($column).' = ?',
            array_keys($attributes)
        ));

        $values = array_values($attributes);
        $values[] = $id;

        $stmt = static::pdo()->prepare("UPDATE {$table} SET {$assignments} WHERE {$primaryKey} = ?");

        return $stmt->execute($values);
    }

    /**
     * Delete a record by primary key via PDO.
     */
    public static function deletePdo(int $id): bool
    {
        $model = self::modelInstance();
        $table = self::quoteIdentifier($model->getTable());
        $primaryKey = self::quoteIdentifier($model->getKeyName());

        $stmt = static::pdo()->prepare("DELETE FROM {$table} WHERE {$primaryKey} = ?");

        return $stmt->execute([$id]);
    }

    /**
     * Override in a model to declare columns included in paginatePdo() search.
     *
     * @return list<string>
     */
    protected static function searchableColumns(): array
    {
        return [];
    }

    /**
     * Run a callback inside a PDO transaction when one is not already active.
     *
     * @template TReturn
     *
     * @param  Closure(PDO): TReturn  $callback
     * @return TReturn
     */
    protected static function runInPdoTransaction(Closure $callback): mixed
    {
        $pdo = static::pdo();
        $startedTransaction = false;

        if (! $pdo->inTransaction()) {
            $pdo->beginTransaction();
            $startedTransaction = true;
        }

        try {
            $result = $callback($pdo);

            if ($startedTransaction) {
                $pdo->commit();
            }

            return $result;
        } catch (Throwable $e) {
            if ($startedTransaction) {
                $pdo->rollBack();
            }

            throw $e;
        }
    }

    /**
     * @return array{0: string, 1: list<string>}
     */
    private static function buildSearchWhere(string $search): array
    {
        $term = trim($search);
        $columns = static::searchableColumns();

        if ($term === '' || $columns === []) {
            return ['', []];
        }

        $like = "%{$term}%";
        $clauses = [];
        $bindings = [];

        foreach ($columns as $column) {
            $clauses[] = self::quoteIdentifier($column).' LIKE ?';
            $bindings[] = $like;
        }

        return [' WHERE '.implode(' OR ', $clauses), $bindings];
    }

    private static function selectColumnList(Model $model): string
    {
        $fillable = $model->getFillable();

        if ($fillable === []) {
            return '*';
        }

        $columns = array_values(array_unique([$model->getKeyName(), ...$fillable]));

        return implode(', ', array_map(self::quoteIdentifier(...), $columns));
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private static function onlyFillable(Model $model, array $data): array
    {
        $fillable = $model->getFillable();

        if ($fillable === []) {
            return [];
        }

        $filtered = [];

        foreach ($fillable as $column) {
            if (array_key_exists($column, $data)) {
                $filtered[$column] = $data[$column];
            }
        }

        return $filtered;
    }

    private static function modelInstance(): Model
    {
        return new self;
    }

    private static function quoteIdentifier(string $identifier): string
    {
        if (preg_match('/^[A-Za-z0-9_]+$/', $identifier) !== 1) {
            throw new InvalidArgumentException("Invalid SQL identifier: {$identifier}");
        }

        return "`{$identifier}`";
    }
}

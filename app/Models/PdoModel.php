<?php

namespace App\Models;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use PDO;
use stdClass;
use Throwable;

/**
 * Model dasar yang menyediakan koneksi PDO serta operasi CRUD dan pagination yang dapat dipakai ulang.
 *
 * @phpstan-consistent-constructor
 */
abstract class PdoModel extends Model
{
    /**
     * Ambil instance PDO aktif sesuai koneksi database yang dikonfigurasi pada model.
     */
    public static function pdo(): PDO
    {
        return DB::connection(self::modelInstance()->getConnectionName())->getPdo();
    }

    /**
     * Cari satu data berdasarkan primary key menggunakan PDO.
     */
    public static function findPdo(int $id): ?stdClass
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

        return $row instanceof stdClass ? $row : null;
    }

    /**
     * Ambil data per halaman beserta pencarian opsional pada kolom searchableColumns() menggunakan PDO.
     *
     * @return array{items: list<stdClass>, total: int, currentPage: int, totalPages: int}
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
            'items' => array_values(array_filter(
                $rows,
                static fn (mixed $row): bool => $row instanceof stdClass
            )),
            'total' => $total,
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
        ];
    }

    /**
     * Simpan data baru menggunakan kolom $fillable model melalui PDO dan kembalikan ID-nya.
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
     * Perbarui data berdasarkan primary key menggunakan kolom $fillable model melalui PDO.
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
     * Hapus satu data berdasarkan primary key menggunakan PDO.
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
     * Override di model turunan untuk menentukan kolom yang ikut dicari pada paginatePdo().
     *
     * @return list<string>
     */
    protected static function searchableColumns(): array
    {
        return [];
    }

    /**
     * Jalankan callback di dalam transaksi PDO jika belum ada transaksi yang aktif.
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

    private static function selectColumnList(self $model): string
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
    private static function onlyFillable(self $model, array $data): array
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

    private static function modelInstance(): static
    {
        return new static;
    }

    private static function quoteIdentifier(string $identifier): string
    {
        if (preg_match('/^[A-Za-z0-9_]+$/', $identifier) !== 1) {
            throw new InvalidArgumentException("Invalid SQL identifier: {$identifier}");
        }

        return "`{$identifier}`";
    }
}

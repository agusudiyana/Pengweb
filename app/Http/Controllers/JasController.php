<?php

namespace App\Http\Controllers;

use App\Models\Jas;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class JasController extends Controller
{
    private const PER_PAGE = 10;

    public function index(Request $request): View
    {
        return $this->renderPage($request);
    }

    public function show(int $jas): View
    {
        $record = Jas::findPdo($jas);

        if ($record === null) {
            abort(404);
        }

        return view('jas', [
            'jasList' => [],
            'editingJas' => null,
            'detailJas' => $record,
            'search' => '',
            'currentPage' => 1,
            'totalPages' => 1,
            'totalJas' => 0,
        ]);
    }

    public function edit(Request $request, int $jas): View
    {
        $record = Jas::findPdo($jas);

        if ($record === null) {
            abort(404);
        }

        return $this->renderPage($request, $record);
    }

    public function store(Request $request): RedirectResponse
    {
        Jas::insertPdo($this->validatedJas($request));

        return redirect()
            ->route('jas.index')
            ->with('success', 'Data jas berhasil ditambahkan.');
    }

    public function update(Request $request, int $jas): RedirectResponse
    {
        $existing = Jas::findPdo($jas);

        if ($existing === null) {
            abort(404);
        }

        Jas::updatePdo($jas, $this->validatedJas($request, (string) $existing->foto));

        return redirect()
            ->route('jas.index')
            ->with('success', 'Data jas berhasil diperbarui.');
    }

    public function destroy(int $jas): RedirectResponse
    {
        if (Jas::findPdo($jas) === null) {
            abort(404);
        }

        Jas::deleteAndDetachOrders($jas);

        return redirect()
            ->route('jas.index')
            ->with('success', 'Data jas berhasil dihapus. Data order terkait tetap tersimpan.');
    }

    private function renderPage(Request $request, ?object $editingJas = null): View
    {
        $search = trim($request->string('q')->toString());
        $pagination = Jas::paginatePdo($search, $request->integer('page', 1), self::PER_PAGE);

        return view('jas', [
            'jasList' => $pagination['items'],
            'editingJas' => $editingJas,
            'detailJas' => null,
            'search' => $search,
            'currentPage' => $pagination['currentPage'],
            'totalPages' => $pagination['totalPages'],
            'totalJas' => $pagination['total'],
        ]);
    }

    /**
     * @return array{Nama_jas: string, foto: string, kategori: string, Ukuran_jas: string, Warna_jas: string, Harga_sewa: float, Stok: int}
     */
    private function validatedJas(Request $request, ?string $existingFoto = null): array
    {
        /** @var array{Nama_jas: string, foto?: UploadedFile, kategori: string, Ukuran_jas: string, Warna_jas: string, Harga_sewa: numeric-string, Stok: numeric-string} $validated */
        $validated = $request->validate([
            'Nama_jas' => ['required', 'string', 'max:100', 'regex:/^[\pL\s]+$/u'],
            'foto' => [
                $existingFoto === null ? 'required' : 'nullable',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:2048',
            ],
            'kategori' => ['required', 'string', 'max:50'],
            'Ukuran_jas' => ['required', 'string', 'max:50', 'regex:/^[\pL\s,]+$/u'],
            'Warna_jas' => ['required', 'string', 'max:50'],
            'Harga_sewa' => ['required', 'numeric', 'min:0'],
            'Stok' => ['required', 'integer', 'min:0'],
        ], [
            'Nama_jas.required' => 'Nama jas wajib diisi.',
            'Nama_jas.regex' => 'Nama jas hanya boleh berisi huruf dan spasi.',
            'foto.required' => 'Foto jas wajib diunggah.',
            'foto.image' => 'File yang diunggah harus berupa gambar.',
            'foto.mimes' => 'Foto jas harus berformat JPG, JPEG, PNG, atau WEBP.',
            'foto.mimetypes' => 'Foto jas harus berupa file gambar yang valid.',
            'foto.max' => 'Ukuran foto jas maksimal 2 MB.',
            'kategori.required' => 'Kategori jas wajib diisi.',
            'Ukuran_jas.required' => 'Ukuran jas wajib diisi.',
            'Ukuran_jas.regex' => 'Ukuran jas hanya boleh berisi huruf, spasi, dan koma sebagai pemisah.',
            'Warna_jas.required' => 'Warna jas wajib diisi.',
            'Harga_sewa.required' => 'Harga sewa wajib diisi.',
            'Harga_sewa.numeric' => 'Harga sewa harus berupa angka.',
            'Harga_sewa.min' => 'Harga sewa tidak boleh kurang dari 0.',
            'Stok.required' => 'Stok wajib diisi.',
            'Stok.integer' => 'Stok harus berupa bilangan bulat.',
            'Stok.min' => 'Stok tidak boleh kurang dari 0.',
        ]);

        $foto = $existingFoto;
        $uploadedFile = $request->file('foto');

        if ($uploadedFile instanceof UploadedFile) {
            $uploadDir = public_path('uploads/jas');

            if (! is_dir($uploadDir) && ! mkdir($uploadDir, 0755, true) && ! is_dir($uploadDir)) {
                throw new \RuntimeException('Direktori upload foto jas tidak dapat dibuat.');
            }

            $extension = strtolower($uploadedFile->extension()) ?: 'png';
            $filename = 'jas_'.time().'_'.Str::lower(Str::random(8)).'.'.$extension;
            $uploadedFile->move($uploadDir, $filename);

            $foto = 'uploads/jas/'.$filename;
        }

        if ($foto === null) {
            throw new \LogicException('Foto jas wajib tersedia sebelum data disimpan.');
        }

        return [
            'Nama_jas' => $validated['Nama_jas'],
            'foto' => $foto,
            'kategori' => $validated['kategori'],
            'Ukuran_jas' => $validated['Ukuran_jas'],
            'Warna_jas' => $validated['Warna_jas'],
            'Harga_sewa' => (float) $validated['Harga_sewa'],
            'Stok' => (int) $validated['Stok'],
        ];
    }
}

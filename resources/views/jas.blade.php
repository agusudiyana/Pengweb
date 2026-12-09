<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Data Jas</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #f5f6f8;
            color: #1f2937;
            margin: 0;
            padding: 24px 16px;
            line-height: 1.5;
        }
        .container {
            max-width: 920px;
            margin: 0 auto;
        }
        .header {
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        .header h1 {
            margin: 0 0 4px;
            font-size: 24px;
        }
        .header p {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
        }
        .card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .card h2 {
            margin: 0 0 14px;
            font-size: 18px;
        }
        .alert {
            padding: 12px 14px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-size: 14px;
            transition: opacity 0.4s ease, transform 0.4s ease;
        }
        .alert.is-hiding {
            opacity: 0;
            transform: translateY(-4px);
        }
        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }
        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }
        .alert ul {
            margin: 6px 0 0 18px;
            padding: 0;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 12px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 4px;
        }
        .form-group input {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
        }
        .form-actions {
            margin-top: 14px;
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .btn {
            display: inline-block;
            padding: 8px 14px;
            border: 1px solid transparent;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-primary {
            background: #2563eb;
            color: #ffffff;
        }
        .btn-primary:hover {
            background: #1d4ed8;
        }
        .btn-secondary {
            background: #f3f4f6;
            border-color: #d1d5db;
            color: #374151;
        }
        .btn-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            padding: 0;
            border-radius: 6px;
        }
        .btn-icon svg {
            width: 16px;
            height: 16px;
            display: block;
        }
        .btn-info {
            background: #e0f2fe;
            border-color: #7dd3fc;
            color: #0284c7;
        }
        .btn-info:hover {
            background: #bae6fd;
        }
        .btn-warning {
            background: #fef3c7;
            border-color: #fcd34d;
            color: #d97706;
        }
        .btn-warning:hover {
            background: #fde68a;
        }
        .btn-danger {
            background: #fee2e2;
            border-color: #fca5a5;
            color: #dc2626;
        }
        .btn-danger:hover {
            background: #fecaca;
        }
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 14px;
        }
        .search-form {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        .search-form input {
            padding: 7px 10px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            min-width: 220px;
        }
        .table-wrap {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        th, td {
            padding: 10px 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }
        th {
            background: #f9fafb;
            font-weight: 600;
            color: #374151;
        }
        .actions {
            display: flex;
            gap: 6px;
            align-items: center;
        }
        .actions form {
            margin: 0;
        }
        .empty {
            text-align: center;
            color: #6b7280;
            padding: 20px;
        }
        .pagination {
            margin-top: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 14px;
        }
        .pagination-info {
            color: #6b7280;
        }
        .pagination-links {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            align-items: center;
        }
        .page-link {
            display: inline-block;
            padding: 6px 11px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            text-decoration: none;
            color: #374151;
            background: #ffffff;
        }
        .page-link:hover {
            background: #f3f4f6;
        }
        .page-link.active {
            background: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
            font-weight: 600;
        }
        .page-link.disabled {
            color: #9ca3af;
            background: #f9fafb;
            pointer-events: none;
        }
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 12px;
            margin-bottom: 14px;
        }
        .detail-item {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 10px 12px;
        }
        .detail-label {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 2px;
        }
        .detail-value {
            font-size: 14px;
            font-weight: 600;
            word-break: break-word;
        }
        .jas-thumb {
            width: 56px;
            height: 42px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #d1d5db;
            display: block;
        }
        .jas-form-preview {
            max-width: 180px;
            max-height: 140px;
            object-fit: contain;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            margin-top: 8px;
        }
        .jas-detail-img {
            max-width: 320px;
            width: 100%;
            height: auto;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            display: block;
            margin-bottom: 16px;
        }
        .field-hint {
            margin-top: 6px;
            font-size: 12px;
            color: #6b7280;
        }
        @media (max-width: 600px) {
            .search-form {
                width: 100%;
            }
            .search-form input {
                min-width: 0;
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        @if ($detailJas)
            @php
                $detailJasHasPhoto = is_string($detailJas->foto ?? null)
                    && is_file(public_path($detailJas->foto));
            @endphp
            <div class="card">
                <div class="toolbar">
                    <h2 style="margin: 0;">Detail Jas #{{ $detailJas->id_jas }}</h2>
                    <div class="actions">
                        <a href="{{ route('jas.index') }}" class="btn btn-secondary">Kembali</a>
                        <a href="{{ route('jas.edit', $detailJas->id_jas) }}" class="btn btn-secondary">Edit</a>
                    </div>
                </div>

                <div class="detail-grid">
                    <div class="detail-item">
                        <div class="detail-label">ID Jas</div>
                        <div class="detail-value">{{ $detailJas->id_jas }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Nama Jas</div>
                        <div class="detail-value">{{ $detailJas->Nama_jas }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Kategori</div>
                        <div class="detail-value">{{ $detailJas->kategori }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Ukuran</div>
                        <div class="detail-value">{{ $detailJas->Ukuran_jas }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Warna</div>
                        <div class="detail-value">{{ $detailJas->Warna_jas }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Harga Sewa</div>
                        <div class="detail-value">Rp {{ number_format((float) $detailJas->Harga_sewa, 0, ',', '.') }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Stok</div>
                        <div class="detail-value">{{ $detailJas->Stok }}</div>
                    </div>
                </div>

                @if ($detailJasHasPhoto)
                    <img
                        src="{{ asset($detailJas->foto) }}"
                        alt="Foto {{ $detailJas->Nama_jas }}"
                        class="jas-detail-img"
                    >
                @else
                    <p class="field-hint">Foto belum tersedia. Buka menu edit untuk mengunggah foto.</p>
                @endif
            </div>
        @else
            <div class="header">
                <div>
                    <h1>Data Jas</h1>
                    <p>Kelola data jas pada tabel <code>tb_jas</code></p>
                </div>
                <a href="{{ route('agus') }}" class="btn btn-secondary">Halaman Agus</a>
            </div>

            @if (session('success'))
                <div class="alert alert-success" data-auto-dismiss="3000">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-error" data-auto-dismiss="3000">{{ session('error') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Terjadi kesalahan input:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card">
                <h2>{{ $editingJas ? 'Edit Jas #' . $editingJas->id_jas : 'Tambah Jas' }}</h2>

                <form
                    action="{{ $editingJas ? route('jas.update', $editingJas->id_jas) : route('jas.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf
                    @if ($editingJas)
                        @method('PUT')
                    @endif

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="Nama_jas">Nama Jas</label>
                            <input
                                type="text"
                                id="Nama_jas"
                                name="Nama_jas"
                                value="{{ old('Nama_jas', $editingJas?->Nama_jas) }}"
                                maxlength="100"
                                pattern="[A-Za-z\s]+"
                                title="Nama jas hanya boleh berisi huruf dan spasi"
                                required
                                placeholder="Contoh: Jas Formal"
                            >
                        </div>

                        <div class="form-group">
                            <label for="foto">Foto Jas</label>
                            <input
                                type="file"
                                id="foto"
                                name="foto"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                                @unless ($editingJas) required @endunless
                            >
                            <div class="field-hint">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
                            <img id="foto-preview" class="jas-form-preview" alt="Pratinjau foto jas" hidden>
                            @if ($editingJas && $editingJas->foto)
                                @if (is_file(public_path($editingJas->foto)))
                                    <div class="field-hint">
                                        Foto saat ini:
                                        <img
                                            src="{{ asset($editingJas->foto) }}"
                                            alt="Foto {{ $editingJas->Nama_jas }}"
                                            class="jas-thumb"
                                            style="margin-top: 4px;"
                                        >
                                    </div>
                                @else
                                    <div class="field-hint">Foto lama tidak tersedia. Unggah file foto baru.</div>
                                @endif
                            @endif
                        </div>

                        <div class="form-group">
                            <label for="kategori">Kategori</label>
                            <input
                                type="text"
                                id="kategori"
                                name="kategori"
                                value="{{ old('kategori', $editingJas?->kategori ?? 'Formal') }}"
                                maxlength="50"
                                required
                                placeholder="Contoh: Formal"
                            >
                        </div>

                        <div class="form-group">
                            <label for="Ukuran_jas">Ukuran Jas</label>
                            <input
                                type="text"
                                id="Ukuran_jas"
                                name="Ukuran_jas"
                                value="{{ old('Ukuran_jas', $editingJas?->Ukuran_jas) }}"
                                maxlength="50"
                                pattern="[A-Za-z,\s]+"
                                title="Ukuran hanya boleh berisi huruf; gunakan koma untuk pemisah"
                                required
                                placeholder="Contoh: S, M, L, XL"
                            >
                        </div>

                        <div class="form-group">
                            <label for="Warna_jas">Warna Jas</label>
                            <input
                                type="text"
                                id="Warna_jas"
                                name="Warna_jas"
                                value="{{ old('Warna_jas', $editingJas?->Warna_jas) }}"
                                maxlength="50"
                                required
                                placeholder="Contoh: Hitam"
                            >
                        </div>

                        <div class="form-group">
                            <label for="Harga_sewa">Harga Sewa (Rp)</label>
                            <input
                                type="number"
                                id="Harga_sewa"
                                name="Harga_sewa"
                                value="{{ old('Harga_sewa', $editingJas?->Harga_sewa) }}"
                                min="0"
                                step="any"
                                required
                                placeholder="Contoh: 150000"
                            >
                        </div>

                        <div class="form-group">
                            <label for="Stok">Stok</label>
                            <input
                                type="number"
                                id="Stok"
                                name="Stok"
                                value="{{ old('Stok', $editingJas?->Stok) }}"
                                min="0"
                                step="1"
                                required
                                placeholder="Contoh: 5"
                            >
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            {{ $editingJas ? 'Simpan Perubahan' : 'Tambah Jas' }}
                        </button>

                        @if ($editingJas)
                            <a href="{{ route('jas.index') }}" class="btn btn-secondary">Batal</a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="toolbar">
                    <h2 style="margin: 0;">Daftar Jas ({{ $totalJas }})</h2>

                    <form action="{{ route('jas.index') }}" method="GET" class="search-form">
                        <input
                            type="text"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari nama, kategori, ukuran, atau warna..."
                        >
                        <button type="submit" class="btn btn-secondary">Cari</button>
                        @if ($search !== '')
                            <a href="{{ route('jas.index') }}" class="btn btn-secondary">Reset</a>
                        @endif
                    </form>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Foto</th>
                                <th>Nama Jas</th>
                                <th>Kategori</th>
                                <th>Ukuran</th>
                                <th>Warna</th>
                                <th>Harga Sewa</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($jasList as $jas)
                                <tr>
                                    <td>{{ $jas->id_jas }}</td>
                                    <td>
                                        @if (is_string($jas->foto ?? null) && is_file(public_path($jas->foto)))
                                            <img
                                                src="{{ asset($jas->foto) }}"
                                                alt="Foto {{ $jas->Nama_jas }}"
                                                class="jas-thumb"
                                            >
                                        @else
                                            <span class="field-hint">Foto belum tersedia</span>
                                        @endif
                                    </td>
                                    <td>{{ $jas->Nama_jas }}</td>
                                    <td>{{ $jas->kategori }}</td>
                                    <td>{{ $jas->Ukuran_jas }}</td>
                                    <td>{{ $jas->Warna_jas }}</td>
                                    <td>Rp {{ number_format((float) $jas->Harga_sewa, 0, ',', '.') }}</td>
                                    <td>{{ $jas->Stok }}</td>
                                    <td>
                                        <div class="actions">
                                            <a
                                                href="{{ route('jas.show', $jas->id_jas) }}"
                                                class="btn btn-icon btn-info"
                                                title="Lihat Detail"
                                                aria-label="Lihat Detail"
                                            >
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                            </a>
                                            <a
                                                href="{{ route('jas.edit', $jas->id_jas) }}"
                                                class="btn btn-icon btn-warning"
                                                title="Edit"
                                                aria-label="Edit"
                                            >
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M12 20h9" />
                                                    <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
                                                </svg>
                                            </a>
                                            <form
                                                action="{{ route('jas.destroy', $jas->id_jas) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus jas ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="btn btn-icon btn-danger"
                                                    title="Hapus"
                                                    aria-label="Hapus"
                                                >
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <polyline points="3 6 5 6 21 6" />
                                                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                                        <path d="M10 11v6" />
                                                        <path d="M14 11v6" />
                                                        <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="empty">Belum ada data jas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($totalPages > 1)
                    <div class="pagination">
                        <div class="pagination-info">
                            Halaman {{ $currentPage }} dari {{ $totalPages }} (Total {{ $totalJas }} data)
                        </div>

                        <div class="pagination-links">
                            @if ($currentPage > 1)
                                <a
                                    href="{{ route('jas.index', array_filter(['q' => $search !== '' ? $search : null, 'page' => $currentPage - 1])) }}"
                                    class="page-link"
                                >&laquo; Sebelumnya</a>
                            @else
                                <span class="page-link disabled">&laquo; Sebelumnya</span>
                            @endif

                            @for ($page = 1; $page <= $totalPages; $page++)
                                @if ($page === $currentPage)
                                    <span class="page-link active">{{ $page }}</span>
                                @else
                                    <a
                                        href="{{ route('jas.index', array_filter(['q' => $search !== '' ? $search : null, 'page' => $page])) }}"
                                        class="page-link"
                                    >{{ $page }}</a>
                                @endif
                            @endfor

                            @if ($currentPage < $totalPages)
                                <a
                                    href="{{ route('jas.index', array_filter(['q' => $search !== '' ? $search : null, 'page' => $currentPage + 1])) }}"
                                    class="page-link"
                                >Selanjutnya &raquo;</a>
                            @else
                                <span class="page-link disabled">Selanjutnya &raquo;</span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </div>

    <script>
        document.querySelectorAll('[data-auto-dismiss]').forEach((alert) => {
            const delay = Number(alert.getAttribute('data-auto-dismiss')) || 3000;

            setTimeout(() => {
                alert.classList.add('is-hiding');
                setTimeout(() => alert.remove(), 400);
            }, delay);
        });

        const jasPhotoInput = document.getElementById('foto');
        const jasPhotoPreview = document.getElementById('foto-preview');
        let jasPhotoPreviewUrl;

        if (jasPhotoInput && jasPhotoPreview) {
            jasPhotoInput.addEventListener('change', () => {
                if (jasPhotoPreviewUrl) {
                    URL.revokeObjectURL(jasPhotoPreviewUrl);
                }

                const file = jasPhotoInput.files && jasPhotoInput.files[0];

                if (!file) {
                    jasPhotoPreview.removeAttribute('src');
                    jasPhotoPreview.hidden = true;

                    return;
                }

                jasPhotoPreviewUrl = URL.createObjectURL(file);
                jasPhotoPreview.src = jasPhotoPreviewUrl;
                jasPhotoPreview.hidden = false;
            });
        }
    </script>
</body>
</html>

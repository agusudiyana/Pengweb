<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Data Customer</title>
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
        .ktp-thumb {
            width: 56px;
            height: 38px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #d1d5db;
            display: block;
        }
        .ktp-detail-box {
            margin-bottom: 16px;
        }
        .ktp-detail-img {
            max-width: 320px;
            width: 100%;
            height: auto;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            display: block;
        }
        .field-hint {
            margin-top: 6px;
            font-size: 12px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="container">
        @if ($detailCustomer)
            @php
                $detailKtpIsImage = is_string($detailCustomer->KTP ?? null)
                    && preg_match('/\.(png|jpe?g|webp|gif)$/i', $detailCustomer->KTP) === 1
                    && is_file(public_path($detailCustomer->KTP));
            @endphp
            <div class="card">
                <div class="toolbar">
                    <h2 style="margin: 0;">Detail Customer #{{ $detailCustomer->id_customer }}</h2>
                    <div class="actions">
                        <a href="{{ route('customers.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>

                <div class="detail-grid">
                    <div class="detail-item">
                        <div class="detail-label">ID Customer</div>
                        <div class="detail-value">{{ $detailCustomer->id_customer }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">Nama Customer</div>
                        <div class="detail-value">{{ $detailCustomer->nama_customer }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">No. HP</div>
                        <div class="detail-value">{{ $detailCustomer->no_hp }}</div>
                    </div>
                    <div class="detail-item">
                        <div class="detail-label">KTP / Identitas</div>
                        <div class="detail-value">{{ $detailKtpIsImage ? 'Terlampir' : ($detailCustomer->KTP ?: '-') }}</div>
                    </div>
                </div>

                @if ($detailKtpIsImage)
                    <div class="ktp-detail-box">
                        <div class="detail-label" style="margin-bottom: 6px;">Foto KTP / Identitas</div>
                        <img
                            src="{{ asset($detailCustomer->KTP) }}"
                            alt="Foto KTP {{ $detailCustomer->nama_customer }}"
                            class="ktp-detail-img"
                        >
                    </div>
                @endif

                <h3 style="margin: 0 0 8px; font-size: 15px;">Riwayat Order ({{ count($detailOrders) }})</h3>
                @if (count($detailOrders) > 0)
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID Order</th>
                                    <th>Tanggal Sewa</th>
                                    <th>Tanggal Kembali</th>
                                    <th>Status</th>
                                    <th>Total Harga</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($detailOrders as $order)
                                    <tr>
                                        <td>#{{ $order->id_order }}</td>
                                        <td>{{ $order->tanggal_sewa }}</td>
                                        <td>{{ $order->tanggal_kembali }}</td>
                                        <td>{{ $order->status }}</td>
                                        <td>Rp {{ number_format((float) $order->total_harga, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p style="margin: 0; font-size: 14px; color: #6b7280;">Customer ini belum memiliki data order.</p>
                @endif
            </div>
        @else
            <div class="header">
                <div>
                    <h1>Data Customer</h1>
                    <p>Kelola data customer pada tabel <code>tb_customer</code></p>
                </div>
                <a href="{{ route('bayu') }}" class="btn btn-secondary">Halaman Bayu</a>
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
                <h2>{{ $editingCustomer ? 'Edit Customer #' . $editingCustomer->id_customer : 'Tambah Customer' }}</h2>

                <form
                    action="{{ $editingCustomer ? route('customers.update', $editingCustomer->id_customer) : route('customers.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf
                    @if ($editingCustomer)
                        @method('PUT')
                    @endif

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="nama_customer">Nama Customer</label>
                            <input
                                type="text"
                                id="nama_customer"
                                name="nama_customer"
                                value="{{ old('nama_customer', $editingCustomer?->nama_customer) }}"
                                maxlength="200"
                                pattern="[A-Za-z\s]+"
                                title="Nama customer hanya boleh berisi huruf dan spasi"
                                required
                                placeholder="Contoh: Budi Santoso"
                            >
                        </div>

                        <div class="form-group">
                            <label for="no_hp">No. HP</label>
                            <input
                                type="text"
                                id="no_hp"
                                name="no_hp"
                                value="{{ old('no_hp', $editingCustomer?->no_hp) }}"
                                maxlength="30"
                                inputmode="numeric"
                                pattern="[0-9]+"
                                title="No. HP hanya boleh berisi angka"
                                required
                                placeholder="Contoh: 081234567890"
                            >
                        </div>

                        <div class="form-group">
                            <label for="KTP">Nomor KTP (Opsional, Angka)</label>
                            @php
                                $editingNumericKtp = $editingCustomer && ctype_digit((string) ($editingCustomer->KTP ?? ''))
                                    ? $editingCustomer->KTP
                                    : null;
                            @endphp
                            <input
                                type="text"
                                id="KTP"
                                name="KTP"
                                value="{{ old('KTP', $editingNumericKtp) }}"
                                maxlength="255"
                                inputmode="numeric"
                                pattern="[0-9]+"
                                title="Nomor KTP hanya boleh berisi angka"
                                placeholder="Contoh: 5171012345678901"
                            >
                        </div>

                        <div class="form-group">
                            <label for="ktp_file">Foto KTP (Opsional, JPG/PNG/WEBP)</label>
                            <input
                                type="file"
                                id="ktp_file"
                                name="ktp_file"
                                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                            >
                            @if ($editingCustomer && $editingCustomer->KTP)
                                @php
                                    $editKtpIsImage = preg_match('/\.(png|jpe?g|webp|gif)$/i', $editingCustomer->KTP) === 1
                                        && is_file(public_path($editingCustomer->KTP));
                                @endphp
                                @if ($editKtpIsImage)
                                    <div class="field-hint">
                                        Foto saat ini:
                                        <img
                                            src="{{ asset($editingCustomer->KTP) }}"
                                            alt="Foto KTP saat ini"
                                            class="ktp-thumb"
                                            style="margin-top: 4px;"
                                        >
                                    </div>
                                @else
                                    <div class="field-hint">KTP saat ini: {{ $editingCustomer->KTP }}</div>
                                @endif
                            @endif
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            {{ $editingCustomer ? 'Simpan Perubahan' : 'Tambah Customer' }}
                        </button>

                        @if ($editingCustomer)
                            <a href="{{ route('customers.index') }}" class="btn btn-secondary">Batal</a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="toolbar">
                    <h2 style="margin: 0;">Daftar Customer ({{ $totalCustomers }})</h2>

                    <form action="{{ route('customers.index') }}" method="GET" class="search-form">
                        <input
                            type="text"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari nama, no HP, atau KTP..."
                        >
                        <button type="submit" class="btn btn-secondary">Cari</button>
                        @if ($search !== '')
                            <a href="{{ route('customers.index') }}" class="btn btn-secondary">Reset</a>
                        @endif
                    </form>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama Customer</th>
                                <th>No. HP</th>
                                <th>KTP / Identitas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($customers as $customer)
                                <tr>
                                    <td>{{ $customer->id_customer }}</td>
                                    <td>{{ $customer->nama_customer }}</td>
                                    <td>{{ $customer->no_hp }}</td>
                                    <td>
                                        @php
                                            $rowKtpIsImage = is_string($customer->KTP ?? null)
                                                && preg_match('/\.(png|jpe?g|webp|gif)$/i', $customer->KTP) === 1
                                                && is_file(public_path($customer->KTP));
                                        @endphp
                                        @if ($rowKtpIsImage)
                                            <img
                                                src="{{ asset($customer->KTP) }}"
                                                alt="KTP {{ $customer->nama_customer }}"
                                                class="ktp-thumb"
                                            >
                                        @else
                                            {{ $customer->KTP ?: '-' }}
                                        @endif
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a
                                                href="{{ route('customers.show', $customer->id_customer) }}"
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
                                                href="{{ route('customers.edit', $customer->id_customer) }}"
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
                                                action="{{ route('customers.destroy', $customer->id_customer) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus customer ini? Data order terkait juga akan ikut terhapus.')"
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
                                    <td colspan="5" class="empty">Belum ada data customer.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($totalPages > 1)
                    <div class="pagination">
                        <div class="pagination-info">
                            Halaman {{ $currentPage }} dari {{ $totalPages }} (Total {{ $totalCustomers }} data)
                        </div>

                        <div class="pagination-links">
                            @if ($currentPage > 1)
                                <a
                                    href="{{ route('customers.index', array_filter(['q' => $search !== '' ? $search : null, 'page' => $currentPage - 1])) }}"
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
                                        href="{{ route('customers.index', array_filter(['q' => $search !== '' ? $search : null, 'page' => $page])) }}"
                                        class="page-link"
                                    >{{ $page }}</a>
                                @endif
                            @endfor

                            @if ($currentPage < $totalPages)
                                <a
                                    href="{{ route('customers.index', array_filter(['q' => $search !== '' ? $search : null, 'page' => $currentPage + 1])) }}"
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
    </script>
</body>
</html>

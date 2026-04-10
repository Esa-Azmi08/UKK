@extends('admin.layout')

@section('title', 'Transaksi')

@section('content')
<style>
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }

    .page-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 22px;
        font-weight: 700;
        color: #1a1a2e;
    }

    .page-title svg { color: #3b82f6; }

    .btn-primary {
        display: flex;
        align-items: center;
        gap: 6px;
        background: #3b82f6;
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 10px 18px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
    }

    .btn-primary:hover { background: #2563eb; }

    .table-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 1px 6px rgba(0,0,0,0.06);
    }

    table { width: 100%; border-collapse: collapse; }

    thead tr { border-bottom: 1px solid #f1f3f5; }

    thead th {
        padding: 14px 20px;
        text-align: left;
        font-size: 13px;
        font-weight: 600;
        color: #9ca3af;
    }

    tbody tr {
        border-bottom: 1px solid #f9fafb;
        transition: background 0.15s;
    }

    tbody tr:last-child { border-bottom: none; }
    tbody tr:hover { background: #fafbfc; }

    tbody td {
        padding: 16px 20px;
        font-size: 14px;
        color: #374151;
    }

    .td-name { font-weight: 600; color: #1a1a2e; }

    .badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-dipinjam { background: #fff7ed; color: #c2410c; }
    .badge-kembali  { background: #f0fdf4; color: #15803d; }

    .td-aksi { display: flex; gap: 8px; }

    .btn-icon {
        width: 34px; height: 34px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        transition: background 0.15s;
    }

    .btn-return { background: #eff6ff; color: #3b82f6; }
    .btn-return:hover { background: #dbeafe; }
    .btn-delete { background: #fff0f0; color: #ef4444; }
    .btn-delete:hover { background: #fee2e2; }

    .search-wrap {
        position: relative;
        margin-bottom: 16px;
    }

    .search-wrap svg {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        pointer-events: none;
    }

    .search-input {
        width: 100%;
        max-width: 320px;
        padding: 10px 14px 10px 40px;
        border: 1.5px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
        color: #374151;
        outline: none;
        background: #fff;
        transition: border 0.15s;
    }

    .search-input:focus { border-color: #3b82f6; }

    .no-result { display: none; text-align: center; color: #9ca3af; padding: 40px; }

    .pagination {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        padding: 20px;
        border-top: 1px solid #f1f3f5;
    }

    .pagination a, .pagination span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 34px;
        padding: 0 10px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.15s;
        color: #6b7280;
    }

    .pagination a:hover { background: #f1f3f5; color: #374151; }
    .pagination span.active-page { background: #3b82f6; color: #fff; font-weight: 600; }
    .pagination span.disabled { color: #d1d5db; cursor: default; }

    /* Modal */
    .modal-overlay {
        display: none;
        position: fixed; inset: 0;
        background: rgba(0,0,0,0.35);
        z-index: 100;
        align-items: center;
        justify-content: center;
    }

    .modal-overlay.open { display: flex; }

    .modal {
        background: #fff;
        border-radius: 16px;
        padding: 28px;
        width: 100%;
        max-width: 480px;
        box-shadow: 0 8px 32px rgba(0,0,0,0.12);
        animation: modalIn 0.2s ease;
    }

    @keyframes modalIn {
        from { opacity: 0; transform: scale(0.96) translateY(8px); }
        to   { opacity: 1; transform: scale(1) translateY(0); }
    }

    .modal-title {
        font-size: 18px;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 20px;
    }

    .form-group { margin-bottom: 14px; }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
    }

    .form-group select,
    .form-group input {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
        color: #374151;
        outline: none;
        background: #fff;
        transition: border 0.15s;
    }

    .form-group select:focus,
    .form-group input:focus { border-color: #3b82f6; }

    .form-row { display: flex; gap: 12px; }
    .form-row .form-group { flex: 1; }

    .modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 20px;
    }

    .btn-cancel {
        padding: 10px 18px;
        border-radius: 10px;
        border: 1.5px solid #e5e7eb;
        background: #fff;
        font-size: 14px;
        font-weight: 600;
        color: #6b7280;
        cursor: pointer;
        transition: background 0.15s;
    }

    .btn-cancel:hover { background: #f1f3f5; }

    .btn-save {
        padding: 10px 20px;
        border-radius: 10px;
        border: none;
        background: #3b82f6;
        color: #fff;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
    }

    .btn-save:hover { background: #2563eb; }
</style>

<div class="page-header">
    <div class="page-title">
        <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5"/>
        </svg>
        Transaksi
    </div>
    <button class="btn-primary" onclick="openModal()">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
        </svg>
        Tambah Transaksi
    </button>
</div>

<div class="search-wrap">
    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
    </svg>
    <input type="text" class="search-input" id="searchTransaksi" placeholder="Cari peminjam, buku, status...">
</div>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>Peminjam</th>
                <th>Buku</th>
                <th>Jumlah</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody id="transaksi-tbody">
            @forelse($transaksis as $t)
            <tr>
                <td class="td-name">{{ $t->user->name }}</td>
                <td>{{ $t->buku->judul }}</td>
                <td>{{ $t->jumlah ?? 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($t->tanggal_pinjam)->format('d M Y') }}</td>
                <td>{{ $t->tanggal_kembali ? \Carbon\Carbon::parse($t->tanggal_kembali)->format('d M Y') : '-' }}</td>
                <td>
                    @if($t->status === 'dipinjam')
                        <span class="badge badge-dipinjam">
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="6"/></svg>
                            Dipinjam
                        </span>
                    @else
                        <span class="badge badge-kembali">
                            <svg width="10" height="10" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="6"/></svg>
                            Dikembalikan
                        </span>
                    @endif
                </td>
                <td>
                    <div class="td-aksi">
                        @if($t->status === 'dipinjam')
                        <form method="POST" action="/admin/transaksi/{{ $t->id }}/kembalikan">
                            @csrf @method('PATCH')
                            <button type="submit" class="btn-icon btn-return" title="Kembalikan">
                                <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/>
                                </svg>
                            </button>
                        </form>
                        @endif
                        <form method="POST" action="/admin/transaksi/{{ $t->id }}"
                              onsubmit="return confirm('Hapus transaksi ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-icon btn-delete" title="Hapus">
                                <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr id="empty-row">
                <td colspan="6" style="text-align:center; color:#9ca3af; padding:40px">Belum ada transaksi</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="no-result" id="no-result">Tidak ada hasil yang cocok.</div>
    @include('partials.pagination', ['paginator' => $transaksis])
</div>

{{-- Modal Tambah Transaksi --}}
<div class="modal-overlay" id="modal-transaksi">
    <div class="modal">
        <p class="modal-title">Tambah Transaksi</p>
        <form method="POST" action="/admin/transaksi">
            @csrf
            <div class="form-group">
                <label>Peminjam</label>
                <select name="user_id" required>
                    <option value="">-- Pilih Anggota --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Buku</label>
                <select name="buku_id" required>
                    <option value="">-- Pilih Buku --</option>
                    @foreach($bukus as $buku)
                        <option value="{{ $buku->id }}">{{ $buku->judul }} (Stok: {{ $buku->stok }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Tgl Pinjam</label>
                    <input type="date" name="tanggal_pinjam" id="tgl-pinjam" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <label>Tgl Kembali (opsional)</label>
                    <input type="date" name="tanggal_kembali" id="tgl-kembali">
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-save">Simpan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openModal()  { document.getElementById('modal-transaksi').classList.add('open'); }
    function closeModal() { document.getElementById('modal-transaksi').classList.remove('open'); }

    document.getElementById('modal-transaksi').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });

    // Set min tanggal kembali = tanggal pinjam + 1 hari
    const tglPinjam  = document.getElementById('tgl-pinjam');
    const tglKembali = document.getElementById('tgl-kembali');

    function updateMinKembali() {
        if (!tglPinjam.value) return;
        const next = new Date(tglPinjam.value);
        next.setDate(next.getDate() + 1);
        const minVal = next.toISOString().split('T')[0];
        tglKembali.min = minVal;
        // Reset jika tgl kembali <= tgl pinjam
        if (tglKembali.value && tglKembali.value <= tglPinjam.value) {
            tglKembali.value = '';
        }
    }

    tglPinjam.addEventListener('change', updateMinKembali);
    updateMinKembali(); // init on load

    document.getElementById('searchTransaksi').addEventListener('input', function () {
        const q = this.value.toLowerCase();
        const rows = document.querySelectorAll('#transaksi-tbody tr:not(#empty-row)');
        let visible = 0;
        rows.forEach(row => {
            const show = row.textContent.toLowerCase().includes(q);
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });
        document.getElementById('no-result').style.display = (visible === 0 && rows.length > 0) ? 'block' : 'none';
    });
</script>
@endpush
@endsection

@extends('siswa.layout')

@section('title', 'Peminjaman Buku')

@section('content')
<style>
    .page-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 22px;
        font-weight: 700;
        color: #1a1a2e;
        margin-bottom: 24px;
    }

    .page-title svg { color: #3b82f6; }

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

    .td-judul { font-weight: 600; color: #1a1a2e; }

    .btn-pinjam {
        background: #3b82f6;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 8px 20px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
    }

    .btn-pinjam:hover { background: #2563eb; }

    .qty-wrap {
        display: flex;
        align-items: center;
        gap: 8px;
        justify-content: flex-end;
    }

    .qty-control {
        display: flex;
        align-items: center;
        border: 1.5px solid #e5e7eb;
        border-radius: 8px;
        overflow: hidden;
    }

    .qty-btn {
        width: 30px; height: 32px;
        border: none;
        background: #f1f3f5;
        font-size: 16px;
        font-weight: 600;
        color: #374151;
        cursor: pointer;
        transition: background 0.15s;
        display: flex; align-items: center; justify-content: center;
    }

    .qty-btn:hover { background: #e5e7eb; }
    .qty-btn:disabled { color: #d1d5db; cursor: default; }

    .qty-input {
        width: 36px; height: 32px;
        border: none;
        border-left: 1.5px solid #e5e7eb;
        border-right: 1.5px solid #e5e7eb;
        text-align: center;
        font-size: 13px;
        font-weight: 600;
        color: #374151;
        outline: none;
        background: #fff;
    }

    /* hide number arrows */
    .qty-input::-webkit-inner-spin-button,
    .qty-input::-webkit-outer-spin-button { -webkit-appearance: none; }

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
        max-width: 420px;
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
        margin-bottom: 6px;
    }

    .form-group { margin-bottom: 14px; }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
    }

    .form-group input[type="date"] {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
        color: #374151;
        outline: none;
        transition: border 0.15s;
        background: #fff;
    }

    .form-group input[type="date"]:focus { border-color: #3b82f6; }

    .form-hint { font-size: 12px; color: #9ca3af; margin-top: 4px; }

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

<div class="page-title">
    <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.966 8.966 0 00-6 2.292m0-14.25v14.25"/>
    </svg>
    Peminjaman Buku
</div>

<div class="search-wrap">
    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
    </svg>
    <input type="text" class="search-input" id="searchPinjam" placeholder="Cari judul, penulis, penerbit...">
</div>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Stok</th>
                <th style="text-align:right">Aksi</th>
            </tr>
        </thead>
        <tbody id="pinjam-tbody">
            @forelse($bukus as $buku)
            <tr>
                <td class="td-judul">{{ $buku->judul }}</td>
                <td>{{ $buku->penulis }}</td>
                <td>{{ $buku->penerbit }}</td>
                <td>{{ $buku->stok }}</td>
                <td style="text-align:right">
                    <div class="qty-wrap">
                        <div class="qty-control">
                            <button type="button" class="qty-btn" onclick="changeQty(this, -1, {{ $buku->stok }})">−</button>
                            <input type="number" class="qty-input" value="1" min="1" max="{{ $buku->stok }}" readonly>
                            <button type="button" class="qty-btn" onclick="changeQty(this, 1, {{ $buku->stok }})">+</button>
                        </div>
                        <button type="button" class="btn-pinjam"
                            onclick="openPinjamModal({{ $buku->id }}, '{{ addslashes($buku->judul) }}', {{ $buku->stok }}, this)">
                            Pinjam
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr id="empty-row">
                <td colspan="5" style="text-align:center; color:#9ca3af; padding:40px">Tidak ada buku tersedia.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="no-result" id="no-result">Tidak ada hasil yang cocok.</div>
    @include('partials.pagination', ['paginator' => $bukus])
</div>

{{-- Modal Konfirmasi Pinjam --}}
<div class="modal-overlay" id="modal-pinjam">
    <div class="modal">
        <p class="modal-title">Konfirmasi Peminjaman</p>
        <p id="modal-buku-nama" style="font-size:14px; color:#6b7280; margin-bottom:20px;"></p>

        <form method="POST" action="/siswa/pinjam" id="form-pinjam">
            @csrf
            <input type="hidden" name="buku_id" id="modal-buku-id">
            <input type="hidden" name="jumlah" id="modal-jumlah">

            <div class="form-group">
                <label>Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam" id="modal-tgl-pinjam" required>
            </div>
            <div class="form-group">
                <label>Tanggal Kembali</label>
                <input type="date" name="tanggal_kembali" id="modal-tgl-kembali" required>
                <p class="form-hint">Harus lebih dari tanggal pinjam.</p>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-save">Konfirmasi Pinjam</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const today = new Date().toISOString().split('T')[0];

    function openPinjamModal(bukuId, judul, stok, btn) {
        const qty = btn.closest('.qty-wrap').querySelector('.qty-input').value;
        document.getElementById('modal-buku-id').value    = bukuId;
        document.getElementById('modal-jumlah').value     = qty;
        document.getElementById('modal-buku-nama').textContent = `Buku: ${judul} — Jumlah: ${qty}`;

        const tglPinjam  = document.getElementById('modal-tgl-pinjam');
        const tglKembali = document.getElementById('modal-tgl-kembali');

        tglPinjam.value  = today;
        tglPinjam.min    = today;
        tglKembali.value = '';
        updateMinKembali();

        document.getElementById('modal-pinjam').classList.add('open');
    }

    function closeModal() {
        document.getElementById('modal-pinjam').classList.remove('open');
    }

    function updateMinKembali() {
        const tglPinjam  = document.getElementById('modal-tgl-pinjam');
        const tglKembali = document.getElementById('modal-tgl-kembali');
        if (!tglPinjam.value) return;
        const next = new Date(tglPinjam.value);
        next.setDate(next.getDate() + 1);
        const minVal = next.toISOString().split('T')[0];
        tglKembali.min = minVal;
        if (tglKembali.value && tglKembali.value <= tglPinjam.value) {
            tglKembali.value = '';
        }
    }

    document.getElementById('modal-tgl-pinjam').addEventListener('change', updateMinKembali);

    document.getElementById('modal-pinjam').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });

    function changeQty(btn, delta, maxStok) {
        const input = btn.parentElement.querySelector('.qty-input');
        let val = parseInt(input.value) + delta;
        val = Math.max(1, Math.min(maxStok, val));
        input.value = val;
        btn.parentElement.querySelector('.qty-btn:first-child').disabled = val <= 1;
        btn.parentElement.querySelector('.qty-btn:last-child').disabled  = val >= maxStok;
    }

    document.querySelectorAll('.qty-control').forEach(ctrl => {
        const input = ctrl.querySelector('.qty-input');
        ctrl.querySelector('.qty-btn:first-child').disabled = true;
        ctrl.querySelector('.qty-btn:last-child').disabled  = parseInt(input.max) <= 1;
    });

    document.getElementById('searchPinjam').addEventListener('input', function () {
        const q = this.value.toLowerCase();
        const rows = document.querySelectorAll('#pinjam-tbody tr:not(#empty-row)');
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

@extends('admin.layout')

@section('title', 'Kelola Buku')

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
        text-decoration: none;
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

    thead tr {
        border-bottom: 1px solid #f1f3f5;
    }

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

    .td-aksi { display: flex; gap: 8px; justify-content: flex-end; }

    .btn-icon {
        width: 34px; height: 34px;
        border-radius: 8px;
        border: none;
        cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        transition: background 0.15s;
    }

    .btn-edit { background: #f1f3f5; color: #374151; }
    .btn-edit:hover { background: #e5e7eb; }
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

    .form-group input {
        width: 100%;
        padding: 10px 14px;
        border: 1.5px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
        color: #374151;
        outline: none;
        transition: border 0.15s;
    }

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
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.966 8.966 0 00-6 2.292m0-14.25v14.25"/>
        </svg>
        Kelola Data Buku
    </div>
    <button class="btn-primary" onclick="openModal()">
        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
        </svg>
        Tambah Buku
    </button>
</div>

<div class="search-wrap">
    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
    </svg>
    <input type="text" class="search-input" id="searchBuku" placeholder="Cari judul, penulis, penerbit...">
</div>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>Stok</th>
                <th style="text-align:right">Aksi</th>
            </tr>
        </thead>
        <tbody id="buku-tbody">
            @forelse($bukus as $buku)
            <tr>
                <td class="td-judul">{{ $buku->judul }}</td>
                <td>{{ $buku->penulis }}</td>
                <td>{{ $buku->penerbit }}</td>
                <td>{{ $buku->tahun }}</td>
                <td>{{ $buku->stok }}</td>
                <td>
                    <div class="td-aksi">
                        <button class="btn-icon btn-edit" onclick="openEditModal({{ $buku }})">
                            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125"/>
                            </svg>
                        </button>
                        <form method="POST" action="/admin/buku/{{ $buku->id }}" style="display:inline"
                              onsubmit="return confirm('Hapus buku ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-icon btn-delete">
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
                <td colspan="6" style="text-align:center; color:#9ca3af; padding:40px">Belum ada data buku.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="no-result" id="no-result">Tidak ada hasil yang cocok.</div>
    @include('partials.pagination', ['paginator' => $bukus])
</div>

{{-- Modal Tambah --}}
<div class="modal-overlay" id="modal-tambah">
    <div class="modal">
        <p class="modal-title">Tambah Buku</p>
        <form method="POST" action="/admin/buku">
            @csrf
            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="judul" placeholder="Judul buku" required>
            </div>
            <div class="form-group">
                <label>Penulis</label>
                <input type="text" name="penulis" placeholder="Nama penulis" required>
            </div>
            <div class="form-group">
                <label>Penerbit</label>
                <input type="text" name="penerbit" placeholder="Nama penerbit" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Tahun</label>
                    <input type="number" name="tahun" placeholder="2024" min="1900" max="2099" required>
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" placeholder="0" min="0" required>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-save">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit --}}
<div class="modal-overlay" id="modal-edit">
    <div class="modal">
        <p class="modal-title">Edit Buku</p>
        <form method="POST" id="form-edit">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="judul" id="edit-judul" required>
            </div>
            <div class="form-group">
                <label>Penulis</label>
                <input type="text" name="penulis" id="edit-penulis" required>
            </div>
            <div class="form-group">
                <label>Penerbit</label>
                <input type="text" name="penerbit" id="edit-penerbit" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Tahun</label>
                    <input type="number" name="tahun" id="edit-tahun" min="1900" max="2099" required>
                </div>
                <div class="form-group">
                    <label>Stok</label>
                    <input type="number" name="stok" id="edit-stok" min="0" required>
                </div>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeEditModal()">Batal</button>
                <button type="submit" class="btn-save">Simpan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openModal() {
        document.getElementById('modal-tambah').classList.add('open');
    }

    function closeModal() {
        document.getElementById('modal-tambah').classList.remove('open');
    }

    function openEditModal(buku) {
        document.getElementById('edit-judul').value   = buku.judul;
        document.getElementById('edit-penulis').value = buku.penulis;
        document.getElementById('edit-penerbit').value= buku.penerbit;
        document.getElementById('edit-tahun').value   = buku.tahun;
        document.getElementById('edit-stok').value    = buku.stok;
        document.getElementById('form-edit').action   = '/admin/buku/' + buku.id;
        document.getElementById('modal-edit').classList.add('open');
    }

    function closeEditModal() {
        document.getElementById('modal-edit').classList.remove('open');
    }

    // Close on overlay click
    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function(e) {
            if (e.target === this) this.classList.remove('open');
        });
    });

    // Live search
    document.getElementById('searchBuku').addEventListener('input', function () {
        const q = this.value.toLowerCase();
        const rows = document.querySelectorAll('#buku-tbody tr:not(#empty-row)');
        let visible = 0;
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const show = text.includes(q);
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });
        const noResult = document.getElementById('no-result');
        const emptyRow = document.getElementById('empty-row');
        noResult.style.display = (visible === 0 && rows.length > 0) ? 'block' : 'none';
        if (emptyRow) emptyRow.style.display = rows.length === 0 ? '' : 'none';
    });
</script>
@endpush
@endsection

@extends('siswa.layout')

@section('title', 'Pengembalian Buku')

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

    .btn-kembali {
        background: #eff6ff;
        color: #3b82f6;
        border: none;
        border-radius: 8px;
        padding: 8px 18px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s;
    }

    .btn-kembali:hover { background: #dbeafe; }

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
</style>

<div class="page-title">
    <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 15L3 9m0 0l6-6M3 9h12a6 6 0 010 12h-3"/>
    </svg>
    Pengembalian Buku
</div>

<div class="search-wrap">
    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
    </svg>
    <input type="text" class="search-input" id="searchKembali" placeholder="Cari judul buku atau status...">
</div>

<div class="table-card">
    <table>
        <thead>
            <tr>
                <th>Judul Buku</th>
                <th>Jumlah</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th style="text-align:right">Aksi</th>
            </tr>
        </thead>
        <tbody id="kembali-tbody">
            @forelse($transaksis as $t)
            <tr>
                <td class="td-judul">{{ $t->buku->judul }}</td>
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
                <td style="text-align:right">
                    @if($t->status === 'dipinjam')
                    <form method="POST" action="/siswa/kembalikan/{{ $t->id }}">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn-kembali">Kembalikan</button>
                    </form>
                    @else
                        <span style="color:#9ca3af; font-size:13px">Selesai</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr id="empty-row">
                <td colspan="6" style="text-align:center; color:#9ca3af; padding:40px">Belum ada riwayat peminjaman.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="no-result" id="no-result">Tidak ada hasil yang cocok.</div>
    @include('partials.pagination', ['paginator' => $transaksis])
</div>

@push('scripts')
<script>
    document.getElementById('searchKembali').addEventListener('input', function () {
        const q = this.value.toLowerCase();
        const rows = document.querySelectorAll('#kembali-tbody tr:not(#empty-row)');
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

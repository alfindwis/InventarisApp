@extends('layouts.app')

@section('title', 'Daftar Barang')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h4 class="fw-bold mb-0">Data Barang Inventaris</h4>
        <p class="text-muted small mb-0">Kelola stok fisik, status ketersediaan, dan batas minimum stok.</p>
    </div>
    <a href="{{ route('items.create') }}" class="btn btn-primary btn-sm fw-semibold">
        <i class="bi bi-plus-lg me-1"></i> Tambah Barang Baru
    </a>
</div>

<!-- Bar Filter & Pencarian -->
<div class="card mb-3">
    <div class="card-body p-3">
        <form action="{{ route('items.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari Kode atau Nama Barang..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($items ?? [] as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->category_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="stock_status" class="form-select form-select-sm">
                    <option value="">-- Semua Status Stok --</option>
                    <option value="available" {{ request('stock_status') == 'available' ? 'selected' : '' }}>Stok Tersedia</option>
                    <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>Stok Min / Menipis</option>
                    <option value="empty" {{ request('stock_status') == 'empty' ? 'selected' : '' }}>Stok Habis</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-secondary btn-sm w-100">Filter</button>
                <a href="{{ route('items.index') }}" class="btn btn-outline-secondary btn-sm" title="Reset">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Tabel Operasional Barang -->
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th class="text-end">Total</th>
                    <th class="text-end">Tersedia</th>
                    <th class="text-end">Dipinjam</th>
                    <th class="text-end">Rusak/Hilang</th>
                    <th>Status Stok</th>
                    <th class="text-center" style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items ?? [] as $item)
                    <tr>
                        <td class="text-muted small">{{ $loop->iteration }}</td>
                        <td class="font-monospace fw-semibold text-primary">{{ $item->item_code }}</td>
                        <td class="fw-semibold">{{ $item->item_name }}</td>
                        <td><span class="badge text-bg-light border">{{ $item->category->category_name ?? '-' }}</span></td>
                        <td class="text-end font-monospace">{{ number_format($item->stock_total) }}</td>
                        <td class="text-end font-monospace text-success fw-bold">{{ number_format($item->stock_available) }}</td>
                        <td class="text-end font-monospace text-warning">{{ number_format($item->stock_borrowed) }}</td>
                        <td class="text-end font-monospace text-danger">
                            {{ number_format(($item->stock_damaged ?? 0) + ($item->stock_lost ?? 0)) }}
                        </td>
                        <td>
                            @if($item->stock_available <= 0)
                                <span class="badge text-bg-danger">Habis</span>
                            @elseif($item->stock_available <= $item->minimum_stock)
                                <span class="badge text-bg-warning text-dark">Stok Menipis</span>
                            @else
                                <span class="badge text-bg-success">Tersedia</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('items.edit', $item->id) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-pencil me-1"></i>Edit
                                </a>
                                <form action="{{ route('items.destroy', $item->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Hapus barang {{ $item->item_name }} ({{ $item->item_code }})?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash me-1"></i>Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <!-- Empty State -->
                    <tr>
                        <td colspan="10" class="text-center py-5">
                            <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                            <h6 class="fw-bold text-muted mb-1">Tidak ada data barang ditemukan</h6>
                            <p class="text-muted small mb-3">Coba ubah kata kunci filter atau tambahkan barang baru ke sistem.</p>
                            <a href="{{ route('items.create') }}" class="btn btn-primary btn-sm">
                                Tambah Barang Baru
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(isset($items) && method_exists($items, 'links'))
        <div class="card-footer bg-white py-2">
            {{ $items->links() }}
        </div>
    @endif
</div>
@endsection
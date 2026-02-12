@extends('layouts.app')

@section('title', 'Penjualan')

@section('content')

@include('layouts.navbar')

@if(session('errors'))
    <div class="alert alert-danger">
        {{ session('errors') }}
    </div>
@endif

<h1>Halaman Penjualan</h1>

<a href="{{ route('penjualan.create') }}" class="btn btn-primary mb-3">Create</a>

<form action="{{ route('penjualan.index') }}" method="GET" class="mb-3">
    <div class="input-group">
        <input
            type="text"
            name="search"
            value="{{ request()->search }}"
            class="form-control"
            placeholder="Search penjualan"
        >
        <button class="btn btn-outline-secondary" type="submit">
            Search
        </button>
    </div>
</form>

<table class="table">
    <thead>
        <tr>
            <th>No</th>
            <th>Tanggal Transaksi</th>
            <th>Kasir</th>
            <th>Total Penjualan</th>
            <th>Metode Pembayaran</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($sales as $sale)
            <tr>
                <td>{{ $sales->firstItem() + $loop->index }}</td>
                <td>{{ $sale->created_at->translatedFormat('d-m-Y H:i:s') }}</td>
                <td>{{ $sale->user->name ?? '-' }}</td>
                <td>Rp {{ number_format($sale->total_pembayaran,) }}</td>
                <td>{{ $sale->metode_pembayaran }}</td>
                <td>{{ $sale->status }}</td>
                <td class="d-flex gap-1">
                    <a href="{{ route ('penjualan.show', $sale) }}" class="btn btn-info">Detail</a>
                    @can('view', $sale)
                    |||
                    <a href="" class="btn btn-warning btn-sm">Edit</a> 
                    |||
                            |||
                            <a href="{{ route('penjualan.edit', $sale) }}" method="POST" class="d-inline">
                        @endcan
                        @can('delete', $sale)
                            |||
                            <form action="{{ route('penjualan.destroy', $sale) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                    |||
                                    <button
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Apakah anda yakin akan menghapus penjualan ini?')">
                                        Hapus
                                    </button>
                            </form>
                        @endcan
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">Data Tidak Ditemukan</td>
            </tr>
        @endforelse
    </tbody>
</table>

{{ $sales->links() }}

@endsection

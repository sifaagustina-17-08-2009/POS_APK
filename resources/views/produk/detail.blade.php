@extends('layouts.app')

@section('title', 'Detail produk')

@section('content')
<h4>Detail produk</h4>
<div class="card" style="width: 18rem;">
  <img src="{{ asset('storage/' . $produk->foto) }}" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title"> Nama produk{{ $produk->nama }}</h5>
    <p class="card-text"> Harga beli{{ $produk->Harga_Beli }}</p>
    <p class="card-text"> Harga jual{{ $produk->Harga_jual }}</p>
    <p class="card-text"> Stok{{ $produk->Stok }}</p>
    <p class="card-text"> Nama penginput{{ $produk->user->nama}}</p>
    <a href="#" class="btn btn-primary">Kembali</a>
  </div>
</div>
@endsection
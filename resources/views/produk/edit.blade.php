@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<h4>Edit produk</h4>

<form action= "{{ route('produk.update', $produk) }}"
    method="POST"
enctype="multipart/form-data">
@method('PUT')
@include('produk._form')
</form>
@endsection

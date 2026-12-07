@extends('layouts.admin')

@section('title', 'Tambah Foto Galeri')
@section('heading', 'Tambah Foto Galeri')

@section('content')
<div class="panel">
    <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @include('admin.galeri._form')
    </form>
</div>
@endsection

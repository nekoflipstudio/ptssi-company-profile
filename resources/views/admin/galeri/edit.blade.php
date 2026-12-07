@extends('layouts.admin')

@section('title', 'Ubah Foto Galeri')
@section('heading', 'Ubah Foto Galeri')

@section('content')
<div class="panel">
    <form action="{{ route('admin.galeri.update', $galeri) }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')
        @include('admin.galeri._form')
    </form>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Tambah Layanan')
@section('heading', 'Tambah Layanan')

@section('content')
<div class="panel">
    <form action="{{ route('admin.layanan.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @include('admin.layanan._form')
    </form>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Ubah Layanan')
@section('heading', 'Ubah Layanan')

@section('content')
<div class="panel">
    <form action="{{ route('admin.layanan.update', $layanan) }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')
        @include('admin.layanan._form')
    </form>
</div>
@endsection

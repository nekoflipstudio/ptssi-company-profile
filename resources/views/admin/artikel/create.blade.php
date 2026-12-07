@extends('layouts.admin')

@section('title', 'Tambah Artikel')
@section('heading', 'Tambah Artikel')

@section('content')
<div class="panel">
    <form action="{{ route('admin.artikel.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @include('admin.artikel._form')
    </form>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Ubah Artikel')
@section('heading', 'Ubah Artikel')

@section('content')
<div class="panel">
    <form action="{{ route('admin.artikel.update', $artikel) }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')
        @include('admin.artikel._form')
    </form>
</div>
@endsection

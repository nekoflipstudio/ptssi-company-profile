@extends('layouts.admin')

@section('title', 'Tambah Profil')
@section('heading', 'Tambah Data Profil Perusahaan')

@section('content')
<div class="panel">
    <form action="{{ route('admin.profil.store') }}" method="POST" novalidate>
        @csrf
        @include('admin.profil._form')
    </form>
</div>
@endsection

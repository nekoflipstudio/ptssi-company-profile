@extends('layouts.admin')

@section('title', 'Ubah Profil')
@section('heading', 'Ubah Data Profil Perusahaan')

@section('content')
<div class="panel">
    <form action="{{ route('admin.profil.update', $profil) }}" method="POST" novalidate>
        @csrf
        @method('PUT')
        @include('admin.profil._form')
    </form>
</div>
@endsection

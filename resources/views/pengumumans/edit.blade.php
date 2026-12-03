@extends('layouts.app')

@section('title', 'Edit Pengumuman')
@section('page-title', 'Edit Pengumuman Rayon')
@section('page-subtitle', 'Perbarui informasi agar data yang tampil kepada siswa selalu sesuai')

@section('content')
    <div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        @include('pengumumans._form')
    </div>
@endsection

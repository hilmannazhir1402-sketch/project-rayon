@extends('layouts.app')

@section('title', 'Buat Pengumuman')
@section('page-title', 'Buat Pengumuman Rayon')
@section('page-subtitle', 'Sampaikan informasi kegiatan, jadwal, dan lokasi titik kumpul kepada seluruh anggota rayon')

@section('content')
    <div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        @include('pengumumans._form')
    </div>
@endsection

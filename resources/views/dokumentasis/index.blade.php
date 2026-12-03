@extends('layouts.app')

@section('title', 'Dokumentasi')
@section('page-title', 'Dokumentasi Rayon')
@section('page-subtitle', 'Galeri foto kegiatan Rayon Cicurug 8')

@section('content')
    @php
        $canManage = auth()->user()?->canManageDocumentation();
    @endphp

    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <p class="max-w-2xl text-sm text-slate-600">
                Kumpulan foto kegiatan dan momen kebersamaan anggota Rayon Cicurug 8.
            </p>

            @if ($canManage)
                <a href="{{ route('dokumentasis.create') }}"
                   class="rounded-xl bg-sky-500 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-sky-600">
                    + Tambah Dokumentasi
                </a>
            @endif
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @forelse ($dokumentasis as $item)
                <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <img src="{{ $item->fotoUrl() }}" alt="{{ $item->judul }}"
                         class="h-52 w-full bg-slate-100 object-cover">

                    <div class="p-4">
                        <div class="flex items-start justify-between gap-2">
                            <h2 class="font-semibold text-slate-900">{{ $item->judul }}</h2>
                            @if ($canManage)
                                <form method="POST" action="{{ route('dokumentasis.destroy', $item) }}"
                                      onsubmit="return confirm('Hapus dokumentasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-rose-200 px-2.5 py-1 text-xs font-medium text-rose-700 hover:bg-rose-50">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </div>

                        @if ($item->deskripsi)
                            <p class="mt-1 line-clamp-2 text-sm text-slate-600">{{ $item->deskripsi }}</p>
                        @endif

                        <p class="mt-2 text-xs text-slate-400">
                            {{ $item->tanggal?->format('d/m/Y') ?? $item->created_at?->format('d/m/Y') }}
                            · {{ $item->user?->username ?? 'Pengurus Rayon' }}
                        </p>
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-12 text-center text-slate-500 sm:col-span-2 xl:col-span-3">
                    Belum ada dokumentasi. Foto kegiatan akan tampil di sini.
                </div>
            @endforelse
        </div>

        @if ($dokumentasis->hasPages())
            <div>{{ $dokumentasis->links() }}</div>
        @endif
    </div>
@endsection

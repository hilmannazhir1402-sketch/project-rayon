@extends('layouts.app')

@section('title', 'Pengumuman')
@section('page-title', 'Informasi & Pengumuman Rayon')
@section('page-subtitle', 'Kegiatan, pembagian rapor, dan informasi penting seputar Rayon Cicurug 8')

@section('content')
    @php
        $canManage = auth()->user()?->canManageData();
    @endphp

    <div class="space-y-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <form method="GET" action="{{ route('pengumumans.index') }}" class="flex flex-wrap items-center gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari judul, isi, atau lokasi..."
                       class="w-64 rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-sky-500 focus:outline-none">
                <button type="submit" class="rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">Cari</button>
                <a href="{{ route('pengumumans.index') }}" class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-50">Reset</a>
            </form>

            @if ($canManage)
                <a href="{{ route('pengumumans.create') }}"
                   class="rounded-xl bg-sky-500 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-sky-600">
                    + Buat Pengumuman
                </a>
            @endif
        </div>

        <div class="grid gap-4">
            @forelse ($pengumumans as $pengumuman)
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                @if ($pengumuman->is_pinned)
                                    <span class="rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-700">PENTING</span>
                                @endif
                                <h2 class="text-base font-bold text-slate-900">{{ $pengumuman->judul }}</h2>
                            </div>
                            <p class="mt-1 text-xs text-slate-500">
                                Dipublikasikan {{ $pengumuman->created_at?->format('d/m/Y H:i') }}
                                oleh {{ $pengumuman->user?->username ?? 'Pengurus Rayon' }}
                                @if ($pengumuman->rayon)
                                    · Rayon {{ $pengumuman->rayon->nama_rayon }}
                                @endif
                            </p>
                        </div>

                        @if ($canManage)
                            <div class="flex items-center gap-2">
                                <a href="{{ route('pengumumans.edit', $pengumuman) }}"
                                   class="rounded-lg border border-sky-200 px-2.5 py-1 text-xs font-medium text-sky-700 hover:bg-sky-50">Edit</a>
                                <form method="POST" action="{{ route('pengumumans.destroy', $pengumuman) }}"
                                      onsubmit="return confirm('Hapus pengumuman ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg border border-rose-200 px-2.5 py-1 text-xs font-medium text-rose-700 hover:bg-rose-50">Hapus</button>
                                </form>
                            </div>
                        @endif
                    </div>

                    <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $pengumuman->isi }}</p>

                    @if ($pengumuman->tanggal_kegiatan || $pengumuman->lokasi)
                        <div class="mt-4 flex flex-wrap gap-2 border-t border-slate-100 pt-3 text-xs">
                            @if ($pengumuman->tanggal_kegiatan)
                                <span class="rounded-lg bg-sky-50 px-2.5 py-1 font-medium text-sky-700">
                                    📅 {{ $pengumuman->tanggal_kegiatan->format('d/m/Y') }}
                                </span>
                            @endif
                            @if ($pengumuman->lokasi)
                                <span class="rounded-lg bg-emerald-50 px-2.5 py-1 font-medium text-emerald-700">
                                    📍 {{ $pengumuman->lokasi }}
                                </span>
                            @endif
                        </div>
                    @endif
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-5 py-12 text-center text-slate-500">
                    Belum ada pengumuman rayon.
                </div>
            @endforelse
        </div>

        @if ($pengumumans->hasPages())
            <div>{{ $pengumumans->links() }}</div>
        @endif
    </div>
@endsection

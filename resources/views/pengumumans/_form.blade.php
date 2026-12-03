@php
    $isEdit = isset($pengumuman);
    $action = $isEdit ? route('pengumumans.update', $pengumuman) : route('pengumumans.store');
@endphp

<form method="POST" action="{{ $action }}" class="space-y-5">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div>
        <label for="judul" class="block text-sm font-medium text-slate-700">Judul Pengumuman</label>
        <input id="judul" name="judul" type="text" required maxlength="150"
               value="{{ old('judul', $pengumuman->judul ?? '') }}"
               class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20"
               placeholder="Contoh: Rapat Evaluasi Bulanan Rayon">
    </div>

    <div>
        <label for="isi" class="block text-sm font-medium text-slate-700">Isi Pengumuman</label>
        <textarea id="isi" name="isi" rows="5" required maxlength="2000"
                  class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20"
                  placeholder="Tuliskan informasi kegiatan, pembagian rapor, atau kondisi wilayah rayon...">{{ old('isi', $pengumuman->isi ?? '') }}</textarea>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="tanggal_kegiatan" class="block text-sm font-medium text-slate-700">Tanggal Kegiatan (opsional)</label>
            <input id="tanggal_kegiatan" name="tanggal_kegiatan" type="date"
                   value="{{ old('tanggal_kegiatan', isset($pengumuman) && $pengumuman->tanggal_kegiatan ? $pengumuman->tanggal_kegiatan->format('Y-m-d') : '') }}"
                   class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-sky-500 focus:outline-none">
        </div>

        <div>
            <label for="lokasi" class="block text-sm font-medium text-slate-700">Lokasi / Titik Kumpul</label>
            <input id="lokasi" name="lokasi" type="text" maxlength="150"
                   value="{{ old('lokasi', $pengumuman->lokasi ?? '') }}"
                   class="mt-1 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-sky-500 focus:outline-none"
                   placeholder="Contoh: Ruang Kelas X PPLG 1">
        </div>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="rayon_id" class="block text-sm font-medium text-slate-700">Rayon</label>
            <select id="rayon_id" name="rayon_id"
                    class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm shadow-sm focus:border-sky-500 focus:outline-none">
                <option value="">Semua Rayon</option>
                @foreach ($rayons as $rayon)
                    <option value="{{ $rayon->id }}" @selected((string) old('rayon_id', $pengumuman->rayon_id ?? '') === (string) $rayon->id)>
                        {{ $rayon->nama_rayon }}
                    </option>
                @endforeach
            </select>
        </div>

        <label class="flex items-center gap-2 self-end rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
            <input type="checkbox" name="is_pinned" value="1" @checked(old('is_pinned', $pengumuman->is_pinned ?? false))
                   class="rounded border-slate-300 text-sky-600 focus:ring-sky-500">
            <span>Pin sebagai pengumuman utama</span>
        </label>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        <button type="submit" class="rounded-xl bg-sky-500 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-sky-600">
            {{ $isEdit ? 'Simpan Perubahan' : 'Publikasikan' }}
        </button>
        <a href="{{ route('pengumumans.index') }}" class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
            Batal
        </a>
    </div>
</form>

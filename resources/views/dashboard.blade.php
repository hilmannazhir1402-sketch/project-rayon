@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Rayon')
@section('page-subtitle', 'Ringkasan siswa, kehadiran, jadwal piket, dan kas rayon · ' . now()->format('d/m/Y'))

@section('content')
    <div class="space-y-6">
        {{-- Greeting & quick actions --}}
        <section class="grid gap-6 lg:grid-cols-3">
            <div class="rounded-2xl bg-gradient-to-br from-sky-400 via-sky-500 to-sky-600 p-6 text-white shadow-sm lg:col-span-2">
                <p class="text-sm font-medium text-sky-200">{{ $roleLabel }} · {{ now()->locale('id')->translatedFormat('l, d F Y') }}</p>
                <h2 class="mt-2 text-2xl font-black tracking-tight">Selamat Datang, {{ $greetingName }}!</h2>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-sky-100">
                    Berikut ringkasan operasional Rayon Cicurug 8 hari ini. Pantau kehadiran, jadwal piket,
                    pengumuman, dan saldo kas dalam satu dashboard.
                </p>
                <div class="mt-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-sky-200">Aksi Cepat</p>
                    <div class="mt-2 flex flex-wrap gap-2">
                    @if (auth()->user()?->canManageData())
                        <a href="{{ route('kehadirans.create') }}" class="rounded-xl bg-white px-3.5 py-2 text-xs font-bold text-sky-700 shadow-sm hover:bg-sky-50">
                            + Catat Kehadiran
                        </a>
                        <a href="{{ route('kas-rayons.create') }}" class="rounded-xl bg-sky-500/60 px-3.5 py-2 text-xs font-bold text-white ring-1 ring-white/30 hover:bg-sky-500">
                            + Catat Kas
                        </a>
                        <a href="{{ route('pengumumans.create') }}" class="rounded-xl bg-sky-500/60 px-3.5 py-2 text-xs font-bold text-white ring-1 ring-white/30 hover:bg-sky-500">
                            + Buat Pengumuman
                        </a>
                    @elseif (auth()->user()?->isKetua())
                        <a href="{{ route('kas-rayons.create') }}" class="rounded-xl bg-white px-3.5 py-2 text-xs font-bold text-sky-700 shadow-sm hover:bg-sky-50">
                            + Catat Kas
                        </a>
                        <a href="{{ route('jadwal-pikets.index') }}" class="rounded-xl bg-sky-500/60 px-3.5 py-2 text-xs font-bold text-white ring-1 ring-white/30 hover:bg-sky-500">
                            Tandai Piket
                        </a>
                        <a href="{{ route('dokumentasis.create') }}" class="rounded-xl bg-sky-500/60 px-3.5 py-2 text-xs font-bold text-white ring-1 ring-white/30 hover:bg-sky-500">
                            + Dokumentasi
                        </a>
                    @else
                        <a href="{{ route('jadwal-pikets.index') }}" class="rounded-xl bg-white px-3.5 py-2 text-xs font-bold text-sky-700 shadow-sm hover:bg-sky-50">
                            Lihat Jadwal Piket
                        </a>
                        <a href="{{ route('kehadirans.index') }}" class="rounded-xl bg-sky-500/60 px-3.5 py-2 text-xs font-bold text-white ring-1 ring-white/30 hover:bg-sky-500">
                            Rekap Kehadiran
                        </a>
                        <a href="{{ route('kas-rayons.index') }}" class="rounded-xl bg-sky-500/60 px-3.5 py-2 text-xs font-bold text-white ring-1 ring-white/30 hover:bg-sky-500">
                            Lihat Kas Rayon
                        </a>
                    @endif
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold text-slate-900">Agenda Terdekat</h2>
                    <a href="{{ route('pengumumans.index') }}" class="text-xs font-semibold text-sky-600 hover:underline">Semua</a>
                </div>
                <ul class="mt-3 space-y-3 text-sm">
                    @forelse ($upcomingAgenda as $agenda)
                        <li class="rounded-xl bg-slate-50 px-3 py-2.5">
                            <p class="line-clamp-1 font-semibold text-slate-800">{{ $agenda->judul }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">
                                {{ $agenda->tanggal_kegiatan?->format('d/m/Y') }}
                                @if ($agenda->lokasi) · {{ $agenda->lokasi }} @endif
                            </p>
                        </li>
                    @empty
                        <li class="rounded-xl bg-slate-50 px-3 py-4 text-center text-xs text-slate-500">Belum ada agenda terjadwal.</li>
                    @endforelse
                </ul>
            </div>
        </section>

        {{-- Latest announcements --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-semibold text-slate-900">Pengumuman Terbaru</h2>
                    <p class="text-xs text-slate-500">Informasi penting dari Admin Guru, Ketua Rayon, dan Pembimbing Siswa.</p>
                </div>
                <a href="{{ route('pengumumans.index') }}" class="text-xs font-semibold text-sky-600 hover:underline">Lihat semua →</a>
            </div>
            <div class="mt-4 grid gap-3 lg:grid-cols-2">
                @forelse ($announcements as $announcement)
                    <article class="rounded-xl border border-slate-100 bg-slate-50/70 p-4">
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($announcement->is_pinned)
                                <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-700">PENTING</span>
                            @endif
                            <h3 class="font-semibold text-slate-900">{{ $announcement->judul }}</h3>
                        </div>
                        <p class="mt-1 line-clamp-2 text-sm text-slate-600">{{ $announcement->isi }}</p>
                        <p class="mt-2 text-xs text-slate-400">
                            {{ $announcement->created_at?->format('d/m/Y') }} · {{ $announcement->user?->username ?? 'Pengurus Rayon' }}
                            @if ($announcement->lokasi) · 📍 {{ $announcement->lokasi }} @endif
                        </p>
                    </article>
                @empty
                    <p class="rounded-xl border border-dashed border-slate-200 px-4 py-6 text-center text-sm text-slate-500 lg:col-span-2">
                        Belum ada pengumuman dari pengurus rayon.
                    </p>
                @endforelse
            </div>
        </section>

        {{-- KPI Summary Cards --}}
        <section aria-label="Ringkasan data" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Total siswa</p>
                <p class="mt-2 text-3xl font-bold">{{ number_format($studentsCount, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-slate-500">siswa terdaftar di semua rayon</p>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Total rayon & PS</p>
                <p class="mt-2 text-3xl font-bold">{{ number_format($rayonsCount, 0, ',', '.') }} <span class="text-base font-medium text-slate-400">/ {{ $psCount }} PS</span></p>
                <p class="mt-1 text-xs text-slate-500">rayon aktif dan pembimbing siswa</p>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Hadir hari ini</p>
                <p class="mt-2 text-3xl font-bold text-sky-600">{{ number_format($attendanceCounts[\App\Models\Kehadiran::STATUS_HADIR] ?? 0, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-slate-500">
                    Sakit: {{ $attendanceCounts[\App\Models\Kehadiran::STATUS_SAKIT] ?? 0 }} ·
                    Izin: {{ $attendanceCounts[\App\Models\Kehadiran::STATUS_IZIN] ?? 0 }} ·
                    Alpa: {{ $attendanceCounts[\App\Models\Kehadiran::STATUS_ALPA] ?? 0 }}
                </p>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Saldo kas</p>
                <p class="mt-2 text-3xl font-bold text-emerald-700">Rp {{ number_format($cashBalance, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-slate-500">
                    Masuk Rp {{ number_format($totalPemasukan, 0, ',', '.') }} · Keluar Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                </p>
            </article>
        </section>

        {{-- Rayon Cash Balances & Today Piket --}}
        <section class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="font-semibold text-slate-900">Ringkasan Saldo Kas</h2>
                    <p class="text-xs text-slate-500">Saldo kas rayon Cicurug 8.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Rayon</th>
                                <th class="px-5 py-3 font-semibold">Siswa</th>
                                <th class="px-5 py-3 font-semibold">PS</th>
                                <th class="px-5 py-3 font-semibold text-right">Saldo Kas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($rayonsSummary as $rayon)
                                <tr>
                                    <td class="px-5 py-3 font-medium text-slate-900">{{ $rayon->nama_rayon }}</td>
                                    <td class="px-5 py-3 text-slate-600">{{ $rayon->students_count }}</td>
                                    <td class="px-5 py-3 text-slate-600">{{ $rayon->ps_count }}</td>
                                    <td class="px-5 py-3 text-right font-semibold text-emerald-700">Rp {{ number_format($rayon->saldo_kas, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-5 py-6 text-center text-slate-500">Belum ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <div>
                        <h2 class="font-semibold text-slate-900">Jadwal Piket Hari Ini ({{ ucfirst($todayHari) }})</h2>
                        <p class="text-xs text-slate-500">Siswa yang bertugas piket kebersihan hari ini.</p>
                    </div>
                    <a href="{{ route('jadwal-pikets.index') }}" class="text-xs font-semibold text-sky-600 hover:underline">Lihat semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Siswa</th>
                                <th class="px-5 py-3 font-semibold">Rayon</th>
                                <th class="px-5 py-3 font-semibold">Area Tugas</th>
                                <th class="px-5 py-3 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($todayPikets as $piket)
                                <tr>
                                    <td class="px-5 py-3 font-medium text-slate-900">{{ $piket->student?->nama ?? '-' }}</td>
                                    <td class="px-5 py-3 text-slate-600">{{ $piket->student?->rayon?->nama_rayon ?? '-' }}</td>
                                    <td class="px-5 py-3 text-slate-600 capitalize">{{ $piket->area_tanggung_jawab }}</td>
                                    <td class="px-5 py-3">
                                        @if ($piket->hadir === true)
                                            <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-700">Hadir</span>
                                        @elseif ($piket->hadir === false)
                                            <span class="rounded-full bg-rose-100 px-2 py-0.5 text-xs font-semibold text-rose-700">Tidak</span>
                                        @else
                                            <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-600">Belum</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-5 py-6 text-center text-slate-500">Tidak ada jadwal piket untuk hari {{ ucfirst($todayHari) }}.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        {{-- Recent Students --}}
        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col justify-between gap-2 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center">
                <div>
                    <h2 class="font-semibold">Siswa terbaru</h2>
                    <p class="mt-1 text-sm text-slate-500">Maksimal lima siswa yang terakhir ditambahkan.</p>
                </div>
                <a href="{{ route('students.index') }}" class="text-sm font-semibold text-sky-600 hover:underline">Kelola data siswa →</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Nama siswa</th>
                            <th class="px-5 py-3 font-semibold">NIS</th>
                            <th class="px-5 py-3 font-semibold">Kelas / Rombel</th>
                            <th class="px-5 py-3 font-semibold">Rayon</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentStudents as $student)
                            <tr>
                                <td class="whitespace-nowrap px-5 py-4 font-medium">{{ $student->nama }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $student->nis }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $student->kelas }} / {{ $student->rombel }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $student->rayon?->nama_rayon ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-slate-500">
                                    Belum ada data siswa. Isi data siswa terlebih dahulu agar tampil di sini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Saran / Masukan --}}
        @if ($canSubmitSaran)
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold text-slate-900">Saran / Masukan</h2>
                <p class="mt-1 text-sm text-slate-500">Tulis saran atau masukan kamu untuk rayon. Pesan akan diterima oleh Ketua Rayon dan PS.</p>

                <form method="POST" action="{{ route('saran-masukan.store') }}" class="mt-4 space-y-3">
                    @csrf
                    <div>
                        <label for="isi" class="sr-only">Saran / Masukan</label>
                        <textarea id="isi" name="isi" rows="4" required maxlength="1000"
                                  class="block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm shadow-sm focus:border-sky-500 focus:outline-none focus:ring-2 focus:ring-sky-500/20"
                                  placeholder="Tulis saran atau masukan kamu di sini...">{{ old('isi') }}</textarea>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="rounded-xl bg-sky-500 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-sky-600">
                            Kirim Saran
                        </button>
                    </div>
                </form>
            </section>
        @endif

        @if ($canViewSaran)
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="font-semibold text-slate-900">Masukan dari Siswa</h2>
                        <p class="mt-1 text-sm text-slate-500">Saran/masukan yang dikirim oleh siswa.</p>
                    </div>
                    <span class="rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700">{{ $saranMasukans->count() }} pesan</span>
                </div>

                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                    @forelse ($saranMasukans as $saran)
                        <article class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">{{ $saran->nama }}</p>
                                    <p class="text-xs text-slate-500">{{ $saran->user?->username ? '@'.$saran->user->username : 'Siswa' }}</p>
                                </div>
                                <p class="shrink-0 text-xs text-slate-400">{{ $saran->created_at?->format('d/m/Y H:i') }}</p>
                            </div>
                            <p class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $saran->isi }}</p>
                        </article>
                    @empty
                        <p class="text-sm text-slate-500 sm:col-span-2">Belum ada saran/masukan dari siswa.</p>
                    @endforelse
                </div>
            </section>
        @endif
    </div>
@endsection

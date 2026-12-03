@extends('layouts.app')

@section('title', 'Log Trigger & Transaksi')
@section('page-title', 'Log SQL Trigger & Database Transaction')
@section('page-subtitle', 'Rekam jejak otomatis dari SQL Trigger (kas_audit_logs) dan DB::transaction() (activity_logs)')

@section('content')
    <div class="space-y-6">
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="font-semibold text-slate-900">1. Audit Log Kas Rayon (Otomatis oleh SQL Trigger)</h2>
                <p class="text-xs text-slate-500">Setiap INSERT/UPDATE/DELETE di tabel <code>kas_rayons</code> otomatis memicu update <code>rayons.saldo_kas</code> dan menulis ke <code>kas_audit_logs</code>.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Waktu</th>
                            <th class="px-5 py-3 font-semibold">Aksi Trigger</th>
                            <th class="px-5 py-3 font-semibold">Rayon</th>
                            <th class="px-5 py-3 font-semibold">Jenis</th>
                            <th class="px-5 py-3 font-semibold text-right">Nominal</th>
                            <th class="px-5 py-3 font-semibold text-right">Saldo Setelah</th>
                            <th class="px-5 py-3 font-semibold">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($kasAuditLogs as $log)
                            <tr>
                                <td class="px-5 py-3 text-xs text-slate-500">{{ $log->created_at?->format('d/m/Y H:i:s') }}</td>
                                <td class="px-5 py-3">
                                    <span class="rounded bg-slate-100 px-2 py-0.5 font-mono text-xs font-semibold text-slate-700">{{ $log->aksi }}</span>
                                </td>
                                <td class="px-5 py-3 font-medium">{{ $log->rayon?->nama_rayon ?? '-' }}</td>
                                <td class="px-5 py-3 capitalize">{{ $log->jenis }}</td>
                                <td class="px-5 py-3 text-right">Rp {{ number_format($log->nominal, 0, ',', '.') }}</td>
                                <td class="px-5 py-3 text-right font-semibold text-emerald-700">Rp {{ number_format($log->saldo_setelah, 0, ',', '.') }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ $log->keterangan }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-6 text-center text-slate-500">Belum ada audit log trigger.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($kasAuditLogs->hasPages())
                <div class="border-t border-slate-100 px-5 py-3">{{ $kasAuditLogs->links() }}</div>
            @endif
        </section>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="font-semibold text-slate-900">2. Log Aktivitas Aplikasi (DB::transaction)</h2>
                <p class="text-xs text-slate-500">Ditulis bersamaan dalam satu database transaction agar konsisten dengan tabel utama.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Waktu</th>
                            <th class="px-5 py-3 font-semibold">Pengguna</th>
                            <th class="px-5 py-3 font-semibold">Modul</th>
                            <th class="px-5 py-3 font-semibold">Aksi</th>
                            <th class="px-5 py-3 font-semibold">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($activityLogs as $activity)
                            <tr>
                                <td class="px-5 py-3 text-xs text-slate-500">{{ $activity->created_at?->format('d/m/Y H:i:s') }}</td>
                                <td class="px-5 py-3 font-medium">{{ $activity->user?->username ?? 'Sistem' }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ $activity->modul }}</td>
                                <td class="px-5 py-3"><span class="rounded bg-sky-50 px-2 py-0.5 text-xs font-semibold text-sky-700">{{ $activity->aksi }}</span></td>
                                <td class="px-5 py-3 text-slate-600">{{ $activity->deskripsi }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-6 text-center text-slate-500">Belum ada log aktivitas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($activityLogs->hasPages())
                <div class="border-t border-slate-100 px-5 py-3">{{ $activityLogs->links() }}</div>
            @endif
        </section>
    </div>
@endsection

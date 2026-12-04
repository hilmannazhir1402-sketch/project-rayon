<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\ActivityLog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    /**
     * Tampilkan profil pengguna yang sedang login.
     */
    public function edit(): View
    {
        $user = request()->user();
        $user?->load([
            'student.rayon:id,nama_rayon',
            'ps.rayon:id,nama_rayon',
        ]);

        return view('profile.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Perbarui akun dan data profil pengguna yang sedang login.
     */
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        DB::transaction(function () use ($user, $validated, $request): void {
            $user->update([
                'username' => $validated['username'],
                'email' => $validated['email'],
            ]);

            $student = $user->student;

            if ($student !== null) {
                $student->update([
                    'nomor_hp' => $validated['nomor_hp'] ?? $student->nomor_hp,
                    'rombel' => $validated['rombel'] ?? $student->rombel,
                ]);
            }

            $ps = $user->ps;

            if ($ps !== null) {
                $ps->update([
                    'nomor_hp' => $validated['nomor_hp'] ?? $ps->nomor_hp,
                ]);
            }

            ActivityLog::query()->create([
                'user_id' => $request->user()?->id,
                'aksi' => 'UPDATE',
                'modul' => 'Profil',
                'deskripsi' => 'Memperbarui profil akun '.$user->username.'.',
            ]);
        });

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Perbarui password pengguna yang sedang login.
     */
    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->update(['password' => $request->validated('password')]);

        ActivityLog::query()->create([
            'user_id' => $user->id,
            'aksi' => 'UPDATE',
            'modul' => 'Profil',
            'deskripsi' => 'Mengganti password akun '.$user->username.'.',
        ]);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Password berhasil diganti.');
    }
}

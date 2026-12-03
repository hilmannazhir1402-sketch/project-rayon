<?php

namespace App\Http\Controllers;

use App\Models\SaranMasukan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaranMasukanController extends Controller
{
    /**
     * Store a new suggestion/feedback from a student.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'isi' => ['required', 'string', 'max:1000'],
        ]);

        $user = $request->user();

        DB::transaction(function () use ($validated, $user): void {
            SaranMasukan::query()->create([
                'user_id' => $user?->id,
                'nama' => $user?->student?->nama ?? $user?->username ?? 'Siswa',
                'isi' => $validated['isi'],
            ]);
        });

        return redirect()
            ->route('dashboard')
            ->with('success', 'Saran/masukan berhasil dikirim.');
    }
}

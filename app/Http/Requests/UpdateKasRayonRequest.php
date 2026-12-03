<?php

namespace App\Http\Requests;

use App\Models\KasRayon;
use App\Models\Rayon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateKasRayonRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && $user->canManageData();
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'rayon_id' => ['required', 'integer', Rule::exists(Rayon::class, 'id')],
            'tanggal' => ['required', 'date'],
            'jenis' => ['required', 'string', Rule::in([KasRayon::JENIS_PEMASUKAN, KasRayon::JENIS_PENGELUARAN])],
            'nominal' => ['required', 'integer', 'min:100', 'max:100000000'],
            'keterangan' => ['required', 'string', 'max:500'],
        ];
    }
}

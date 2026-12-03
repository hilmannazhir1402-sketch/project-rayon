<?php

namespace App\Http\Requests;

use App\Models\Rayon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRayonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isGuru() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'nama_rayon' => ['required', 'string', 'max:100', Rule::unique(Rayon::class, 'nama_rayon')],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama_rayon.required' => 'Nama rayon wajib diisi.',
            'nama_rayon.unique' => 'Nama rayon sudah terdaftar.',
        ];
    }
}

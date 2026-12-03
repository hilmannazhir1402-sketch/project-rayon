<?php

namespace App\Http\Requests;

use App\Models\Rayon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePengumumanRequest extends FormRequest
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
            'judul' => ['required', 'string', 'max:150'],
            'isi' => ['required', 'string', 'max:2000'],
            'rayon_id' => ['nullable', 'integer', Rule::exists(Rayon::class, 'id')],
            'tanggal_kegiatan' => ['nullable', 'date'],
            'lokasi' => ['nullable', 'string', 'max:150'],
            'is_pinned' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul pengumuman wajib diisi.',
            'isi.required' => 'Isi pengumuman wajib diisi.',
            'tanggal_kegiatan.date' => 'Tanggal kegiatan tidak valid.',
        ];
    }
}

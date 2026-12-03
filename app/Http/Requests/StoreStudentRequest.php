<?php

namespace App\Http\Requests;

use App\Models\Rayon;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreStudentRequest extends FormRequest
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
            'nis' => ['required', 'string', 'max:20', Rule::unique(Student::class, 'nis')],
            'nama' => ['required', 'string', 'max:150'],
            'kelas' => ['required', 'string', Rule::in(['10', '11', '12'])],
            'rombel' => ['required', 'string', 'max:50'],
            'nomor_hp' => ['nullable', 'string', 'max:20'],
            'tanggal' => ['nullable', 'date'],
            'create_account' => ['nullable', 'boolean'],
            'username' => [
                'nullable',
                'required_if:create_account,1',
                'string',
                'min:3',
                'max:50',
                'alpha_dash',
                Rule::unique(User::class, 'username'),
            ],
            'email' => [
                'nullable',
                'required_if:create_account,1',
                'email',
                'max:255',
                Rule::unique(User::class, 'email'),
            ],
            'password' => ['nullable', 'required_if:create_account,1', 'string', Password::min(6)],
        ];
    }
}

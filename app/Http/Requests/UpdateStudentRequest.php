<?php

namespace App\Http\Requests;

use App\Models\Rayon;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateStudentRequest extends FormRequest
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
        /** @var Student|null $student */
        $student = $this->route('student');
        $linkedUserId = $student?->user_id;

        return [
            'rayon_id' => ['required', 'integer', Rule::exists(Rayon::class, 'id')],
            'nis' => ['required', 'string', 'max:20', Rule::unique(Student::class, 'nis')->ignore($student?->id)],
            'nama' => ['required', 'string', 'max:150'],
            'kelas' => ['required', 'string', Rule::in(['10', '11', '12'])],
            'rombel' => ['required', 'string', 'max:50'],
            'nomor_hp' => ['nullable', 'string', 'max:20'],
            'tanggal' => ['nullable', 'date'],
            'username' => ['nullable', 'string', 'min:3', 'max:50', 'alpha_dash', Rule::unique(User::class, 'username')->ignore($linkedUserId)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique(User::class, 'email')->ignore($linkedUserId)],
            'password' => ['nullable', 'string', Password::min(6)],
        ];
    }
}

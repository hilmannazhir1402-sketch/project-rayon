<?php

namespace App\Http\Requests;

use App\Models\Kehadiran;
use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreKehadiranRequest extends FormRequest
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
            'student_id' => [
                'required',
                'integer',
                Rule::exists(Student::class, 'id'),
                Rule::unique(Kehadiran::class, 'student_id')
                    ->where(fn ($query) => $query->whereDate('tanggal', $this->input('tanggal'))),
            ],
            'tanggal' => ['required', 'date'],
            'status' => [
                'required',
                'string',
                Rule::in([
                    Kehadiran::STATUS_HADIR,
                    Kehadiran::STATUS_SAKIT,
                    Kehadiran::STATUS_IZIN,
                    Kehadiran::STATUS_ALPA,
                ]),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'student_id.unique' => 'Data kehadiran untuk siswa ini pada tanggal tersebut sudah ada.',
        ];
    }
}

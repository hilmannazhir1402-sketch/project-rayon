<?php

namespace App\Http\Requests;

use App\Models\JadwalPiket;
use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateJadwalPiketRequest extends FormRequest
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
            'student_id' => ['required', 'integer', Rule::exists(Student::class, 'id')],
            'hari' => ['required', 'string', Rule::in(JadwalPiket::HARI_LIST)],
            'area_tanggung_jawab' => ['required', 'string', 'max:255'],
        ];
    }
}

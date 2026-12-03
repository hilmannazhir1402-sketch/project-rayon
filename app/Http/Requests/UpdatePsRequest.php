<?php

namespace App\Http\Requests;

use App\Models\Ps;
use App\Models\Rayon;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdatePsRequest extends FormRequest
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
        /** @var Ps|null $ps */
        $ps = $this->route('ps');
        $linkedUserId = $ps?->user_id;

        return [
            'rayon_id' => ['required', 'integer', Rule::exists(Rayon::class, 'id')],
            'nama' => ['required', 'string', 'max:150'],
            'nomor_hp' => ['nullable', 'string', 'max:20'],
            'username' => ['nullable', 'string', 'min:3', 'max:50', 'alpha_dash', Rule::unique(User::class, 'username')->ignore($linkedUserId)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique(User::class, 'email')->ignore($linkedUserId)],
            'password' => ['nullable', 'string', Password::min(6)],
        ];
    }
}

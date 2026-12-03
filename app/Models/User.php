<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['username', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** Role for teacher administrators (Admin Guru). */
    public const ROLE_GURU = 'guru';

    /** Role for the student administrator / rayon chairman (Admin Siswa). */
    public const ROLE_KETUA = 'ketua';

    /** Role for Pengurus Student (PS). */
    public const ROLE_PS = 'ps';

    /** Role for regular students. */
    public const ROLE_SISWA = 'siswa';

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the student profile linked to this user, if any.
     *
     * @return HasOne<Student, $this>
     */
    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    /**
     * Get the PS (Pengurus Student) profile linked to this user, if any.
     *
     * @return HasOne<Ps, $this>
     */
    public function ps(): HasOne
    {
        return $this->hasOne(Ps::class);
    }

    /**
     * Get the activity logs recorded for this user.
     *
     * @return HasMany<ActivityLog, $this>
     */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    /**
     * Determine whether the user is the teacher administrator.
     */
    public function isGuru(): bool
    {
        return $this->role === self::ROLE_GURU;
    }

    /**
     * Determine whether the user is the student administrator (rayon chairman).
     */
    public function isKetua(): bool
    {
        return $this->role === self::ROLE_KETUA;
    }

    /**
     * Determine whether the user has the PS role.
     */
    public function isPs(): bool
    {
        return $this->role === self::ROLE_PS;
    }

    /**
     * Determine whether the user has the siswa role.
     */
    public function isSiswa(): bool
    {
        return $this->role === self::ROLE_SISWA;
    }

    /**
     * Determine whether the user may manage student, attendance, piket,
     * and announcement data (Admin Guru and PS).
     */
    public function canManageData(): bool
    {
        return $this->isGuru() || $this->isPs();
    }

    /**
     * Determine whether the user may fully manage kas transactions.
     */
    public function canManageCash(): bool
    {
        return $this->canManageData();
    }

    /**
     * Determine whether the user may record a new kas transaction.
     * The student administrator may add cash but not edit or delete it.
     */
    public function canAddCash(): bool
    {
        return $this->canManageCash() || $this->isKetua();
    }

    /**
     * Determine whether the user may update piket attendance.
     */
    public function canManagePiketPresence(): bool
    {
        return $this->canManageData() || $this->isKetua();
    }

    /**
     * Determine whether the user may add or remove documentation photos.
     */
    public function canManageDocumentation(): bool
    {
        return $this->isPs() || $this->isKetua();
    }

    /**
     * Human readable label for the user's role.
     */
    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_GURU => 'Admin Guru',
            self::ROLE_KETUA => 'Admin Siswa (Ketua Rayon)',
            self::ROLE_PS => 'Pembimbing Siswa (PS)',
            default => 'Siswa',
        };
    }
}

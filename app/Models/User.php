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
    /** Role untuk administrator guru (Admin Guru). */
    public const ROLE_GURU = 'guru';

    /** Role untuk administrator siswa / ketua rayon (Admin Siswa). */
    public const ROLE_KETUA = 'ketua';

    /** Role untuk Pengurus Siswa (PS). */
    public const ROLE_PS = 'ps';

    /** Role untuk siswa biasa. */
    public const ROLE_SISWA = 'siswa';

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Ambil atribut yang harus dikonversi tipe datanya.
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
     * Ambil profil siswa yang terhubung dengan pengguna ini, jika ada.
     *
     * @return HasOne<Student, $this>
     */
    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    /**
     * Ambil profil PS (Pengurus Siswa) yang terhubung dengan pengguna ini, jika ada.
     *
     * @return HasOne<Ps, $this>
     */
    public function ps(): HasOne
    {
        return $this->hasOne(Ps::class);
    }

    /**
     * Ambil log aktivitas yang tercatat untuk pengguna ini.
     *
     * @return HasMany<ActivityLog, $this>
     */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    /**
     * Periksa apakah pengguna adalah administrator guru.
     */
    public function isGuru(): bool
    {
        return $this->role === self::ROLE_GURU;
    }

    /**
     * Periksa apakah pengguna adalah administrator siswa (ketua rayon).
     */
    public function isKetua(): bool
    {
        return $this->role === self::ROLE_KETUA;
    }

    /**
     * Periksa apakah pengguna memiliki role PS.
     */
    public function isPs(): bool
    {
        return $this->role === self::ROLE_PS;
    }

    /**
     * Periksa apakah pengguna memiliki role siswa.
     */
    public function isSiswa(): bool
    {
        return $this->role === self::ROLE_SISWA;
    }

    /**
     * Periksa apakah pengguna boleh mengelola data siswa, kehadiran, piket,
     * dan pengumuman (Admin Guru dan PS).
     */
    public function canManageData(): bool
    {
        return $this->isGuru() || $this->isPs();
    }

    /**
     * Periksa apakah pengguna boleh mengelola seluruh transaksi kas.
     */
    public function canManageCash(): bool
    {
        return $this->canManageData();
    }

    /**
     * Periksa apakah pengguna boleh mencatat transaksi kas baru.
     * Administrator siswa boleh menambah kas, tetapi tidak boleh mengubah atau menghapusnya.
     */
    public function canAddCash(): bool
    {
        return $this->canManageCash() || $this->isKetua();
    }

    /**
     * Periksa apakah pengguna boleh memperbarui kehadiran piket.
     */
    public function canManagePiketPresence(): bool
    {
        return $this->canManageData() || $this->isKetua();
    }

    /**
     * Periksa apakah pengguna boleh menambah atau menghapus foto dokumentasi.
     */
    public function canManageDocumentation(): bool
    {
        return $this->isPs() || $this->isKetua();
    }

    /**
     * Ambil label role pengguna yang mudah dibaca.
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

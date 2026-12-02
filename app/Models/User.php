<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'email', 'phone', 'role', 'kelas', 'is_active', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function managedRooms(): HasMany
    {
        return $this->hasMany(Room::class, 'pic_user_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(Report::class, 'reporter_id');
    }

    public function workAssignments(): HasMany
    {
        return $this->hasMany(WorkAssignment::class, 'technician_id');
    }

    public function isRoomPic(): bool
    {
        return $this->managedRooms()->exists();
    }

    public function roleLabel(): string
    {
        return match ($this->role) {
            'admin_sistem' => 'Admin Sistem',
            'admin_sarpras' => 'Admin Sarpras',
            'pimpinan' => 'Pimpinan Sekolah',
            'petugas' => 'Petugas',
            'guru' => $this->isRoomPic() ? 'Guru · PJ ruangan' : 'Guru',
            'siswa' => $this->kelas ? "Siswa · {$this->kelas}" : 'Siswa',
            default => ucfirst($this->role),
        };
    }

    public function workspaceSubtitle(): string
    {
        return match ($this->role) {
            'admin_sistem' => 'Admin Sistem',
            'admin_sarpras' => 'Admin Sarpras',
            'pimpinan' => 'Pimpinan Sekolah',
            'petugas' => 'Petugas',
            'guru' => $this->isRoomPic() ? 'Penanggung jawab' : 'Pelapor · Guru',
            'siswa' => 'Pelapor · Siswa',
            default => 'Pengguna',
        };
    }
}

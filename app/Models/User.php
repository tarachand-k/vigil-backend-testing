<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'password_change_required',
        'role',
        'client_id',
        'last_login_at',
        'password_changed_at',
        'password_expires_at',
        'is_active'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function client() {
        return $this->belongsTo(Client::class);
    }

    public function passwordHistory() {
        return $this->hasMany(PasswordHistory::class);
    }

    public function createdClients() {
        return $this->hasMany(Client::class, 'created_by');
    }

    public function createdLicenses() {
        return $this->hasMany(License::class, 'created_by');
    }

    public function createdServerPairs() {
        return $this->hasMany(ServerPair::class, 'created_by');
    }

    public function createdServers() {
        return $this->hasMany(Server::class, 'created_by');
    }

    public function activityLogs() {
        return $this->hasMany(ActivityLog::class);
    }

    public function isAdmin(): bool {
        return $this->role->isAdmin();
    }

    public function isSuperAdmin(): bool {
        return $this->role->isSuperAdmin();
    }

    public function isUser() {
        return $this->role === 'user';
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
            'password_changed_at' => 'datetime',
            'password_expires_at' => 'datetime',
            'is_active' => 'boolean',
            'password_change_required' => 'boolean',
            'role' => UserRole::class
        ];
    }
}

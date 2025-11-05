<?php

namespace App\Models;

use Abbasudo\Purity\Traits\Filterable;
use App\Enums\ServerRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Server extends Model
{
    use HasFactory, Filterable, SoftDeletes;

    public $filterFields = [
        'client_id',
        'client_application_id',
        'hostname',
        'ip_address',
        'role',
        'app_type_id',
        'comment',
        'owner_name',
        'owner_mobile',
        'owner_email',
        'server_type_id',
        'created_by',
    ];

    protected $fillable = [
        'client_id',
        'client_application_id',
        'hostname',
        'ip_address',
        'role',
        'app_type_id',
        'comment',
        'owner_name',
        'owner_mobile',
        'owner_email',
        'server_type_id',
        'created_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'role' => ServerRole::class
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function appType(): BelongsTo
    {
        return $this->belongsTo(AppType::class);
    }

    public function serverType(): BelongsTo
    {
        return $this->belongsTo(ServerType::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function dcPair(): HasOne
    {
        return $this->hasOne(ServerPair::class, 'dc_server_id');
    }

    public function drPair(): HasOne
    {
        return $this->hasOne(ServerPair::class, 'dr_server_id');
    }

    public function getPairAttribute()
    {
        if ($this->role === ServerRole::DC) {
            return $this->dcPair;
        } elseif ($this->role === ServerRole::DR) {
            return $this->drPair;
        }
        return null; // STANDALONE servers or other roles won't have a pair this way
    }

    public function getPairedServerAttribute()
    {
        if (!$this->pair) {
            return null;
        }

        if ($this->role === ServerRole::DC) {
            return $this->pair->drServer;
        }

        if ($this->role === ServerRole::DR) {
            return $this->pair->dcServer;
        }

        return null;
    }

    public function ports(): HasMany
    {
        return $this->hasMany(ServerPort::class);
    }

    public function fileScans(): HasMany
    {
        return $this->hasMany(FileScan::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function isPaired(): bool
    {
        return $this->role->isPaired() && $this->pair !== null;
    }

    public function isStandalone(): bool
    {
        return $this->role === ServerRole::STANDALONE;
    }

    public function isDC(): bool
    {
        return $this->role === ServerRole::DC;
    }

    public function isDR(): bool
    {
        return $this->role === ServerRole::DR;
    }

    public function clientApplication(): BelongsTo
    {
        return $this->belongsTo(ClientApplication::class, 'client_application_id');
    }
}

<?php

namespace App\Models;

use App\Enums\PortType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServerPort extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'server_id',
        'port_number',
        'port_type',
        'description',
        'created_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
        'port_type' => PortType::class
    ];

    public function server()
    {
        return $this->belongsTo(Server::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isTCP(): bool
    {
        return $this->port_type->isTCP();
    }

    public function isUDP(): bool
    {
        return $this->port_type->isUDP();
    }
} 
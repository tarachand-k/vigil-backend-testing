<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FileScan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'server_id',
        'path',
        'is_excluded',
        'is_critical',
        'description',
        'created_by',
    ];

    protected $casts = [
        'is_excluded' => 'boolean',
        'is_critical' => 'boolean',
    ];

    public function server()
    {
        return $this->belongsTo(Server::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
} 
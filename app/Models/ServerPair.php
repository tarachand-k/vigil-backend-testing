<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServerPair extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'client_id',
        'dc_server_id',
        'dr_server_id',
        'created_by',
        'ports_diff_enabled',
        'filescan_diff_enabled',
        'services_diff_enabled',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    public function client() {
        return $this->belongsTo(Client::class);
    }

    public function dcServer() {
        return $this->belongsTo(Server::class, 'dc_server_id');
    }

    public function drServer() {
        return $this->belongsTo(Server::class, 'dr_server_id');
    }

    public function creator() {
        return $this->belongsTo(User::class, 'created_by');
    }
}

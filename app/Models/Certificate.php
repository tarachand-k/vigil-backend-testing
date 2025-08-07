<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'server_id',
        'created_by',
        'certificate_path',
        'expiry_date',
    ];

    public function client(): BelongsTo {
        return $this->belongsTo(Client::class);
    }

    public function server(): BelongsTo {
        return $this->belongsTo(Server::class);
    }

    public function creator(): BelongsTo {
        return $this->belongsTo(User::class, 'created_by');
    }

    protected function casts(): array {
        return [
            'expiry_date' => 'date',
        ];
    }
}

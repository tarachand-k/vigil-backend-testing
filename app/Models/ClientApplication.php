<?php

namespace App\Models;

use Abbasudo\Purity\Traits\Filterable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClientApplication extends Model
{
    use Filterable;

    public $filterFields = [
        'client_id',
        'name',
        'description',
        'is_active',
    ];

    protected $fillable = [
        'client_id',
        'name',
        'description',
        'is_active',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function servers(): HasMany
    {
        return $this->hasMany(Server::class, 'client_application_id');
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}

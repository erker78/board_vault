<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class locations extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'note',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function boards()
    {
        return $this->hasMany(boards::class, 'location_id');
    }

    public function incomingTransactions()
    {
        return $this->hasMany(inventory_transactions::class, 'to_location_id');
    }

    public function outgoingTransactions()
    {
        return $this->hasMany(inventory_transactions::class, 'from_location_id');
    }
}

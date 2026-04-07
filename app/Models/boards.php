<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class boards extends Model
{
    use HasFactory;
    use SoftDeletes;

    public const STATUS_IN_STOCK = 'in_stock';
    public const STATUS_RESERVED = 'reserved';
    public const STATUS_OUT = 'out';
    public const STATUS_SCRAP = 'scrap';

    protected $fillable = [
        'board_code',
        'board_uid',
        'material_id',
        'location_id',
        'length_mm',
        'width_mm',
        'thickness_mm',
        'status',
        'inbound_at',
        'last_moved_at',
        'note',
    ];

    protected $casts = [
        'inbound_at' => 'datetime',
        'last_moved_at' => 'datetime',
    ];

    public static function statusOptions()
    {
        return [
            self::STATUS_IN_STOCK => __('ui.in_stock'),
            self::STATUS_RESERVED => __('ui.reserved'),
            self::STATUS_OUT => __('ui.out'),
            self::STATUS_SCRAP => __('ui.scrap'),
        ];
    }

    public function material()
    {
        return $this->belongsTo(materials::class, 'material_id');
    }

    public function location()
    {
        return $this->belongsTo(locations::class, 'location_id');
    }

    public function inventoryTransactions()
    {
        return $this->hasMany(inventory_transactions::class, 'board_id')->latest('occurred_at');
    }
}

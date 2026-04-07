<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class inventory_transactions extends Model
{
    use HasFactory;

    public const ACTION_IN = 'IN';
    public const ACTION_OUT = 'OUT';
    public const ACTION_MOVE = 'MOVE';
    public const ACTION_ADJUST = 'ADJUST';
    public const ACTION_SCRAP = 'SCRAP';

    public const SOURCE_MANUAL = 'manual';
    public const SOURCE_QRCODE = 'qrcode';
    public const SOURCE_IMPORT = 'import';
    public const SOURCE_API = 'api';

    protected $fillable = [
        'tx_uid',
        'board_id',
        'action',
        'from_location_id',
        'to_location_id',
        'occurred_at',
        'operator_user_id',
        'source',
        'remark',
    ];

    protected $casts = [
        'occurred_at' => 'datetime',
    ];

    public static function actionOptions()
    {
        return [
            self::ACTION_IN => __('ui.inbound'),
            self::ACTION_OUT => __('ui.outbound'),
            self::ACTION_MOVE => __('ui.move'),
            self::ACTION_ADJUST => __('ui.adjust'),
            self::ACTION_SCRAP => __('ui.scrap'),
        ];
    }

    public static function sourceOptions()
    {
        return [
            self::SOURCE_MANUAL => __('ui.manual'),
            self::SOURCE_QRCODE => __('ui.qr_code_source'),
            self::SOURCE_IMPORT => __('ui.import'),
            self::SOURCE_API => __('ui.api'),
        ];
    }

    public function board()
    {
        return $this->belongsTo(boards::class, 'board_id');
    }

    public function fromLocation()
    {
        return $this->belongsTo(locations::class, 'from_location_id');
    }

    public function toLocation()
    {
        return $this->belongsTo(locations::class, 'to_location_id');
    }

    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_user_id');
    }
}

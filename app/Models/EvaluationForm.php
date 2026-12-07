<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluationForm extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'gender',
        'phone',
        'email',
        'question',
        'improvements',
        'intraoral_image_1',
        'intraoral_image_2',
        'intraoral_image_3',
        'intraoral_image_4',
        'status',
        'notes',
    ];

    public const STATUS_PENDING = '新填單';
    public const STATUS_NOT_REPLIED = '追蹤中 (未接)';
    public const STATUS_CONTACTED = '追蹤中 (考慮中)';
    public const STATUS_BOOKED = '已預約諮詢';
    public const STATUS_NO_NEED = '不需要';

    public const STATUS = [
        self::STATUS_PENDING => 0,
        self::STATUS_NOT_REPLIED => 1,
        self::STATUS_CONTACTED => 2,
        self::STATUS_BOOKED => 3,
        self::STATUS_NO_NEED => 4,
    ];
}

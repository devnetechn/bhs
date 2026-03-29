<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MaternalRecord extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id', 'last_menstrual_period', 'expected_delivery_date',
        'gravida', 'para', 'abortion', 'status', 'delivery_date',
        'delivery_type', 'complications', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'last_menstrual_period' => 'date',
            'expected_delivery_date' => 'date',
            'delivery_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (MaternalRecord $record) {
            if ($record->last_menstrual_period && !$record->expected_delivery_date) {
                $record->expected_delivery_date = Carbon::parse($record->last_menstrual_period)->addDays(280);
            }
        });
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VitalSign extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id', 'medical_record_id', 'recorded_by', 'temperature',
        'systolic_bp', 'diastolic_bp', 'heart_rate', 'respiratory_rate',
        'oxygen_saturation', 'weight_kg', 'height_cm', 'bmi', 'notes', 'recorded_at',
    ];

    protected function casts(): array
    {
        return [
            'recorded_at' => 'datetime',
            'temperature' => 'decimal:1',
            'weight_kg' => 'decimal:2',
            'height_cm' => 'decimal:2',
            'bmi' => 'decimal:1',
            'oxygen_saturation' => 'decimal:1',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (VitalSign $vitalSign) {
            if ($vitalSign->weight_kg && $vitalSign->height_cm) {
                $heightM = $vitalSign->height_cm / 100;
                $vitalSign->bmi = round($vitalSign->weight_kg / ($heightM * $heightM), 1);
            }
        });
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function medicalRecord(): BelongsTo
    {
        return $this->belongsTo(MedicalRecord::class);
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Immunization extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id', 'medical_record_id', 'administered_by', 'vaccine_name',
        'dose_number', 'date_administered', 'next_dose_due', 'lot_number',
        'site', 'adverse_reactions',
    ];

    protected function casts(): array
    {
        return [
            'date_administered' => 'date',
            'next_dose_due' => 'date',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function medicalRecord(): BelongsTo
    {
        return $this->belongsTo(MedicalRecord::class);
    }

    public function administeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'administered_by');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'patient_id_number', 'first_name', 'middle_name', 'last_name',
        'date_of_birth', 'sex', 'civil_status', 'address', 'barangay',
        'municipality', 'province', 'phone', 'emergency_contact_name',
        'emergency_contact_phone', 'blood_type', 'allergies',
        'existing_conditions', 'philhealth_number', 'registered_by',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'allergies' => 'encrypted',
            'existing_conditions' => 'encrypted',
            'philhealth_number' => 'encrypted',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Patient $patient) {
            if (empty($patient->patient_id_number)) {
                $year = now()->year;
                $lastPatient = static::withTrashed()
                    ->whereYear('created_at', $year)
                    ->orderByDesc('id')
                    ->first();
                $nextNumber = $lastPatient ? ($lastPatient->id + 1) : 1;
                $patient->patient_id_number = sprintf('BHC-%d-%05d', $year, $nextNumber);
            }
        });
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->middle_name} {$this->last_name}");
    }

    public function getAgeAttribute(): int
    {
        return $this->date_of_birth ? $this->date_of_birth->age : 0;
    }

    public function registeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function medicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class);
    }

    public function immunizations(): HasMany
    {
        return $this->hasMany(Immunization::class);
    }

    public function vitalSigns(): HasMany
    {
        return $this->hasMany(VitalSign::class);
    }

    public function maternalRecords(): HasMany
    {
        return $this->hasMany(MaternalRecord::class);
    }

    public function latestVitalSign()
    {
        return $this->hasOne(VitalSign::class)->latestOfMany();
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVitalSignRequest;
use App\Models\Patient;

class VitalSignController extends Controller
{
    /**
     * Store a new vital sign record for the given patient.
     * BMI is auto-calculated by the VitalSign model's saving event.
     */
    public function store(StoreVitalSignRequest $request, Patient $patient)
    {
        $patient->vitalSigns()->create(array_merge(
            $request->validated(),
            [
                'recorded_by' => auth()->id(),
                'recorded_at' => now(),
            ]
        ));

        return redirect()
            ->route('patients.show', ['patient' => $patient, 'tab' => 'vitals'])
            ->with('success', 'Vital signs recorded successfully.');
    }
}

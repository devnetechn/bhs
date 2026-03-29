<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreImmunizationRequest;
use App\Models\Immunization;
use App\Models\Patient;

class ImmunizationController extends Controller
{
    /**
     * Store a new immunization record for the given patient.
     */
    public function store(StoreImmunizationRequest $request, Patient $patient)
    {
        $patient->immunizations()->create(array_merge(
            $request->validated(),
            ['administered_by' => auth()->id()]
        ));

        return redirect()
            ->route('patients.show', ['patient' => $patient, 'tab' => 'immunizations'])
            ->with('success', 'Immunization record added successfully.');
    }

    /**
     * Delete an immunization record.
     */
    public function destroy(Patient $patient, Immunization $immunization)
    {
        $immunization->delete();

        return redirect()
            ->route('patients.show', ['patient' => $patient, 'tab' => 'immunizations'])
            ->with('success', 'Immunization record removed.');
    }
}

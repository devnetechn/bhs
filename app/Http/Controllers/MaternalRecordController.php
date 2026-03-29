<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMaternalRecordRequest;
use App\Models\MaternalRecord;
use App\Models\Patient;

class MaternalRecordController extends Controller
{
    /**
     * Store a new maternal care record for the given patient.
     * Expected delivery date is auto-calculated by the MaternalRecord model.
     */
    public function store(StoreMaternalRecordRequest $request, Patient $patient)
    {
        $patient->maternalRecords()->create($request->validated());

        return redirect()
            ->route('patients.show', ['patient' => $patient, 'tab' => 'maternal'])
            ->with('success', 'Maternal care record added successfully.');
    }

    /**
     * Update an existing maternal care record.
     */
    public function update(StoreMaternalRecordRequest $request, Patient $patient, MaternalRecord $maternalRecord)
    {
        $maternalRecord->update($request->validated());

        return redirect()
            ->route('patients.show', ['patient' => $patient, 'tab' => 'maternal'])
            ->with('success', 'Maternal care record updated.');
    }
}

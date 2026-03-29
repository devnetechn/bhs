<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Patient;
use App\Services\PatientSearchService;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function __construct(private PatientSearchService $searchService) {}

    /**
     * Display a listing of patients with search and filtering.
     */
    public function index(Request $request)
    {
        $patients = $this->searchService->search(
            $request->search,
            $request->barangay,
            $request->sex,
        );

        return view('patients.index', compact('patients'));
    }

    /**
     * Show the form for creating a new patient.
     */
    public function create()
    {
        return view('patients.create');
    }

    /**
     * Store a newly created patient in the database.
     */
    public function store(StorePatientRequest $request)
    {
        $patient = Patient::create(array_merge(
            $request->validated(),
            ['registered_by' => auth()->id()]
        ));

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', 'Patient registered successfully. ID: ' . $patient->patient_id_number);
    }

    /**
     * Display the specified patient profile with tabbed sections.
     */
    public function show(Patient $patient, Request $request)
    {
        $tab = $request->get('tab', 'info');

        $patient->load([
            'medicalRecords.diagnoses',
            'medicalRecords.attendingUser',
            'immunizations.administeredBy',
            'vitalSigns',
            'maternalRecords',
            'appointments.assignedTo',
        ]);

        return view('patients.show', compact('patient', 'tab'));
    }

    /**
     * Show the form for editing the specified patient.
     */
    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    /**
     * Update the specified patient in the database.
     */
    public function update(UpdatePatientRequest $request, Patient $patient)
    {
        $patient->update($request->validated());

        return redirect()
            ->route('patients.show', $patient)
            ->with('success', 'Patient information updated.');
    }

    /**
     * Soft-delete the specified patient record.
     */
    public function destroy(Patient $patient)
    {
        $patient->delete();

        return redirect()
            ->route('patients.index')
            ->with('success', 'Patient record archived.');
    }
}

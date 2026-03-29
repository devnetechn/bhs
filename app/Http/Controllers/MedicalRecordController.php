<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMedicalRecordRequest;
use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Services\MedicalRecordService;
use Illuminate\Http\Request;

class MedicalRecordController extends Controller
{
    public function __construct(private MedicalRecordService $recordService) {}

    /**
     * Display all medical records across all patients.
     */
    public function allRecords(Request $request)
    {
        $query = MedicalRecord::with(['patient', 'diagnoses', 'attendingUser'])
            ->latest('visit_date');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('patient_id_number', 'like', "%{$search}%");
            });
        }

        if ($request->filled('record_type')) {
            $query->where('record_type', $request->record_type);
        }

        $records = $query->paginate(15)->withQueryString();

        return view('records.all', compact('records'));
    }

    /**
     * Display medical records for a specific patient.
     */
    public function index(Patient $patient)
    {
        $records = $patient->medicalRecords()
            ->with(['diagnoses', 'attendingUser', 'vitalSign'])
            ->latest('visit_date')
            ->paginate(10);

        return view('records.index', compact('patient', 'records'));
    }

    /**
     * Show the form for creating a new medical record.
     */
    public function create(Patient $patient, Request $request)
    {
        $appointment = $request->appointment_id ? Appointment::find($request->appointment_id) : null;
        return view('records.create', compact('patient', 'appointment'));
    }

    /**
     * Store a newly created medical record.
     */
    public function store(Patient $patient, StoreMedicalRecordRequest $request)
    {
        $record = $this->recordService->createRecord([
            'record' => array_merge(
                $request->only([
                    'visit_date', 'chief_complaint', 'history_of_present_illness',
                    'physical_examination', 'assessment', 'plan', 'record_type', 'appointment_id',
                ]),
                ['patient_id' => $patient->id, 'attending_user_id' => auth()->id()]
            ),
            'diagnoses' => $request->input('diagnoses', []),
            'prescriptions' => $request->input('prescriptions', []),
            'vital_signs' => $request->input('vital_signs', []),
        ]);

        return redirect()
            ->route('records.show', $record)
            ->with('success', 'Medical record created successfully.');
    }

    /**
     * Display the specified medical record.
     */
    public function show(MedicalRecord $record)
    {
        $record->load(['patient', 'diagnoses', 'prescriptions', 'vitalSign', 'attendingUser', 'appointment']);
        return view('records.show', compact('record'));
    }

    /**
     * Show the form for editing the specified medical record.
     */
    public function edit(MedicalRecord $record)
    {
        $record->load(['patient', 'diagnoses', 'prescriptions', 'vitalSign']);
        return view('records.edit', compact('record'));
    }

    /**
     * Update the specified medical record.
     */
    public function update(StoreMedicalRecordRequest $request, MedicalRecord $record)
    {
        $this->recordService->updateRecord($record, [
            'record' => $request->only([
                'visit_date', 'chief_complaint', 'history_of_present_illness',
                'physical_examination', 'assessment', 'plan', 'record_type',
            ]),
            'diagnoses' => $request->input('diagnoses', []),
            'prescriptions' => $request->input('prescriptions', []),
        ]);

        return redirect()
            ->route('records.show', $record)
            ->with('success', 'Medical record updated.');
    }

    /**
     * Display the medical record in a printable format.
     */
    public function print(MedicalRecord $record)
    {
        $record->load(['patient', 'diagnoses', 'prescriptions', 'vitalSign', 'attendingUser']);
        return view('records.print', compact('record'));
    }
}

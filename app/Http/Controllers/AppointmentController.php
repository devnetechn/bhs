<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAppointmentRequest;
use App\Http\Requests\UpdateAppointmentRequest;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use App\Services\AppointmentConflictService;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function __construct(private AppointmentConflictService $conflictService) {}

    /**
     * Display a paginated, filterable list of appointments.
     */
    public function index(Request $request)
    {
        $query = Appointment::with(['patient', 'assignedTo']);

        if ($request->filled('date_from')) {
            $query->where('appointment_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('appointment_date', '<=', $request->date_to);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $appointments = $query->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('appointments.index', compact('appointments'));
    }

    /**
     * Show the form for creating a new appointment.
     */
    public function create(Request $request)
    {
        $patients = Patient::orderBy('last_name')->get();
        $providers = User::whereHas('roles', fn ($q) => $q->whereIn('name', ['doctor', 'nurse']))->get();
        $selectedPatient = $request->patient_id ? Patient::find($request->patient_id) : null;

        return view('appointments.create', compact('patients', 'providers', 'selectedPatient'));
    }

    /**
     * Store a newly created appointment.
     */
    public function store(StoreAppointmentRequest $request)
    {
        if ($request->assigned_to) {
            $hasConflict = $this->conflictService->hasConflict(
                $request->assigned_to,
                $request->appointment_date,
                $request->appointment_time,
                $request->duration_minutes ?? 30
            );

            if ($hasConflict) {
                return back()->withInput()->with('error', 'Schedule conflict detected. The selected provider already has an appointment at this time.');
            }
        }

        $appointment = Appointment::create(array_merge(
            $request->validated(),
            ['created_by' => auth()->id()]
        ));

        return redirect()->route('appointments.show', $appointment)
            ->with('success', 'Appointment scheduled successfully.');
    }

    /**
     * Display the specified appointment.
     */
    public function show(Appointment $appointment)
    {
        $appointment->load(['patient', 'assignedTo', 'createdBy', 'medicalRecord']);

        return view('appointments.show', compact('appointment'));
    }

    /**
     * Show the form for editing the specified appointment.
     */
    public function edit(Appointment $appointment)
    {
        $patients = Patient::orderBy('last_name')->get();
        $providers = User::whereHas('roles', fn ($q) => $q->whereIn('name', ['doctor', 'nurse']))->get();

        return view('appointments.edit', compact('appointment', 'patients', 'providers'));
    }

    /**
     * Update the specified appointment.
     */
    public function update(UpdateAppointmentRequest $request, Appointment $appointment)
    {
        if ($request->assigned_to) {
            $hasConflict = $this->conflictService->hasConflict(
                $request->assigned_to,
                $request->appointment_date,
                $request->appointment_time,
                $request->duration_minutes ?? 30,
                $appointment->id
            );

            if ($hasConflict) {
                return back()->withInput()->with('error', 'Schedule conflict detected. The selected provider already has an appointment at this time.');
            }
        }

        $appointment->update($request->validated());

        return redirect()->route('appointments.show', $appointment)
            ->with('success', 'Appointment updated successfully.');
    }

    /**
     * Update the status of an appointment (inline status change).
     */
    public function updateStatus(Request $request, Appointment $appointment)
    {
        $request->validate([
            'status' => 'required|in:scheduled,confirmed,in_progress,completed,cancelled,no_show',
        ]);

        $appointment->update(['status' => $request->status]);

        return back()->with('success', 'Appointment status updated to ' . ucfirst(str_replace('_', ' ', $request->status)) . '.');
    }

    /**
     * Remove the specified appointment (soft delete).
     */
    public function destroy(Appointment $appointment)
    {
        $appointment->delete();

        return redirect()->route('appointments.index')
            ->with('success', 'Appointment deleted successfully.');
    }

    /**
     * Display the calendar view for appointments.
     */
    public function calendar(Request $request)
    {
        $month = (int) $request->get('month', now()->month);
        $year = (int) $request->get('year', now()->year);

        $appointments = Appointment::with('patient')
            ->whereMonth('appointment_date', $month)
            ->whereYear('appointment_date', $year)
            ->where('status', '!=', 'cancelled')
            ->orderBy('appointment_time')
            ->get()
            ->groupBy(fn ($a) => $a->appointment_date->format('Y-m-d'));

        return view('appointments.calendar', compact('appointments', 'month', 'year'));
    }

    /**
     * Return available time slots for a provider on a given date (JSON).
     */
    public function availableSlots(Request $request)
    {
        $request->validate([
            'user_id'  => 'required|exists:users,id',
            'date'     => 'required|date',
            'duration' => 'nullable|integer|min:15|max:120',
        ]);

        $slots = $this->conflictService->getAvailableSlots(
            $request->user_id,
            $request->date,
            $request->integer('duration', 30)
        );

        return response()->json($slots);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\Patient;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_patients' => Patient::count(),
            'today_appointments' => Appointment::whereDate('appointment_date', today())->count(),
            'pending_appointments' => Appointment::where('status', 'scheduled')->count(),
            'monthly_visits' => MedicalRecord::whereMonth('visit_date', now()->month)->whereYear('visit_date', now()->year)->count(),
        ];

        $todayAppointments = Appointment::with('patient')
            ->whereDate('appointment_date', today())
            ->orderBy('appointment_time')
            ->limit(10)
            ->get();

        $recentPatients = Patient::latest()->limit(10)->get();

        $charts = [];

        return view('dashboard', compact('stats', 'todayAppointments', 'recentPatients', 'charts'));
    }
}

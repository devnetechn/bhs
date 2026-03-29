<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Diagnosis;
use App\Models\Immunization;
use App\Models\MaternalRecord;
use App\Models\MedicalRecord;
use App\Models\Patient;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    public function getMonthlyVisitTrend(int $months = 12): array
    {
        $data = MedicalRecord::select(
                DB::raw("TO_CHAR(visit_date, 'YYYY-MM') as month"),
                DB::raw('COUNT(*) as count')
            )
            ->where('visit_date', '>=', now()->subMonths($months))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return [
            'labels' => $data->pluck('month')->map(fn($m) => Carbon::parse($m . '-01')->format('M Y'))->toArray(),
            'datasets' => [[
                'label' => 'Patient Visits',
                'data' => $data->pluck('count')->toArray(),
                'borderColor' => '#0d6efd',
                'backgroundColor' => 'rgba(13, 110, 253, 0.1)',
                'fill' => true,
                'tension' => 0.3,
            ]],
        ];
    }

    public function getAppointmentTypeDistribution(?string $startDate = null, ?string $endDate = null): array
    {
        $query = Appointment::select('type', DB::raw('COUNT(*) as count'))
            ->when($startDate, fn($q) => $q->where('appointment_date', '>=', $startDate))
            ->when($endDate, fn($q) => $q->where('appointment_date', '<=', $endDate))
            ->groupBy('type')
            ->orderByDesc('count')
            ->get();

        $colors = ['#0d6efd', '#198754', '#ffc107', '#dc3545', '#0dcaf0', '#6f42c1', '#fd7e14', '#20c997', '#d63384'];

        return [
            'labels' => $query->pluck('type')->map(fn($t) => ucfirst(str_replace('_', ' ', $t)))->toArray(),
            'datasets' => [[
                'data' => $query->pluck('count')->toArray(),
                'backgroundColor' => array_slice($colors, 0, $query->count()),
            ]],
        ];
    }

    public function getTopDiagnoses(int $limit = 10, ?string $startDate = null, ?string $endDate = null): array
    {
        $query = Diagnosis::select('diagnosis_name', DB::raw('COUNT(*) as count'))
            ->when($startDate || $endDate, function ($q) use ($startDate, $endDate) {
                $q->whereHas('medicalRecord', function ($q2) use ($startDate, $endDate) {
                    $q2->when($startDate, fn($q3) => $q3->where('visit_date', '>=', $startDate))
                       ->when($endDate, fn($q3) => $q3->where('visit_date', '<=', $endDate));
                });
            })
            ->groupBy('diagnosis_name')
            ->orderByDesc('count')
            ->limit($limit)
            ->get();

        return [
            'labels' => $query->pluck('diagnosis_name')->toArray(),
            'datasets' => [[
                'label' => 'Cases',
                'data' => $query->pluck('count')->toArray(),
                'backgroundColor' => '#198754',
            ]],
        ];
    }

    public function getPatientDemographicsByAge(): array
    {
        $brackets = [
            '0-4' => [0, 4], '5-14' => [5, 14], '15-24' => [15, 24],
            '25-34' => [25, 34], '35-44' => [35, 44], '45-54' => [45, 54],
            '55-64' => [55, 64], '65+' => [65, 150],
        ];

        $data = [];
        foreach ($brackets as $label => [$min, $max]) {
            $data[$label] = Patient::whereRaw(
                "EXTRACT(YEAR FROM AGE(date_of_birth)) BETWEEN ? AND ?", [$min, $max]
            )->count();
        }

        $colors = ['#0d6efd', '#198754', '#ffc107', '#dc3545', '#0dcaf0', '#6f42c1', '#fd7e14', '#20c997'];

        return [
            'labels' => array_keys($data),
            'datasets' => [[
                'data' => array_values($data),
                'backgroundColor' => $colors,
            ]],
        ];
    }

    public function getPatientDemographicsBySex(): array
    {
        $data = Patient::select('sex', DB::raw('COUNT(*) as count'))
            ->groupBy('sex')
            ->get();

        return [
            'labels' => $data->pluck('sex')->map(fn($s) => ucfirst($s))->toArray(),
            'datasets' => [[
                'data' => $data->pluck('count')->toArray(),
                'backgroundColor' => ['#0d6efd', '#e91e8c'],
            ]],
        ];
    }

    public function getPatientDemographicsByBarangay(): array
    {
        return Patient::select('barangay', DB::raw('COUNT(*) as count'))
            ->groupBy('barangay')
            ->orderByDesc('count')
            ->limit(15)
            ->get()
            ->toArray();
    }

    public function getImmunizationCoverage(): array
    {
        return Immunization::select('vaccine_name', DB::raw('COUNT(DISTINCT patient_id) as patient_count'))
            ->groupBy('vaccine_name')
            ->orderByDesc('patient_count')
            ->get()
            ->toArray();
    }

    public function getMaternalCareStats(): array
    {
        return [
            'total_prenatal' => MaternalRecord::where('status', 'prenatal')->count(),
            'total_postnatal' => MaternalRecord::where('status', 'postnatal')->count(),
            'total_delivered' => MaternalRecord::where('status', 'delivered')->count(),
            'normal_delivery' => MaternalRecord::where('delivery_type', 'normal')->count(),
            'cesarean_delivery' => MaternalRecord::where('delivery_type', 'cesarean')->count(),
        ];
    }

    public function getMorbidityReport(string $startDate, string $endDate): \Illuminate\Support\Collection
    {
        return Diagnosis::select('diagnosis_name', 'icd_code', DB::raw('COUNT(*) as case_count'))
            ->whereHas('medicalRecord', fn($q) => $q->whereBetween('visit_date', [$startDate, $endDate]))
            ->groupBy('diagnosis_name', 'icd_code')
            ->orderByDesc('case_count')
            ->get();
    }

    public function getAppointmentSummary(string $startDate, string $endDate): array
    {
        $byStatus = Appointment::select('status', DB::raw('COUNT(*) as count'))
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status')
            ->toArray();

        $byType = Appointment::select('type', DB::raw('COUNT(*) as count'))
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->groupBy('type')
            ->get()
            ->pluck('count', 'type')
            ->toArray();

        return ['by_status' => $byStatus, 'by_type' => $byType, 'total' => array_sum($byStatus)];
    }
}

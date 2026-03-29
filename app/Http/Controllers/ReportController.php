<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(private AnalyticsService $analytics) {}

    public function index()
    {
        return view('reports.index');
    }

    public function morbidity(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $data = $this->analytics->getMorbidityReport($startDate, $endDate);
        return view('reports.morbidity', compact('data', 'startDate', 'endDate'));
    }

    public function immunization()
    {
        $data = $this->analytics->getImmunizationCoverage();
        return view('reports.immunization', compact('data'));
    }

    public function maternal()
    {
        $data = $this->analytics->getMaternalCareStats();
        return view('reports.maternal', compact('data'));
    }

    public function demographics()
    {
        $ageData = $this->analytics->getPatientDemographicsByAge();
        $sexData = $this->analytics->getPatientDemographicsBySex();
        $barangayData = $this->analytics->getPatientDemographicsByBarangay();
        return view('reports.demographics', compact('ageData', 'sexData', 'barangayData'));
    }

    public function appointmentSummary(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $data = $this->analytics->getAppointmentSummary($startDate, $endDate);
        return view('reports.appointment-summary', compact('data', 'startDate', 'endDate'));
    }

    public function exportPdf(Request $request, string $type)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $data = match($type) {
            'morbidity' => ['data' => $this->analytics->getMorbidityReport($startDate, $endDate), 'startDate' => $startDate, 'endDate' => $endDate],
            'immunization' => ['data' => $this->analytics->getImmunizationCoverage()],
            'maternal' => ['data' => $this->analytics->getMaternalCareStats()],
            'demographics' => [
                'ageData' => $this->analytics->getPatientDemographicsByAge(),
                'sexData' => $this->analytics->getPatientDemographicsBySex(),
                'barangayData' => $this->analytics->getPatientDemographicsByBarangay(),
            ],
            default => abort(404),
        };

        $pdf = Pdf::loadView("reports.pdf.{$type}", $data);
        return $pdf->download("{$type}-report-{$startDate}-to-{$endDate}.pdf");
    }
}

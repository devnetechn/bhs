<?php

namespace App\Http\Controllers;

use App\Services\AnalyticsService;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function __construct(private AnalyticsService $analytics) {}

    public function index(Request $request)
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $monthlyVisits = $this->analytics->getMonthlyVisitTrend();
        $appointmentTypes = $this->analytics->getAppointmentTypeDistribution($startDate, $endDate);
        $topDiagnoses = $this->analytics->getTopDiagnoses(10, $startDate, $endDate);
        $ageData = $this->analytics->getPatientDemographicsByAge();
        $sexData = $this->analytics->getPatientDemographicsBySex();

        return view('analytics.index', compact(
            'monthlyVisits', 'appointmentTypes', 'topDiagnoses', 'ageData', 'sexData',
            'startDate', 'endDate'
        ));
    }
}

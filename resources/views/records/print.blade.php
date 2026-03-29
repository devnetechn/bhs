<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Medical Record - {{ $record->patient->full_name }} - {{ $record->visit_date->format('M d, Y') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-size: 14px;
            color: #333;
        }
        .print-header {
            text-align: center;
            border-bottom: 3px double #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .print-header h2 {
            margin-bottom: 2px;
            font-weight: 700;
        }
        .print-header p {
            margin-bottom: 0;
            color: #555;
        }
        .section-title {
            background-color: #f8f9fa;
            padding: 6px 12px;
            font-weight: 600;
            border-left: 4px solid #0d6efd;
            margin-bottom: 10px;
            margin-top: 20px;
        }
        .info-table td {
            padding: 3px 10px 3px 0;
            vertical-align: top;
        }
        .info-table td:first-child {
            font-weight: 600;
            white-space: nowrap;
            width: 150px;
        }
        .signature-line {
            margin-top: 60px;
            text-align: center;
        }
        .signature-line .line {
            border-top: 1px solid #333;
            width: 250px;
            margin: 0 auto;
        }
        .signature-line p {
            margin-bottom: 2px;
        }
        .no-print {
            position: fixed;
            top: 15px;
            right: 15px;
            z-index: 1000;
        }
        @media print {
            .no-print { display: none !important; }
            body { font-size: 12px; }
            .section-title {
                background-color: #eee !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .container { max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="btn btn-primary btn-sm me-1" onclick="window.print()">
            Print
        </button>
        <button class="btn btn-secondary btn-sm" onclick="window.close()">
            Close
        </button>
    </div>

    <div class="container py-4">
        {{-- Health Center Header --}}
        <div class="print-header">
            <h2>Barangay Health Center</h2>
            <p>Municipality of __________, Province of __________</p>
            <p><small>Contact: __________ | Email: __________</small></p>
        </div>

        <h5 class="text-center mb-4"><strong>MEDICAL RECORD</strong></h5>

        {{-- Patient Information --}}
        <div class="section-title">Patient Information</div>
        <div class="row">
            <div class="col-6">
                <table class="info-table">
                    <tr>
                        <td>Patient Name:</td>
                        <td>{{ $record->patient->full_name }}</td>
                    </tr>
                    <tr>
                        <td>Patient ID:</td>
                        <td>{{ $record->patient->patient_id_number }}</td>
                    </tr>
                    <tr>
                        <td>Date of Birth:</td>
                        <td>{{ $record->patient->date_of_birth->format('F d, Y') }}</td>
                    </tr>
                    <tr>
                        <td>Age:</td>
                        <td>{{ $record->patient->age }} years old</td>
                    </tr>
                </table>
            </div>
            <div class="col-6">
                <table class="info-table">
                    <tr>
                        <td>Sex:</td>
                        <td>{{ ucfirst($record->patient->sex) }}</td>
                    </tr>
                    @if($record->patient->blood_type)
                    <tr>
                        <td>Blood Type:</td>
                        <td>{{ $record->patient->blood_type }}</td>
                    </tr>
                    @endif
                    @if($record->patient->allergies)
                    <tr>
                        <td>Allergies:</td>
                        <td><strong class="text-danger">{{ $record->patient->allergies }}</strong></td>
                    </tr>
                    @endif
                    <tr>
                        <td>Address:</td>
                        <td>{{ $record->patient->address }}, {{ $record->patient->barangay }}</td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Visit Information --}}
        <div class="section-title">Visit Details</div>
        <table class="info-table">
            <tr>
                <td>Visit Date:</td>
                <td>{{ $record->visit_date->format('F d, Y') }}</td>
            </tr>
            <tr>
                <td>Record Type:</td>
                <td>{{ str_replace('_', ' ', ucfirst($record->record_type)) }}</td>
            </tr>
            <tr>
                <td>Chief Complaint:</td>
                <td>{{ $record->chief_complaint }}</td>
            </tr>
        </table>

        @if($record->history_of_present_illness)
        <div class="section-title">History of Present Illness</div>
        <p>{!! nl2br(e($record->history_of_present_illness)) !!}</p>
        @endif

        {{-- Vital Signs --}}
        @if($record->vitalSign)
        <div class="section-title">Vital Signs</div>
        <div class="row">
            <div class="col-6">
                <table class="info-table">
                    @if($record->vitalSign->temperature)
                    <tr><td>Temperature:</td><td>{{ $record->vitalSign->temperature }} &deg;C</td></tr>
                    @endif
                    @if($record->vitalSign->systolic_bp && $record->vitalSign->diastolic_bp)
                    <tr><td>Blood Pressure:</td><td>{{ $record->vitalSign->systolic_bp }}/{{ $record->vitalSign->diastolic_bp }} mmHg</td></tr>
                    @endif
                    @if($record->vitalSign->heart_rate)
                    <tr><td>Heart Rate:</td><td>{{ $record->vitalSign->heart_rate }} bpm</td></tr>
                    @endif
                    @if($record->vitalSign->respiratory_rate)
                    <tr><td>Respiratory Rate:</td><td>{{ $record->vitalSign->respiratory_rate }} /min</td></tr>
                    @endif
                </table>
            </div>
            <div class="col-6">
                <table class="info-table">
                    @if($record->vitalSign->oxygen_saturation)
                    <tr><td>O2 Saturation:</td><td>{{ $record->vitalSign->oxygen_saturation }}%</td></tr>
                    @endif
                    @if($record->vitalSign->weight_kg)
                    <tr><td>Weight:</td><td>{{ $record->vitalSign->weight_kg }} kg</td></tr>
                    @endif
                    @if($record->vitalSign->height_cm)
                    <tr><td>Height:</td><td>{{ $record->vitalSign->height_cm }} cm</td></tr>
                    @endif
                    @if($record->vitalSign->bmi)
                    <tr><td>BMI:</td><td>{{ $record->vitalSign->bmi }}</td></tr>
                    @endif
                </table>
            </div>
        </div>
        @endif

        {{-- Physical Examination --}}
        @if($record->physical_examination)
        <div class="section-title">Physical Examination</div>
        <p>{!! nl2br(e($record->physical_examination)) !!}</p>
        @endif

        {{-- Diagnoses --}}
        @if($record->diagnoses->isNotEmpty())
        <div class="section-title">Diagnoses</div>
        <table class="table table-sm table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Diagnosis</th>
                    <th>ICD Code</th>
                    <th>Type</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                @foreach($record->diagnoses as $index => $diagnosis)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $diagnosis->diagnosis_name }}</td>
                    <td>{{ $diagnosis->icd_code ?? '-' }}</td>
                    <td>{{ ucfirst($diagnosis->type) }}</td>
                    <td>{{ $diagnosis->description ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        {{-- Assessment & Plan --}}
        @if($record->assessment || $record->plan)
        <div class="section-title">Assessment & Plan</div>
        @if($record->assessment)
            <p><strong>Assessment:</strong><br>{!! nl2br(e($record->assessment)) !!}</p>
        @endif
        @if($record->plan)
            <p><strong>Plan:</strong><br>{!! nl2br(e($record->plan)) !!}</p>
        @endif
        @endif

        {{-- Prescriptions --}}
        @if($record->prescriptions->isNotEmpty())
        <div class="section-title">Prescriptions</div>
        <table class="table table-sm table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Medication</th>
                    <th>Dosage</th>
                    <th>Frequency</th>
                    <th>Route</th>
                    <th>Duration</th>
                    <th>Qty</th>
                    <th>Instructions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($record->prescriptions as $index => $prescription)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $prescription->medication_name }}</td>
                    <td>{{ $prescription->dosage ?? '-' }}</td>
                    <td>{{ $prescription->frequency ?? '-' }}</td>
                    <td>{{ $prescription->route ? ucfirst($prescription->route) : '-' }}</td>
                    <td>{{ $prescription->duration_days ? $prescription->duration_days . ' days' : '-' }}</td>
                    <td>{{ $prescription->quantity ?? '-' }}</td>
                    <td>{{ $prescription->instructions ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif

        {{-- Signature --}}
        <div class="signature-line">
            <div class="line"></div>
            <p class="mt-1"><strong>{{ $record->attendingUser?->name ?? '____________________' }}</strong></p>
            <p class="text-muted">Attending Physician</p>
            <p class="text-muted"><small>Date: {{ $record->visit_date->format('F d, Y') }}</small></p>
        </div>
    </div>
</body>
</html>

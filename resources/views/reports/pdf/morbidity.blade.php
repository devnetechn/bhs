<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Morbidity Report</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #333; margin: 0; padding: 20px; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #198754; padding-bottom: 15px; }
        .header h1 { font-size: 20px; margin: 0 0 5px 0; color: #198754; }
        .header h2 { font-size: 16px; margin: 0 0 5px 0; color: #333; }
        .header p { margin: 0; color: #666; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background-color: #198754; color: #fff; padding: 8px 10px; text-align: left; font-size: 11px; }
        td { padding: 7px 10px; border-bottom: 1px solid #ddd; font-size: 11px; }
        tr:nth-child(even) { background-color: #f8f9fa; }
        .text-end { text-align: right; }
        .total-row { font-weight: bold; background-color: #e9ecef; }
        .footer { text-align: center; margin-top: 30px; padding-top: 15px; border-top: 1px solid #ddd; color: #666; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Barangay Health Center</h1>
        <h2>Morbidity Report</h2>
        <p>Period: {{ \Carbon\Carbon::parse($startDate)->format('F d, Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('F d, Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Diagnosis</th>
                <th>ICD Code</th>
                <th class="text-end">Case Count</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $index => $row)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $row->diagnosis_name }}</td>
                    <td>{{ $row->icd_code ?? 'N/A' }}</td>
                    <td class="text-end">{{ $row->case_count }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center; padding: 20px;">No records found.</td>
                </tr>
            @endforelse
            @if($data->count())
                <tr class="total-row">
                    <td colspan="3" class="text-end">Total Cases</td>
                    <td class="text-end">{{ $data->sum('case_count') }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        Generated on {{ now()->format('F d, Y h:i A') }}
    </div>
</body>
</html>

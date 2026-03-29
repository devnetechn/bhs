<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Maternal Care Statistics Report</title>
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
        .section-title { font-size: 14px; font-weight: bold; margin: 20px 0 10px 0; color: #198754; }
        .footer { text-align: center; margin-top: 30px; padding-top: 15px; border-top: 1px solid #ddd; color: #666; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Barangay Health Center</h1>
        <h2>Maternal Care Statistics Report</h2>
        <p>As of {{ now()->format('F d, Y') }}</p>
    </div>

    <div class="section-title">Patient Status</div>
    <table>
        <thead>
            <tr>
                <th>Category</th>
                <th class="text-end">Count</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Prenatal Patients</td>
                <td class="text-end">{{ $data['total_prenatal'] }}</td>
            </tr>
            <tr>
                <td>Postnatal Patients</td>
                <td class="text-end">{{ $data['total_postnatal'] }}</td>
            </tr>
            <tr>
                <td>Delivered</td>
                <td class="text-end">{{ $data['total_delivered'] }}</td>
            </tr>
        </tbody>
    </table>

    <div class="section-title">Delivery Types</div>
    <table>
        <thead>
            <tr>
                <th>Delivery Type</th>
                <th class="text-end">Count</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Normal Delivery</td>
                <td class="text-end">{{ $data['normal_delivery'] }}</td>
            </tr>
            <tr>
                <td>Cesarean Delivery</td>
                <td class="text-end">{{ $data['cesarean_delivery'] }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        Generated on {{ now()->format('F d, Y h:i A') }}
    </div>
</body>
</html>

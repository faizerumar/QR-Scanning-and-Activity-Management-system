<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $division->division_name }} - Activity Report</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 10mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #172033;
            font-size: 9pt;
            margin: 0;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #17365d;
            padding-bottom: 5mm;
            margin-bottom: 5mm;
        }

        .header h1 {
            color: #17365d;
            font-size: 18pt;
            margin: 0 0 2mm;
        }

        .header h2 {
            color: #536174;
            font-size: 12pt;
            margin: 0;
            font-weight: normal;
        }

        .generated {
            margin-top: 2mm;
            font-size: 7pt;
            color: #64748b;
        }

        .summary {
            width: 100%;
            border-collapse: separate;
            border-spacing: 2mm 0;
            margin-bottom: 5mm;
        }

        .summary td {
            width: 25%;
            border: 1px solid #cbd5e1;
            padding: 3mm 1mm;
            text-align: center;
            background: #f8fafc;
        }

        .summary .number {
            font-size: 16pt;
            font-weight: bold;
            color: #17365d;
        }

        .summary .label {
            font-size: 7pt;
            color: #536174;
            margin-top: 1mm;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
        }

        .report-table th {
            background: #17365d;
            color: white;
            padding: 2.5mm 1.5mm;
            font-size: 8pt;
            text-align: center;
        }

        .report-table td {
            border: 1px solid #cbd5e1;
            padding: 2mm 1.5mm;
            text-align: center;
            vertical-align: middle;
        }

        .report-table tr {
            page-break-inside: avoid;
        }

        .child-cell {
            text-align: left !important;
        }

        .child-name {
            font-weight: bold;
            font-size: 8pt;
        }

        .child-number {
            color: #64748b;
            font-size: 7pt;
            margin-top: 1mm;
        }

        .qr-image {
            width: 19mm;
            height: 19mm;
        }

        .qr-label {
            font-size: 6pt;
            color: #64748b;
            margin-top: 1mm;
        }

        .status {
            display: inline-block;
            padding: 1.5mm 1mm;
            min-width: 17mm;
            border-radius: 3px;
            font-size: 7pt;
            font-weight: bold;
        }

        .done {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #86efac;
        }

        .pending {
            color: #92400e;
            background: #fef3c7;
            border: 1px solid #fcd34d;
        }

        .footer {
            margin-top: 5mm;
            border-top: 1px solid #cbd5e1;
            padding-top: 2mm;
            text-align: center;
            font-size: 7pt;
            color: #64748b;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>KFHI VOLLEYBALL TOURNAMENT</h1>
        <h2>Division-wise Child Activity Report</h2>

        <div style="font-size: 13pt; font-weight: bold; margin-top: 3mm;">
            {{ $division->division_name }}
        </div>

        <div class="generated">
            Division {{ sprintf('%02d', $division->division_number) }}
            &nbsp; | &nbsp;
            Generated: {{ $generatedAt->format('d M Y, h:i A') }}
        </div>
    </div>

    <table class="summary">
        <tr>
            <td>
                <div class="number">{{ $summary['total'] }}</div>
                <div class="label">TOTAL CHILDREN</div>
            </td>
            <td>
                <div class="number">{{ $summary['attendance'] }}/{{ $summary['total'] }}</div>
                <div class="label">ATTENDANCE</div>
            </td>
            <td>
                <div class="number">{{ $summary['refreshments'] }}/{{ $summary['total'] }}</div>
                <div class="label">REFRESHMENTS</div>
            </td>
            <td>
                <div class="number">{{ $summary['lunches'] }}/{{ $summary['total'] }}</div>
                <div class="label">LUNCH</div>
            </td>
        </tr>
    </table>

    <table class="report-table">
        <thead>
            <tr>
                <th style="width: 9%;">CHILD</th>
                <th style="width: 23%;">CHILD DETAILS</th>
                <th style="width: 18%;">QR CODE</th>
                <th style="width: 16%;">ATTENDANCE</th>
                <th style="width: 17%;">REFRESHMENTS</th>
                <th style="width: 17%;">LUNCH</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($children as $child)
                <tr>
                    <td>
                        <strong>{{ sprintf('%02d', $child['child_number']) }}</strong>
                    </td>

                    <td class="child-cell">
                        <div class="child-name">
                            {{ $child['child_name'] ?: 'Child ' . $child['child_number'] }}
                        </div>
                        <div class="child-number">
                            {{ $child['qr_code'] }}
                        </div>
                    </td>

                    <td>
                        <img
                            class="qr-image"
                            src="data:image/svg+xml;base64,{{ $child['qr_data'] }}"
                            alt="QR Code"
                        >
                    </td>

                    <td>
                        <span class="status {{ $child['attendance'] ? 'done' : 'pending' }}">
                            {{ $child['attendance'] ? 'COMPLETED' : 'PENDING' }}
                        </span>
                    </td>

                    <td>
                        <span class="status {{ $child['refreshment'] ? 'done' : 'pending' }}">
                            {{ $child['refreshment'] ? 'COMPLETED' : 'PENDING' }}
                        </span>
                    </td>

                    <td>
                        <span class="status {{ $child['lunch'] ? 'done' : 'pending' }}">
                            {{ $child['lunch'] ? 'COMPLETED' : 'PENDING' }}
                        </span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        KFHI Volleyball Tournament &nbsp; | &nbsp;
        Official Division Activity Record
    </div>

</body>
</html>

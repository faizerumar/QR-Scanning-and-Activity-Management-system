
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $division->division_name }} - QR Cards</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 5mm;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, sans-serif;
            color: #172033;
        }

        /* Two columns and four rows */
        .cards-table {
            width: 100%;
            table-layout: fixed;
            border-collapse: separate;
            border-spacing: 3mm 3mm;
        }

        .cards-table td {
            width: 50%;
            height: 69mm;
            padding: 0;
            vertical-align: middle;
        }

        /* Individual ID card */
        .qr-card {
            position: relative;
            width: 100%;
            height: 65mm;
            border: 1px solid #9baabd;
            border-radius: 4px;
            overflow: hidden;
            text-align: center;
        }

        /* Division heading */
        .division-name {
            position: absolute;
            top: 6mm;
            left: 1mm;
            right: 1mm;

            height: 6mm;
            line-height: 6mm;

            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            color: #17365d;
            white-space: nowrap;
        }

        /* QR image centred inside the available space */
        .qr-image {
    position: absolute;

    width: 65mm;
    height: 65mm;

    left: 50%;
    top: 17mm;

    margin-left: -17.9mm;

    display: block;
    padding: 0;
}

        /* Child number */
        .child-label {
            position: absolute;
            left: 1mm;
            right: 1mm;
            bottom: 7mm;

            font-size: 8pt;
            font-weight: bold;
            line-height: 4mm;
            color: #172033;
            white-space: nowrap;
        }

        /* QR identification */
        .qr-id {
            position: absolute;
            left: 1mm;
            right: 1mm;
            bottom: 2mm;

            font-size: 6.5pt;
            line-height: 3mm;
            color: #536174;
        }

    </style>
</head>

<body>

    <table class="cards-table">

        @foreach (collect($cards)->chunk(2) as $row)

            <tr>

                @foreach ($row as $card)

                    <td>

                        <div class="qr-card">

                            <div class="division-name">
                                {{ $division->division_name }}
                            </div>

                            <img
                                class="qr-image"
                                src="data:image/svg+xml;base64,{{ $card['qr_data'] }}"
                                alt="QR Code"
                            >

                            <div class="child-label">
                                DIVISION {{ sprintf('%02d', $card['division_number']) }}
                                - CHILD {{ sprintf('%02d', $card['child_number']) }}
                            </div>

                            <div class="qr-id">
                                {{ $card['qr_code'] }}
                            </div>

                        </div>

                    </td>

                @endforeach

            </tr>

        @endforeach

    </table>

</body>
</html>

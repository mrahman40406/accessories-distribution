<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <title>Issue Voucher - {{ $accessory->voucher_no }}</title>
    <style>
        body {
         
      font-family: Arial, Helvetica, sans-serif;
      margin: 0;
      padding: 0;
      background: #f4f4f4;
   
     }

        .screen-view {
            padding: 30px 10px;
            display: flex;
            justify-content: center;
        }

.voucher-container {
    width: 6.5in;
    min-height: 5in; /* keep single-voucher minimum height but allow expansion */
    background: white;
    border: 2px solid black;
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    overflow: visible; /* allow content to flow instead of being clipped */
}

.voucher-title {
    display: inline-block;
    border-bottom: 2px solid black; /* underline */
    padding-bottom: 5px;            /* text & line gap */
    margin-bottom: 5px;             /* h1 & division gap */
}

.division-label {
    display: block;
    font-weight: bold;
    font-size: 16px;     /* চাইলে পরিবর্তন করুন */
    margin-top: 5px;
}


        .voucher-content {
            margin: 5mm 5mm;
            font-size: 13.5px;
            line-height: 1.35;
        }

        .header {
            text-align: center;
            margin-bottom: 8px;
        }

        .header h1 {
            font-size: 19px;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
        }

        .header .division {
            font-size: 15px;
            font-weight: bold;
            margin-top: 2px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin: 4px 0;
            font-weight: bold;
        }

        .info-row div {
            flex: 1;
        }

        .info-row .label {
            font-weight: bold;
            display: inline-block;
            width: 110px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 14px 0 20px 0;
            font-size: 13px;
        }

        table th, table td {
            border: 1.5px solid black;
            padding: 5px 6px;
            text-align: left;
        }

        table th {
            font-weight: bold;
            background: #f0f8ff;
            text-align: center;
        }

        table td:nth-child(2),
        table td:nth-child(3) {
            text-align: center;
            width: 60px;
        }

        .sign-section {
            display: flex;
            justify-content: space-between;
            margin-top: 28px;
            gap: 20px;
        }

        .sign-box {
            flex: 1;
            /* remove fixed min-height so both provider/receiver boxes size to content */
            /* min-height: 70px; */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sign-title {
            font-weight: bold;
            margin-bottom: 4px;
            /* remove default underline, we'll put line above */
            text-decoration: none;
            font-size: 13.5px;
            position: relative;
            padding-top: 3px;
        }

        .sign-title::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            border-top: 1px solid #000;
        }

        .sign-line {
            margin: 6px 0;
            display: flex;
            align-items: center;
            gap: 0px;
            white-space: nowrap; /* keep label and dotted on same line */
        }

        .sign-label {
            display: inline-block;
            width: 60px; /* slightly wider for longer text */
            font-weight: bold;
        }

        .sign-dotted {
            border-bottom: 1.5px dotted black;
            display: inline-block;
            width: 140px;  /* expanded slightly to avoid wrapping */
            margin-left: 4px;
        }

        .officer-section {
            margin-top: 16px;
    
            padding-top: 10px;
            display: flex;
            justify-content: space-between; /* name left, title right */
            align-items: center;
        }

        .officer-line {
            font-weight: bold;
            margin: 3px 0;
            position: relative;
            padding-top: 6px;
        }

        /* underline above each officer line */
        .officer-line::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            border-top: 1px solid #000;
        }

        .officer-name {
            font-size: 14px;
        }

        .officer-title {
            font-style: italic;
        }

        .footer {
            margin-top: 14px;
            text-align: center;
            font-size: 11px;
            color: #333;
            font-style: italic;
        }

        .print-date {
            font-size: 10px;
            margin-top: 4px;
        }

        .no-print {
            text-align: center;
            margin: 20px;
        }

        .print-button, .close-button {
            padding: 10px 24px;
            margin: 0 8px;
            font-size: 15px;
            cursor: pointer;
            border: none;
            border-radius: 5px;
            color: white;
        }

        .print-button {
            background: #0066cc;
        }

        .close-button {
            background: #777;
        }

     @media print {

    body { 
        background: white; 
        margin: 0;
        padding: 0;
    }

    .screen-view { 
        display: block; 
        padding: 0;
    }

    .no-print { 
        display: none; 
    }

    /* Voucher Size */
    .voucher-container {
        width: 6.5in;
        height: auto; /* allow voucher to grow for more rows when printing */
        box-shadow: none;
        border: 2px solid black;
        margin: 0.5in auto 0 auto;   /* smaller top gap when printing */
        display: block;
        overflow: visible;
        page-break-inside: avoid; /* prefer not to split a single voucher across pages, but allow if needed */
    }

    .voucher-content {
        margin: 10mm 12mm;
    }

    table th {
        background: #f0f8ff !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    @page {
        size: A4 portrait;
        margin: 0;
    }

}

        
    </style>
</head>
<body>

    <div class="no-print">
        <button class="print-button" onclick="window.print()">Print Voucher</button>
        <button class="close-button" onclick="window.close()">Close</button>
    </div>

    <div class="screen-view">
        <div class="voucher-container">
            <div class="voucher-content">

                <div class="header" style="text-align: center;">
    <h1 class="voucher-title">Issue Voucher</h1>
    <span class="division-label">R&amp;ICT Division</span>
</div>

                <div class="info-row">
                    <div><span class="label">Voucher No:</span> {{ $accessory->voucher_no }}</div>
                    <div><span class="label">Issue Date:</span> {{ strtoupper($accessory->issue_date->format('d-M-Y')) }}</div>
                </div>

                <div class="info-row">
                    <div><span class="label">Employee Name:</span> {{ explode('(', $accessory->name)[0] ?? $accessory->name }}</div>
                    <div><span class="label">Division:</span> {{ $accessory->division->name ?? 'Fin Div' }}</div>
             
                </div>

                <div class="info-row">
                    <div>
                        <span class="label">Tracking ID:</span> 
                        {{ $accessory->tracking_id ?? 'N/A' }}
                    </div>
                   <div>
    <span class="label">Organization:</span> SKS
</div>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>Accessories</th>
                            <th>Qty Issue</th>
                            <th>Damage Qty</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($items) && count($items))
                            @foreach($items as $item)
                                <tr>
                                    <td>{{ $item->accessory->name ?? 'Internet switch' }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>{{ $item->damage_quantity }}</td>
                                    <td>{{ $item->remarks ?? '' }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td>{{ $accessory->accessory->name ?? 'Internet switch' }}</td>
                                <td>{{ $accessory->quantity }}</td>
                                <td>{{ $accessory->damage_quantity }}</td>
                                <td>{{ $accessory->remarks ?? '' }}</td>
                            </tr>
                        @endif
                    </tbody>
                </table>

                <div class="sign-section">
                    <div class="sign-box">
                        <div class="sign-title">Provider signature</div>
                        <div class="sign-line">
                            <span class="sign-label">Name:</span>
                            <span class="sign-dotted">Mahfuzur Rahman</span>
                        </div>
                        <div class="sign-line">
                            <span class="sign-label">Division:</span>
                            <span class="sign-dotted">R&ICT</span>
                        </div>
                        <div class="sign-line">
                            <span class="sign-label">Date:</span>
                            <span class="sign-dotted"></span>
                        </div>
                    </div>

                    <div class="sign-box">
                        <div class="sign-title">Receiver signature</div>
                        <div class="sign-line">
                            <span class="sign-label">Name:</span>
                            <span class="sign-dotted">{{ explode('(', $accessory->name)[0] ?? $accessory->name }}</span>
                        </div>
                        <div class="sign-line">
                            <span class="sign-label">Division:</span>
                            <span class="sign-dotted">{{ $accessory->division->name ?? 'Fin Div' }}</span>
                        </div>
                        <div class="sign-line">
                            <span class="sign-label">Date:</span>
                            <span class="sign-dotted"></span>
                        </div>
                    </div>
                </div>

                <div class="officer-section">
                    <div class="officer-line officer-name">Md. Shahadat Hossain (Manager ICT)</div>
                    <div class="officer-line officer-title">Countersigning officer</div>
                </div>

                <div class="footer">
                    *** It's a software generated issue voucher ***
                    <div class="print-date">Printed on: {{ now()->format('d-M-Y H:i') }}</div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
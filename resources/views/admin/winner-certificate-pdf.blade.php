<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            background: #eef6ff;
            color: #10213d;
        }
        .page {
            width: 1400px;
            margin: 20px auto;
            padding: 22px;
            border-radius: 30px;
            background: linear-gradient(135deg, #0f2f66 0%, #1f4d90 50%, #0b2858 100%);
        }
        .certificate {
            position: relative;
            overflow: hidden;
            min-height: 950px;
            padding: 55px 70px 60px;
            border: 10px solid #d7ae4b;
            border-radius: 24px;
            background: #fff;
        }
        .certificate:before {
            content: "";
            position: absolute;
            inset: 14px;
            border: 1px solid rgba(215, 174, 75, 0.7);
            border-radius: 18px;
        }
        .title {
            text-align: center;
            font-size: 92px;
            font-weight: 700;
            letter-spacing: 4px;
            color: #15376f;
            margin-top: 20px;
        }
        .subtitle {
            text-align: center;
            font-size: 40px;
            font-weight: 700;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: #c79b3f;
            margin-top: 4px;
        }
        .label {
            text-align: center;
            margin-top: 55px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 20px;
            font-weight: 700;
            letter-spacing: 8px;
            text-transform: uppercase;
            color: #b48e42;
        }
        .name {
            text-align: center;
            font-size: 86px;
            font-style: italic;
            color: #09193f;
            margin-top: 26px;
        }
        .line {
            width: 72%;
            margin: 14px auto 0;
            border-bottom: 2px solid #c4beb3;
        }
        .description {
            text-align: center;
            font-size: 28px;
            font-style: italic;
            color: #4a5568;
            margin-top: 34px;
        }
        .event-name {
            text-align: center;
            font-size: 58px;
            font-weight: 700;
            color: #c79b3f;
            margin-top: 18px;
        }
        .event-meta {
            text-align: center;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 24px;
            color: #24436f;
            margin-top: 22px;
        }
        .metrics {
            width: 70%;
            margin: 60px auto 0;
            border-collapse: separate;
            border-spacing: 24px 0;
        }
        .metric-box {
            border: 1px solid #dec281;
            border-radius: 22px;
            background: #fffaf0;
            padding: 18px 22px 20px;
        }
        .metric-label {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 4px;
            text-transform: uppercase;
            color: #a57b2d;
        }
        .metric-value {
            margin-top: 18px;
            padding-bottom: 8px;
            border-bottom: 2px solid #bda16d;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 30px;
            font-weight: 700;
            color: #102a55;
        }
        .signatures {
            display: table;
            width: 100%;
            margin-top: 95px;
        }
        .signature-block {
            display: table-cell;
            width: 50%;
            text-align: center;
            vertical-align: bottom;
        }
        .signature-line {
            width: 290px;
            margin: 0 auto;
            border-bottom: 2px solid #8f99a6;
        }
        .signature-word {
            font-size: 38px;
            font-style: italic;
            color: #15376f;
            margin-top: 12px;
        }
        .signature-role {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 20px;
            color: #4b5563;
            margin-top: 6px;
        }
    </style>
</head>
<body>
    @php
        $event = $winner->event;
        $participant = $winner->participant;
        $adminName = $event->admin->organization_name ?? 'Organization';
    @endphp

    <div class="page">
        <div class="certificate">
            <div class="title">CERTIFICATE</div>
            <div class="subtitle">OF ACHIEVEMENT</div>

            <div class="label">This Is Presented To</div>
            <div class="name">{{ $participant->name }}</div>
            <div class="line"></div>

            <div class="description">For outstanding performance in</div>
            <div class="event-name">{{ $event->name }}</div>
            <div class="line" style="width: 62%;"></div>

            <div class="event-meta">
                {{ \Illuminate\Support\Carbon::parse($event->date)->format('d F Y') }}
                @if($event->location)
                    | {{ $event->location }}
                @endif
            </div>

            <table class="metrics">
                <tr>
                    <td>
                        <div class="metric-box">
                            <div class="metric-label">Grade</div>
                            <div class="metric-value">{{ $winner->result }}</div>
                        </div>
                    </td>
                    <td>
                        <div class="metric-box">
                            <div class="metric-label">Rank</div>
                            <div class="metric-value">{{ $winner->rank }}</div>
                        </div>
                    </td>
                </tr>
            </table>

            <div class="signatures">
                <div class="signature-block">
                    <div class="signature-line"></div>
                    <div class="signature-word">Signature</div>
                    <div class="signature-role">Event Director</div>
                </div>
                <div class="signature-block">
                    <div class="signature-line"></div>
                    <div class="signature-word">Signature</div>
                    <div class="signature-role">{{ $adminName }}</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

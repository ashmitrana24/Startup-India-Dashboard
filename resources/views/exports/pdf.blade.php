<!DOCTYPE html>
<html>
<head>
    <title>Startup India Progress Report</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; color: #333; line-height: 1.6; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #6366f1; padding-bottom: 20px; }
        .logo { color: #6366f1; font-size: 28px; font-weight: bold; }
        .title { font-size: 20px; color: #4b5563; margin-top: 10px; }
        .stats-grid { display: table; width: 100%; margin-bottom: 30px; }
        .stat-card { display: table-cell; width: 33.33%; padding: 15px; background: #f9fafb; border: 1px solid #e5e7eb; text-align: center; }
        .stat-value { font-size: 24px; font-weight: bold; color: #6366f1; }
        .stat-label { font-size: 12px; color: #6b7280; text-transform: uppercase; margin-top: 5px; }
        h2 { border-left: 4px solid #6366f1; padding-left: 10px; font-size: 18px; margin-top: 30px; color: #111827; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 12px; }
        th { background: #f3f4f6; text-align: left; padding: 10px; border-bottom: 1px solid #e5e7eb; }
        td { padding: 10px; border-bottom: 1px solid #f3f4f6; }
        .footer { margin-top: 50px; font-size: 10px; text-align: center; color: #9ca3af; border-top: 1px solid #eee; padding-top: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">Startup India Dashboard</div>
        <div class="title">Progress Analytics Report</div>
        <div style="font-size: 12px; color: #6b7280; margin-top: 5px;">Generated on {{ now()->format('d M Y, h:i A') }}</div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-value">{{ number_format($totalStartups) }}</div>
            <div class="stat-label">Total Startups</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">{{ number_format($activeStartups) }}</div>
            <div class="stat-label">Active Startups</div>
        </div>
        <div class="stat-card">
            <div class="stat-value">₹{{ number_format($totalFunding / 10000000, 1) }}Cr</div>
            <div class="stat-label">Total Funding</div>
        </div>
    </div>

    <h2>Top 20 Funded Startups</h2>
    <table>
        <thead>
            <tr>
                <th>Startup Name</th>
                <th>Sector</th>
                <th>State</th>
                <th>Funding (₹)</th>
                <th>Year</th>
            </tr>
        </thead>
        <tbody>
            @foreach($topStartups as $startup)
            <tr>
                <td><strong>{{ $startup->name }}</strong></td>
                <td>{{ $startup->sector->name }}</td>
                <td>{{ $startup->state->name }}</td>
                <td>₹{{ number_format($startup->funding_amount / 10000000, 2) }}Cr</td>
                <td>{{ $startup->founded_year }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="page-break-after: always;"></div>

    <h2>Top 10 Sectors by Startup Count</h2>
    <table>
        <thead>
            <tr>
                <th>Sector</th>
                <th>Startup Count</th>
            </tr>
        </thead>
        <tbody>
            @foreach($topSectors as $sector)
            <tr>
                <td>{{ $sector->name }}</td>
                <td>{{ $sector->startups_count }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Top 10 States by Startup Count</h2>
    <table>
        <thead>
            <tr>
                <th>State</th>
                <th>Startup Count</th>
            </tr>
        </thead>
        <tbody>
            @foreach($topStates as $state)
            <tr>
                <td>{{ $state->name }}</td>
                <td>{{ $state->startups_count }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        © {{ date('Y') }} Startup India Progress Dashboard. This is a computer-generated report.
    </div>
</body>
</html>

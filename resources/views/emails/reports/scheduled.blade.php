<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $report->name }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: #1f2937;
            background-color: #f9fafb;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            padding: 24px;
        }
        .header h1 {
            margin: 0 0 8px 0;
            font-size: 24px;
            font-weight: 600;
        }
        .header p {
            margin: 0;
            opacity: 0.9;
            font-size: 14px;
        }
        .content {
            padding: 24px;
        }
        .section {
            margin-bottom: 24px;
        }
        .section-title {
            font-size: 16px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 16px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e5e7eb;
        }
        .stats-grid {
            display: flex;
            gap: 12px;
            margin-bottom: 16px;
        }
        .stat-card {
            flex: 1;
            background-color: #f9fafb;
            border-radius: 6px;
            padding: 12px;
            text-align: center;
        }
        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: #4f46e5;
        }
        .stat-value.success { color: #10b981; }
        .stat-value.warning { color: #f59e0b; }
        .stat-value.danger { color: #ef4444; }
        .stat-label {
            font-size: 12px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 8px 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        th {
            background-color: #f9fafb;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6b7280;
        }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 500;
        }
        .badge-success { background-color: #d1fae5; color: #065f46; }
        .badge-warning { background-color: #fef3c7; color: #92400e; }
        .badge-danger { background-color: #fee2e2; color: #991b1b; }
        .footer {
            background-color: #f9fafb;
            padding: 16px 24px;
            font-size: 12px;
            color: #6b7280;
            text-align: center;
        }
        .footer a {
            color: #4f46e5;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ $report->name }}</h1>
            <p>{{ $period['label'] }} &bull; Generated {{ $generated_at->format('M d, Y \a\t g:i A') }}</p>
        </div>

        <div class="content">
            @if(isset($uptime))
            <div class="section">
                <div class="section-title">Uptime Summary</div>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-value {{ $uptime['average'] >= 99.9 ? 'success' : ($uptime['average'] >= 99 ? 'warning' : 'danger') }}">
                            {{ number_format($uptime['average'], 2) }}%
                        </div>
                        <div class="stat-label">Average Uptime</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">{{ count($uptime['monitors']) }}</div>
                        <div class="stat-label">Monitors</div>
                    </div>
                </div>

                @if(count($uptime['monitors']) > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Monitor</th>
                            <th>Uptime</th>
                            <th>Checks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(array_slice($uptime['monitors'], 0, 10) as $item)
                        <tr>
                            <td>{{ $item['monitor']->name }}</td>
                            <td>
                                <span class="badge {{ $item['uptime'] >= 99.9 ? 'badge-success' : ($item['uptime'] >= 99 ? 'badge-warning' : 'badge-danger') }}">
                                    {{ number_format($item['uptime'], 2) }}%
                                </span>
                            </td>
                            <td>{{ $item['successful_checks'] }}/{{ $item['total_checks'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
            @endif

            @if(isset($incidents))
            <div class="section">
                <div class="section-title">Incidents</div>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-value {{ $incidents['total'] == 0 ? 'success' : 'danger' }}">
                            {{ $incidents['total'] }}
                        </div>
                        <div class="stat-label">Total Incidents</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value success">{{ $incidents['resolved'] }}</div>
                        <div class="stat-label">Resolved</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value">{{ $incidents['total_downtime_formatted'] }}</div>
                        <div class="stat-label">Total Downtime</div>
                    </div>
                </div>

                @if($incidents['incidents']->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Monitor</th>
                            <th>Started</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($incidents['incidents']->take(10) as $incident)
                        <tr>
                            <td>{{ $incident->monitor->name }}</td>
                            <td>{{ $incident->started_at->format('M d, H:i') }}</td>
                            <td>
                                <span class="badge {{ $incident->status === 'resolved' ? 'badge-success' : 'badge-danger' }}">
                                    {{ ucfirst($incident->status) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
            @endif

            @if(isset($response_time))
            <div class="section">
                <div class="section-title">Response Time</div>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-value">{{ $response_time['overall_avg'] }}ms</div>
                        <div class="stat-label">Average Response</div>
                    </div>
                </div>

                @if(count($response_time['monitors']) > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Monitor</th>
                            <th>Avg</th>
                            <th>Min</th>
                            <th>Max</th>
                            <th>P95</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach(array_slice($response_time['monitors'], 0, 10) as $item)
                        <tr>
                            <td>{{ $item['monitor']->name }}</td>
                            <td>{{ $item['avg'] }}ms</td>
                            <td>{{ $item['min'] }}ms</td>
                            <td>{{ $item['max'] }}ms</td>
                            <td>{{ $item['p95'] }}ms</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
            @endif
        </div>

        <div class="footer">
            <p>
                This report was automatically generated by {{ config('app.name') }}.<br>
                <a href="{{ url('/') }}">View Dashboard</a> &bull;
                <a href="{{ route('settings.profile') }}">Manage Reports</a>
            </p>
        </div>
    </div>
</body>
</html>

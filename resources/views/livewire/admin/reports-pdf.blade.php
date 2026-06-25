<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Riwayat Pemesanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .subtitle {
            font-size: 12px;
            margin-bottom: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 9px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Laporan Riwayat Pemesanan</div>
        <div class="subtitle">SISPANDALWAS</div>
        @if($clusterName)
            <div class="subtitle">Cluster: {{ $clusterName }}</div>
        @endif
        @if($startDate || $endDate)
            <div class="subtitle">Periode: {{ $startDate ? date('d-m-Y', strtotime($startDate)) : 'Awal' }} s/d {{ $endDate ? date('d-m-Y', strtotime($endDate)) : 'Akhir' }}</div>
        @endif
        <div class="subtitle">Total Data: {{ $totalCount }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;" class="text-center">NO</th>
                <th style="width: 12%;">CLUSTER</th>
                <th style="width: 18%;">NAMA</th>
                <th style="width: 20%;">NAMA OPERATOR</th>
                <th style="width: 12%;">TGL MASUK</th>
                <th style="width: 12%;">TGL KELUAR</th>
                <th style="width: 21%;">DIVE SPOT / JAM</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $index => $booking)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $booking->bookingCluster?->cluster?->name ?? '-' }}</td>
                    <td>{{ $booking->user->displayName() }}</td>
                    <td>
                        <div>{{ $booking->user->getOperatorName() }}</div>
                        <div style="font-size: 9px; color: #666; margin-top: 2px;">{{ $booking->user->phone ?? '-' }}</div>
                    </td>
                    <td>{{ $booking->entry_date->format('d-m-Y') }}</td>
                    <td>{{ $booking->exit_at ? $booking->exit_at->format('d-m-Y') : '-' }}</td>
                    <td>
                        @foreach($booking->diveSessions as $session)
                            <div style="margin-bottom: 4px;">
                                <strong>{{ $session->diveSpotSession->diveSpot->name }}</strong><br>
                                <span style="font-size: 9px; color: #666;">{{ substr($session->diveSpotSession->start_time, 0, 5) }}-{{ substr($session->diveSpotSession->end_time, 0, 5) }}</span>
                            </div>
                        @endforeach
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data ditemukan</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>

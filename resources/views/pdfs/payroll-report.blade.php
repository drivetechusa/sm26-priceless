@php
    /**
     * @var \Illuminate\Support\Collection $weeks Each item: ['instructor' => Employee, 'label' => string, 'lessons' => Collection, 'totals' => array]
     */
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        * { font-family: sans-serif; }
        body { font-size: 10pt; color: #000; }
        h1 { font-size: 14pt; margin: 0 0 2pt 0; }
        .meta { font-size: 10pt; margin: 0 0 8pt 0; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 4pt; }
        th, td { border: 0.5pt solid #888; padding: 3pt 4pt; vertical-align: top; }
        th { background: #e6e6e6; text-align: left; font-size: 9pt; }
        td { font-size: 9pt; }
        td.num, th.num { text-align: right; }
        .empty { padding: 6pt; font-style: italic; color: #666; }
        .totals { margin-top: 6pt; font-size: 10pt; }
        .totals span { display: inline-block; padding-right: 24pt; }
        .page-break { page-break-after: always; }
    </style>
</head>
<body>
@foreach ($weeks as $i => $week)
    <h1>{{ $week['instructor']->name }}</h1>
    <p class="meta">Week of {{ $week['label'] }}</p>

    @if ($week['lessons']->isEmpty())
        <div class="empty">No lessons for this week.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Student</th>
                    <th>Type</th>
                    <th>Start</th>
                    <th>End</th>
                    <th class="num">Hours</th>
                    <th class="num">Begin Mi.</th>
                    <th class="num">End Mi.</th>
                    <th class="num">Mileage</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($week['lessons'] as $lesson)
                    <tr>
                        <td>{{ $lesson->start_time->format('m/d/y') }}</td>
                        <td>{{ optional($lesson->student)->display_name }} ({{ optional($lesson->student)->id }})</td>
                        <td>{{ $lesson->type }}</td>
                        <td>{{ $lesson->start_time->format('H:i') }}</td>
                        <td>{{ optional($lesson->end_time)->format('H:i') }}</td>
                        <td class="num">{{ $lesson->total_time }}</td>
                        <td class="num">{{ $lesson->begin_mileage }}</td>
                        <td class="num">{{ $lesson->end_mileage }}</td>
                        <td class="num">{{ $lesson->mileage }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="totals">
        <span><strong>SNS:</strong> {{ $week['totals']['sns'] }}</span>
        <span><strong>SNS-RT:</strong> {{ $week['totals']['sns_rt'] }}</span>
        <span><strong>In-Car:</strong> {{ $week['totals']['ic'] }}</span>
        <span><strong>Road Test:</strong> {{ $week['totals']['rt'] }}</span>
        <span><strong>Knowledge Test:</strong> {{ $week['totals']['kt'] }}</span>
        <span><strong>Classroom:</strong> {{ $week['totals']['cr'] }}</span>
        <span><strong>Roper Evaluations:</strong> {{ $week['totals']['roper'] }}</span>
    </div>

    @if (! $loop->last)
        <div class="page-break"></div>
    @endif
@endforeach
</body>
</html>

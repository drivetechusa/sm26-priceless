@php
    /**
     * @var \Illuminate\Support\Collection $groups Each item: ['employee' => string, 'range' => string, 'payments' => Collection, 'totals' => array]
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
        .totals span { display: inline-block; margin-right: 14pt; }
        .page-break { page-break-after: always; }
    </style>
</head>
<body>
@foreach ($groups as $group)
    <h1>{{ $group['employee'] }}</h1>
    <p class="meta">{{ $group['range'] }}</p>

    @if ($group['payments']->isEmpty())
        <div class="empty">No enrollment payments for this period.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Student</th>
                    <th>Type</th>
                    <th>Referral</th>
                    <th class="num">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($group['payments'] as $pay)
                    <tr>
                        <td>{{ $pay->date->format('m/d/y') }}</td>
                        <td>
                            {{ $pay->student->lastname }}, {{ \Illuminate\Support\Str::substr($pay->student->firstname, 0, 1) }}
                            — {{ $pay->student->id }}
                        </td>
                        <td>{{ optional($pay->student->type)->label() }}</td>
                        <td>{{ $pay->student->referral }}</td>
                        <td class="num">{{ money($pay->amount) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="totals">
        <span><strong>A:</strong> {{ $group['totals']['ca'] }}</span>
        <span><strong>B:</strong> {{ $group['totals']['cb'] }}</span>
        <span><strong>C:</strong> {{ $group['totals']['cc'] }}</span>
        <span><strong>DIP:</strong> {{ $group['totals']['dip'] }}</span>
    </div>

    @if (! $loop->last)
        <div class="page-break"></div>
    @endif
@endforeach
</body>
</html>

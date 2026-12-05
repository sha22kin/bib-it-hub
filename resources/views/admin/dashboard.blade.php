@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <div class="stats">
        @foreach ($stats as $s)
            <div class="stat">
                <div class="stat-icon tone-{{ $s['tone'] }}"><i class="fal {{ $s['icon'] }}"></i></div>
                <div>
                    <div class="stat-value">{{ number_format($s['value']) }}</div>
                    <div class="stat-label">{{ $s['label'] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    @php
        // SVG line chart geometry
        $W = 960; $H = 260; $L = 52; $R = 24; $T = 30; $B = 38;
        $max = max(1, ...array_merge(...array_column($chart['series'], 'values')));
        $step = max(1, (int) ceil($max / 4));
        $top = $step * 4;
        $n = count($chart['labels']);
        $x = fn ($i) => $L + $i * ($W - $L - $R) / max(1, $n - 1);
        $y = fn ($v) => $T + ($H - $T - $B) * (1 - $v / $top);
        $smooth = function (array $vals) use ($x, $y) {
            $p = array_map(fn ($v, $i) => [$x($i), $y($v)], $vals, array_keys($vals));
            $d = sprintf('M%.1f,%.1f', ...$p[0]);
            for ($i = 0; $i < count($p) - 1; $i++) {
                $p0 = $p[max(0, $i - 1)]; $p1 = $p[$i]; $p2 = $p[$i + 1]; $p3 = $p[min(count($p) - 1, $i + 2)];
                // keep control points between the two values so the curve never overshoots (e.g. below 0)
                $lo = min($p1[1], $p2[1]); $hi = max($p1[1], $p2[1]);
                $c1 = min($hi, max($lo, $p1[1] + ($p2[1] - $p0[1]) / 6));
                $c2 = min($hi, max($lo, $p2[1] - ($p3[1] - $p1[1]) / 6));
                $d .= sprintf(' C%.1f,%.1f %.1f,%.1f %.1f,%.1f',
                    $p1[0] + ($p2[0] - $p0[0]) / 6, $c1,
                    $p2[0] - ($p3[0] - $p1[0]) / 6, $c2,
                    $p2[0], $p2[1]);
            }
            return $d;
        };
        $first = $smooth($chart['series'][0]['values']);
    @endphp

    <div class="panel">
        <div class="panel-head"><i class="fal fa-chart-line"></i> Last 7 days</div>
        <div class="panel-body">
            <div class="legend">
                @foreach ($chart['series'] as $s)
                    <span style="color: {{ $s['color'] }}"><b></b><em style="color: var(--muted); font-style: normal">{{ $s['name'] }}</em></span>
                @endforeach
            </div>
            <svg class="chart" viewBox="0 0 {{ $W }} {{ $H }}" role="img" aria-label="Last 7 days chart">
                @for ($i = 0; $i <= 4; $i++)
                    @php $gy = $y($step * $i); @endphp
                    <line class="grid" x1="{{ $L }}" x2="{{ $W - $R }}" y1="{{ $gy }}" y2="{{ $gy }}" />
                    <text x="{{ $L - 12 }}" y="{{ $gy + 4 }}" text-anchor="end">{{ $step * $i }}</text>
                @endfor
                @foreach ($chart['labels'] as $i => $label)
                    <text x="{{ $x($i) }}" y="{{ $H - 10 }}" text-anchor="middle">{{ $label }}</text>
                @endforeach
                <path d="{{ $first }} L{{ $x($n - 1) }},{{ $y(0) }} L{{ $x(0) }},{{ $y(0) }} Z" fill="{{ $chart['series'][0]['color'] }}" fill-opacity=".1" />
                @foreach ($chart['series'] as $s)
                    <path d="{{ $smooth($s['values']) }}" fill="none" stroke="{{ $s['color'] }}" stroke-width="2.5" stroke-linecap="round" />
                @endforeach
            </svg>
        </div>
    </div>
@endsection

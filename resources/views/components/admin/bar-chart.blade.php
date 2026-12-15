@props(['series'])
@php
    $max = max(1, collect($series)->max('revenue'));
    $count = count($series);
    // Label tanggal ditampilkan jarang agar tidak bertumpuk pada rentang panjang.
    $labelEvery = $count > 14 ? (int) ceil($count / 10) : 1;
@endphp

@if (collect($series)->sum('revenue') === 0)
    <div class="report-empty">
        <b>Belum ada penjualan pada periode ini</b>
        Grafik akan terisi begitu ada pesanan yang tidak dibatalkan.
    </div>
@else
    <div class="bar-chart" role="img"
         aria-label="Grafik pendapatan harian, tertinggi {{ \App\Support\Money::format($max) }} per hari">
        @foreach ($series as $i => $day)
            <div class="bar-col" title="{{ $day['label'] }} — {{ \App\Support\Money::format($day['revenue']) }} ({{ $day['orders'] }} pesanan)">
                <div class="bar-track">
                    <div class="bar-fill" style="height: {{ max(2, round($day['revenue'] / $max * 100)) }}%"></div>
                </div>
                <span class="bar-label">{{ $i % $labelEvery === 0 ? $day['label'] : '' }}</span>
            </div>
        @endforeach
    </div>
@endif

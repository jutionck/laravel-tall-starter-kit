@props([
    'amount' => 0,
    'withSymbol' => true,
    'decimals' => 0,
    'fallback' => '-',
])

@php
    $display = is_numeric($amount)
        ? \App\Support\CurrencyFormatter::idr($amount, (bool) $withSymbol, (int) $decimals)
        : $fallback;
@endphp

<span {{ $attributes }}>{{ $display }}</span>

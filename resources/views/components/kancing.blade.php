@props(['color' => null])

{{-- A four-hole garment button in the product's colour. Names it does not know stay grey. --}}
@php
    $palette = [
        'merah muda' => '#f2a0b9', 'pink' => '#f2a0b9', 'merah marun' => '#6d1a2b', 'maroon' => '#6d1a2b', 'marun' => '#6d1a2b',
        'merah' => '#c8312e', 'biru muda' => '#8fc1e6', 'biru dongker' => '#1b2748', 'navy' => '#1b2748', 'biru' => '#2f5fb5',
        'hijau muda' => '#9ccb7c', 'hijau tosca' => '#36a596', 'tosca' => '#36a596', 'hijau' => '#2f7d4b', 'army' => '#5a5f36',
        'kuning' => '#f3cd35', 'emas' => '#c99a35', 'gold' => '#c99a35', 'oranye' => '#e9812b', 'orange' => '#e9812b',
        'ungu' => '#74479b', 'lilac' => '#b9a0d6', 'coklat muda' => '#b98a5e', 'coklat' => '#73482b', 'cokelat' => '#73482b',
        'krem' => '#ead9b8', 'cream' => '#ead9b8', 'beige' => '#ead9b8', 'silver' => '#b9bec6', 'perak' => '#b9bec6',
        'abu' => '#8b9099', 'hitam' => '#23252b', 'putih' => '#fbfbf8',
    ];
    $hex = collect($palette)->first(fn ($value, $name) => str_contains(mb_strtolower((string) $color), $name)) ?? '#c9cdd6';
@endphp
<svg {{ $attributes->merge(['class' => 'kancing']) }} viewBox="0 0 40 40" aria-hidden="true">
    <circle cx="20" cy="20" r="18.5" fill="{{ $hex }}" stroke="#191d2b" stroke-opacity=".35"/>
    <circle cx="20" cy="20" r="13" fill="#000" fill-opacity=".08" stroke="#fff" stroke-opacity=".35" stroke-width="1.5"/>
    <g fill="#191d2b" fill-opacity=".75" stroke="#fff" stroke-opacity=".4"><circle cx="15.5" cy="15.5" r="2.6"/><circle cx="24.5" cy="15.5" r="2.6"/><circle cx="15.5" cy="24.5" r="2.6"/><circle cx="24.5" cy="24.5" r="2.6"/></g>
</svg>

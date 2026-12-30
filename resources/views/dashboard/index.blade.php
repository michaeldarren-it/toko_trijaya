@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
@php
    $rp = fn ($value) => 'Rp ' . number_format($value, 0, ',', '.');
    $paid = max(1, array_sum([$payment_methods['cash'], $payment_methods['card'], $payment_methods['qris']]));
@endphp

<section class="today mb-4">
    <div class="today-total">
        <p>Pendapatan hari ini, {{ now()->format('d/m/Y') }}</p>
        <strong class="num">{{ $rp($today_income) }}</strong>
        <p>{{ $today_transactions }} transaksi</p>
        <a href="{{ route('transactions.create') }}" class="btn btn-warning mt-3"><i class="bi bi-plus-lg me-1"></i> Transaksi baru</a>
    </div>
    <div class="today-split">
        <h2>Metode pembayaran</h2>
        <div class="tape" role="img" aria-label="Pembagian pembayaran: Cash {{ round($payment_methods['cash'] / $paid * 100) }}%, Card {{ round($payment_methods['card'] / $paid * 100) }}%, QRIS {{ round($payment_methods['qris'] / $paid * 100) }}%">
            @foreach(['cash', 'card', 'qris'] as $method)
                <span class="pay-{{ $method }}" style="width: {{ $payment_methods[$method] / $paid * 100 }}%"></span>
            @endforeach
        </div>
        <svg class="tape-ticks" viewBox="0 0 100 10" preserveAspectRatio="none" aria-hidden="true"><path d="@for($i = 0; $i <= 100; $i += 2)M{{ $i }} 0V{{ $i % 10 ? 4 : 10 }}@endfor"/></svg>
        <dl class="tape-key">
            @foreach(['cash' => 'Cash', 'card' => 'Card', 'qris' => 'QRIS'] as $method => $label)
                <div>
                    <dt class="pay-{{ $method }}">{{ $label }}</dt>
                    <dd>{{ $rp($payment_methods[$method]) }}</dd>
                </div>
            @endforeach
        </dl>
        <p class="mb-0 mt-3 text-muted">Total non-cash (Card + QRIS): <span class="num">{{ $rp($non_cash_income) }}</span></p>
    </div>
</section>

@if(in_array(auth()->user()->role, ['owner', 'admin']))
    @foreach([
        ['products' => $low_stock_products ?? [], 'title' => 'Stok menipis', 'note' => 'di bawah batas aman', 'label' => 'Sisa'],
        ['products' => $over_stock_products ?? [], 'title' => 'Stok berlebih', 'note' => 'menumpuk di gudang', 'label' => 'Total'],
    ] as $alert)
        @if(count($alert['products']) > 0)
            <section class="card mb-4">
                <div class="card-body">
                    <h2 class="section-title">{{ $alert['title'] }} <span class="fw-normal text-muted fs-6">{{ count($alert['products']) }} produk {{ $alert['note'] }}</span></h2>
                    <ul class="stock-list">
                        @foreach($alert['products'] as $product)
                            <li>
                                <x-kancing :color="$product->color->name ?? null" class="kancing-lg" />
                                <span>
                                    <b>{{ $product->name }}</b>
                                    <small>{{ $product->color->name ?? 'Tanpa warna' }}, {{ strtolower($alert['label']) }} <span class="num">{{ number_format($product->current_global_stock, 0, ',', '.') }}</span> pcs</small>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>
        @endif
    @endforeach
@endif

<div class="row g-4">
    <div class="col-xl-8">
        <section class="card h-100">
            <div class="card-body">
                <h2 class="section-title">5 produk terlaris hari ini</h2>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama produk</th>
                                <th class="text-end">Harga normal</th>
                                <th class="text-end">Harga rata-rata</th>
                                <th class="text-end">Terjual</th>
                                <th class="text-end">Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($best_sellers as $product)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <x-kancing :color="$product['color']" />{{ $product['name'] }}
                                        @if(($product['stock_status'] ?? '') === 'understock')
                                            <span class="badge bg-danger ms-1">Stok menipis</span>
                                        @elseif(($product['stock_status'] ?? '') === 'overstock')
                                            <span class="badge bg-warning ms-1">Stok berlebih</span>
                                        @endif
                                    </td>
                                    <td class="text-end">{{ $rp($product['price']) }}</td>
                                    <td class="text-end">{{ $rp($product['average_price']) }}</td>
                                    <td class="text-end">{{ $product['sold'] }}</td>
                                    <td class="text-end">{{ $rp($product['total_revenue']) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="py-4 text-center text-muted">Belum ada penjualan hari ini</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="fw-semibold">
                                <td colspan="5">Subtotal produk terlaris</td>
                                <td class="text-end">{{ $rp($best_sellers->sum('total_revenue')) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </section>
    </div>

    <div class="col-xl-4">
        <section class="card h-100">
            <div class="card-body">
                <h2 class="section-title">Rekonsiliasi pendapatan</h2>
                <table class="table mb-0">
                    <tbody>
                        <tr>
                            <td>Pendapatan kotor</td>
                            <td class="text-end">{{ $rp($gross_income ?? ($today_income + $total_discount)) }}</td>
                        </tr>
                        <tr>
                            <td>Total diskon</td>
                            <td class="text-end">- {{ $rp($total_discount) }}</td>
                        </tr>
                        <tr>
                            <td>Total refund</td>
                            <td class="text-end">- {{ $rp($today_refund ?? 0) }}</td>
                        </tr>
                        <tr class="fw-semibold">
                            <td>Pendapatan bersih</td>
                            <td class="text-end">{{ $rp($net_income ?? ($today_income - ($today_refund ?? 0))) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
@endsection

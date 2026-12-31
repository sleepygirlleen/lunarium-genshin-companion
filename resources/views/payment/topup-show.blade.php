@extends('layouts.app')

@section('title', 'Top Up Payment Confirmation')

@section('content')
<div class="p-5 text-center font-bold text-2xl">
    <h1 class="text-teal text-3xl">Top Up Order Created</h1>
</div>

<div class="max-w-3xl mx-auto my-5">
    <div class="bg-white shadow-md rounded-lg p-6">
        <h5 class="font-semibold text-lg mb-4">Transaction Details</h5>
        <p><strong>Transaction ID:</strong> {{ $transaction->id }}</p>
        <p><strong>Top Up Type:</strong> {{ $transaction->topup_type }}</p>
        <p><strong>Package:</strong> {{ $transaction->package }}</p>
        <p><strong>Payment Method:</strong> {{ $transaction->payment_method }}</p>
        <p><strong>Total:</strong> Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</p>
    </div>

    <div class="bg-white shadow-md rounded-lg p-6 mt-5">
        <h5 class="font-semibold text-lg mb-4">Payment Verification</h5>
        <ol class="list-decimal list-inside space-y-3">
            <li>Lakukan pembayaran melalui instruksi resmi untuk metode pembayaran yang dipilih.</li>
            <li>Admin akan memeriksa pembayaran dan memperbarui status transaksi secara manual.</li>
        </ol>
        <p class="mt-3 text-sm text-gray-600">ID transaksi {{ $transaction->id }} adalah referensi pesanan, bukan kode pembayaran dari payment gateway.</p>
    </div>
    <p class="rounded-lg bg-yellow-100 p-4 text-yellow-800">Status transaksi: menunggu verifikasi admin.</p>

@if (session('success'))
    <div class="max-w-3xl mx-auto my-5">
        <div class="bg-green-100 text-green-800 p-4 rounded-lg">
            {{ session('success') }}
        </div>
    </div>
@endif
@endsection

@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-6 py-12 space-y-8">
    <div>
        <h1 class="font-display text-2xl font-bold text-slate-900">Checkout: {{ $plan->name }}</h1>
        <p class="font-mono text-2xl font-bold text-blue-800 mt-2">₹{{ number_format($plan->price_paise / 100, 2) }} INR</p>
    </div>

    @if(!isset($activeOrder))
        <form method="POST" action="{{ route('payment.checkout.initiate', $plan->slug) }}" class="border border-slate-200 rounded-xl p-6 space-y-4">
            @csrf
            <input type="hidden" name="idempotency_key" value="{{ $idempotencyKey }}">
            <p class="text-sm font-semibold text-slate-900">Select Payment Gateway</p>
            <div class="space-y-3">
                @foreach($gateways as $gw)
                    <label class="flex items-center justify-between border border-slate-200 rounded-lg p-3.5 cursor-pointer hover:border-blue-700">
                        <span class="text-sm font-medium text-slate-900">{{ $gw->display_name }}</span>
                        <span class="text-xs font-mono text-slate-500">{{ strtoupper($gw->mode) }}</span>
                        <input type="radio" name="gateway_code" value="{{ $gw->code }}" @checked($loop->first)>
                    </label>
                @endforeach
            </div>
            <button type="submit" class="w-full py-2.5 bg-blue-800 text-white text-sm font-semibold rounded-lg hover:bg-blue-900">
                Create Secure Order
            </button>
        </form>
    @else
        <div class="border border-slate-200 rounded-xl p-6 space-y-4 bg-slate-50">
            <p class="text-sm font-semibold text-slate-900">Order Created: <span class="font-mono">{{ $activeOrder->order_number }}</span></p>
            <p class="text-xs text-slate-600">Gateway: {{ strtoupper($activeOrder->gateway_code) }} · Mode: {{ strtoupper($activeOrder->gateway_mode) }}</p>
            <form method="POST" action="{{ route('payment.callback', $activeOrder->gateway_code) }}">
                @csrf
                <input type="hidden" name="order_number" value="{{ $activeOrder->order_number }}">
                <button type="submit" class="px-5 py-2.5 bg-violet-700 text-white text-sm font-semibold rounded-lg hover:bg-violet-800">
                    Complete Sandbox Test Payment
                </button>
            </form>
        </div>
    @endif
</div>
@endsection

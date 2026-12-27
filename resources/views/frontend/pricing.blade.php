@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-12 space-y-8">
    <div class="max-w-2xl">
        <h1 class="font-display text-3xl font-bold text-slate-900">Membership Plans</h1>
        <p class="text-sm text-slate-600 mt-2">All core exam photo, signature, and utility tools remain free without mandatory login. Upgrade only if you want an ad-free workspace and saved checklists.</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($plans as $plan)
            <div class="border border-slate-200 rounded-xl p-6 flex flex-col justify-between space-y-5">
                <div>
                    <p class="text-xs text-slate-500 uppercase">{{ $plan->billing_interval }}</p>
                    <h2 class="font-display text-xl font-bold text-slate-900 mt-1">{{ $plan->name }}</h2>
                    <p class="font-mono text-3xl font-bold text-blue-800 mt-3">₹{{ number_format($plan->price_paise / 100, 0) }}</p>
                    <ul class="mt-4 space-y-2 text-sm text-slate-700">
                        @foreach($plan->features ?? [] as $feat)
                            <li>• {{ $feat }}</li>
                        @endforeach
                    </ul>
                </div>
                <a href="{{ route('payment.checkout.show', $plan->slug) }}" class="block text-center py-2.5 bg-blue-800 text-white text-sm font-semibold rounded-lg hover:bg-blue-900">
                    Continue to Checkout
                </a>
            </div>
        @endforeach
    </div>
</div>
@endsection

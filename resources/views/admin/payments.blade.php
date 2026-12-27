@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10 space-y-8">
    <h1 class="font-display text-2xl font-bold text-slate-900">Payment Gateway Manager (Cashfree · Razorpay · PayU)</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($gateways as $gw)
            <form method="POST" action="{{ route('admin.payments.gateway.update', $gw) }}" class="border border-slate-200 rounded-xl p-5 space-y-4">
                @csrf
                <div class="flex items-center justify-between">
                    <h2 class="font-display font-bold text-slate-900">{{ $gw->display_name }}</h2>
                    <span class="font-mono text-xs uppercase text-slate-600">{{ $gw->mode }}</span>
                </div>
                <div>
                    <label class="block text-xs text-slate-600 mb-1">Status</label>
                    <select name="is_enabled" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs">
                        <option value="1" @selected($gw->is_enabled)>Enabled</option>
                        <option value="0" @selected(!$gw->is_enabled)>Disabled</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-slate-600 mb-1">Environment Mode</label>
                    <select name="mode" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs">
                        <option value="sandbox" @selected($gw->mode === 'sandbox')>Sandbox / Test Mode</option>
                        <option value="live" @selected($gw->mode === 'live')>Live Production</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-slate-600 mb-1">Display Priority</label>
                    <input type="number" name="display_priority" value="{{ $gw->display_priority }}" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs font-mono">
                </div>
                <div>
                    <label class="block text-xs text-slate-600 mb-1">API Key / App ID (Encrypted at Rest)</label>
                    <input type="password" name="api_key" placeholder="Leave blank to keep existing" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs text-slate-600 mb-1">API Secret / Salt</label>
                    <input type="password" name="api_secret" placeholder="Leave blank to keep existing" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs">
                </div>
                <div>
                    <label class="block text-xs text-slate-600 mb-1">Webhook Secret</label>
                    <input type="password" name="webhook_secret" placeholder="Leave blank to keep existing" class="w-full border border-slate-300 rounded-lg px-3 py-2 text-xs">
                </div>
                <button type="submit" class="w-full py-2 bg-blue-800 text-white text-xs font-semibold rounded-lg hover:bg-blue-900">
                    Save & Encrypt Gateway
                </button>
            </form>
        @endforeach
    </div>

    <div class="border border-slate-200 rounded-xl overflow-hidden">
        <div class="px-5 py-3 bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-700">Payment Transactions & Refunds</div>
        <table class="w-full text-left text-xs">
            <thead class="border-b border-slate-200 text-slate-500">
                <tr>
                    <th class="px-4 py-2.5">Order</th>
                    <th class="px-4 py-2.5">Gateway</th>
                    <th class="px-4 py-2.5">Amount (INR)</th>
                    <th class="px-4 py-2.5">Status</th>
                    <th class="px-4 py-2.5 text-right">Refund Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($transactions as $tx)
                    <tr>
                        <td class="px-4 py-2.5 font-mono">{{ $tx->order->order_number }}</td>
                        <td class="px-4 py-2.5 uppercase">{{ $tx->gateway_code }}</td>
                        <td class="px-4 py-2.5 font-mono">₹{{ number_format($tx->amount_paise / 100, 2) }}</td>
                        <td class="px-4 py-2.5">{{ $tx->status }}</td>
                        <td class="px-4 py-2.5 text-right">
                            @if($tx->status === 'captured')
                                <form method="POST" action="{{ route('admin.payments.refund', $tx) }}" class="inline-flex gap-2">
                                    @csrf
                                    <input type="hidden" name="amount_paise" value="{{ $tx->amount_paise }}">
                                    <input type="hidden" name="reason" value="Admin initiated refund">
                                    <button type="submit" class="text-xs text-red-700 hover:underline">Issue Full Refund</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">No payment transactions recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

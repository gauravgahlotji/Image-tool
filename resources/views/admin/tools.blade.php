@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10 space-y-6">
    <h1 class="font-display text-2xl font-bold text-slate-900">Tool Registry Management (25 Tools)</h1>
    <div class="border border-slate-200 rounded-xl overflow-hidden">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500">
                <tr><th class="px-4 py-2.5">Name</th><th class="px-4 py-2.5">Module</th><th class="px-4 py-2.5">Status</th><th class="px-4 py-2.5 text-right">Toggle</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($tools as $tool)
                    <tr>
                        <td class="px-4 py-2.5 font-semibold">{{ $tool->name }}</td>
                        <td class="px-4 py-2.5 font-mono">{{ $tool->module_name }}</td>
                        <td class="px-4 py-2.5">{{ $tool->is_active ? 'Active' : 'Disabled' }}</td>
                        <td class="px-4 py-2.5 text-right">
                            <form method="POST" action="{{ route('admin.tools.toggle', $tool) }}" class="inline">
                                @csrf
                                <button type="submit" class="text-blue-800 hover:underline">{{ $tool->is_active ? 'Disable' : 'Enable' }}</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

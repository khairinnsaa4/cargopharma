@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h1 class="text-xl font-bold text-stone-900 tracking-tight">Insiden</h1>
    </div>

    <!-- 3 SUMMARY STATS -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="p-4 rounded-xl bg-white border border-stone-200/90 shadow-xs flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <i data-lucide="alert-circle" class="w-5 h-5"></i>
            </div>
            <div>
                <span class="text-xs text-stone-500 font-medium block">Terbuka</span>
                <span class="text-xl font-bold text-rose-600">{{ $openCount }}</span>
            </div>
        </div>

        <div class="p-4 rounded-xl bg-white border border-stone-200/90 shadow-xs flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <i data-lucide="search" class="w-5 h-5"></i>
            </div>
            <div>
                <span class="text-xs text-stone-500 font-medium block">Investigasi</span>
                <span class="text-xl font-bold text-amber-600">{{ $investigatingCount }}</span>
            </div>
        </div>

        <div class="p-4 rounded-xl bg-white border border-stone-200/90 shadow-xs flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg bg-brand-50 text-brand-600 flex items-center justify-center shrink-0">
                <i data-lucide="check-circle" class="w-5 h-5"></i>
            </div>
            <div>
                <span class="text-xs text-stone-500 font-medium block">Selesai</span>
                <span class="text-xl font-bold text-brand-600">{{ $resolvedCount }}</span>
            </div>
        </div>
    </div>

    <!-- EXCEPTIONS LIST TABLE -->
    <div class="rounded-xl bg-white border border-stone-200/90 shadow-xs overflow-hidden">
        <div class="p-4 border-b border-stone-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-stone-900">Daftar Insiden</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-stone-50 border-b border-stone-200 text-stone-500 font-medium">
                    <tr>
                        <th class="py-3 px-4 font-semibold">Tipe</th>
                        <th class="py-3 px-4 font-semibold">Resi</th>
                        <th class="py-3 px-4 font-semibold">Tingkat</th>
                        <th class="py-3 px-4 font-semibold">Penyebab</th>
                        <th class="py-3 px-4 font-semibold">Waktu</th>
                        <th class="py-3 px-4 font-semibold">Status</th>
                        <th class="py-3 px-4 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-stone-700">
                    @forelse($exceptions as $exc)
                    <tr class="hover:bg-stone-50/80 transition-colors">
                        <td class="py-3.5 px-4 font-semibold text-stone-900">
                            {{ str_replace('_', ' ', $exc->exception_type) }}
                        </td>
                        <td class="py-3.5 px-4 font-mono font-medium text-brand-700">
                            <a href="{{ route('shipments.show', $exc->shipment_id) }}" class="hover:underline">
                                {{ $exc->shipment->shipment_number }}
                            </a>
                        </td>
                        <td class="py-3.5 px-4">
                            @php
                                $sevLabels = ['HIGH' => 'TINGGI', 'MEDIUM' => 'SEDANG', 'LOW' => 'RENDAH'];
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold {{ $exc->severity === 'HIGH' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $sevLabels[$exc->severity] ?? $exc->severity }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 max-w-xs truncate text-stone-600">
                            {{ $exc->root_cause }}
                        </td>
                        <td class="py-3.5 px-4 font-mono text-stone-500">
                            {{ $exc->detected_at->format('Y-m-d H:i') }}
                        </td>
                        <td class="py-3.5 px-4">
                            @if($exc->status === 'RESOLVED')
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-brand-100 text-brand-700">SELESAI</span>
                            @elseif($exc->status === 'INVESTIGATING')
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-700">INVESTIGASI</span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-700">TERBUKA</span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <a href="{{ route('shipments.show', $exc->shipment_id) }}" title="Detail" class="p-1.5 rounded-lg text-stone-400 hover:text-brand-700 hover:bg-stone-100 transition-colors inline-flex items-center">
                                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-stone-400 font-mono">
                            Tidak ada insiden tercatat.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-stone-100">
            {{ $exceptions->links() }}
        </div>
    </div>

</div>
@endsection

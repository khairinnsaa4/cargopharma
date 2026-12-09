@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- HEADER -->
    <div class="pb-3 border-b border-stone-200 flex items-center justify-between">
        <h1 class="text-xl font-bold text-stone-900 tracking-tight">Audit Log</h1>
        <span class="text-xs font-mono text-stone-500 bg-stone-100 px-2.5 py-1 rounded-md border border-stone-200">
            Admin
        </span>
    </div>

    <!-- AUDIT TABLE -->
    <div class="rounded-xl bg-white border border-stone-200/90 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-stone-50 border-b border-stone-200 text-stone-500 font-medium">
                    <tr>
                        <th class="py-3 px-4 font-semibold">Waktu</th>
                        <th class="py-3 px-4 font-semibold">Pengguna</th>
                        <th class="py-3 px-4 font-semibold">Aksi</th>
                        <th class="py-3 px-4 font-semibold">Entitas</th>
                        <th class="py-3 px-4 font-semibold">ID</th>
                        <th class="py-3 px-4 font-semibold">IP</th>
                        <th class="py-3 px-4 font-semibold">Payload</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100 text-stone-700">
                    @forelse($logs as $log)
                    <tr class="hover:bg-stone-50/80 transition-colors font-mono">
                        <td class="py-3.5 px-4 text-stone-500 text-[11px]">
                            {{ $log->created_at->format('Y-m-d H:i:s') }}
                        </td>
                        <td class="py-3.5 px-4 font-sans font-medium text-stone-900">
                            {{ $log->user->name ?? 'Sistem Otomatis' }}
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-brand-50 text-brand-800 border border-brand-200">
                                {{ $log->action }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-stone-600 font-sans">
                            {{ $log->entity_type }}
                        </td>
                        <td class="py-3.5 px-4 font-bold text-stone-800">
                            #{{ $log->entity_id }}
                        </td>
                        <td class="py-3.5 px-4 text-stone-500 text-[11px]">
                            {{ $log->ip_address ?? '127.0.0.1' }}
                        </td>
                        <td class="py-3.5 px-4 max-w-xs truncate text-stone-500 text-[10px]">
                            {{ json_encode($log->new_values) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-stone-400 font-mono">
                            Belum ada catatan jejak audit dalam sistem.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-stone-100">
            {{ $logs->links() }}
        </div>
    </div>

</div>
@endsection

<?php

use Livewire\Volt\Component;
use App\Models\Pas;
use App\Models\Opportunity;
use App\Models\PasSession;

new class extends Component {
    public function with()
    {
        return [
            'totalPas' => Pas::count(),
            'onlinePas' => PasSession::where('is_available', true)->count(),
            'pendingOpps' => Opportunity::where('status', 'pending')->count(),
            'resolvedOpps' => Opportunity::where('status', 'resolved')->count(),
            'recentActivities' => Opportunity::with(['riskSnapshot', 'assignments.pas'])
                ->latest()
                ->take(10)
                ->get(),
        ];
    }
};
?>

<div class="space-y-8">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Stat Card 1 -->
        <div class="bg-slate-900 border border-slate-800 p-6 rounded-3xl shadow-xl">
            <div class="flex justify-between items-start mb-4">
                <span class="text-3xl">👨‍💼</span>
                <span class="text-xs font-bold text-slate-500 uppercase tracking-widest">Productores</span>
            </div>
            <div class="text-4xl font-black text-white">{{ $totalPas }}</div>
            <div class="text-xs text-slate-500 mt-2 font-bold uppercase tracking-widest">{{ $onlinePas }} online ahora
            </div>
        </div>

        <!-- Stat Card 2 -->
        <div class="bg-slate-900 border border-slate-800 p-6 rounded-3xl shadow-xl">
            <div class="flex justify-between items-start mb-4">
                <span class="text-3xl">🕒</span>
                <span class="text-xs font-bold text-slate-500 uppercase tracking-widest">Pendientes</span>
            </div>
            <div class="text-4xl font-black text-amber-500">{{ $pendingOpps }}</div>
            <div class="text-xs text-slate-500 mt-2 font-bold uppercase tracking-widest">Esperando asignación</div>
        </div>

        <!-- Stat Card 3 -->
        <div class="bg-slate-900 border border-slate-800 p-6 rounded-3xl shadow-xl">
            <div class="flex justify-between items-start mb-4">
                <span class="text-3xl">✅</span>
                <span class="text-xs font-bold text-slate-500 uppercase tracking-widest">Resueltas</span>
            </div>
            <div class="text-4xl font-black text-emerald-500">{{ $resolvedOpps }}</div>
            <div class="text-xs text-slate-500 mt-2 font-bold uppercase tracking-widest">Hoy: +12</div>
        </div>

        <!-- Stat Card 4 -->
        <div class="bg-slate-900 border border-slate-800 p-6 rounded-3xl shadow-xl">
            <div class="flex justify-between items-start mb-4">
                <span class="text-3xl">⚡</span>
                <span class="text-xs font-bold text-slate-500 uppercase tracking-widest">Tiempo Promedio</span>
            </div>
            <div class="text-4xl font-black text-blue-500">4:20m</div>
            <div class="text-xs text-slate-500 mt-2 font-bold uppercase tracking-widest">Respuesta óptima</div>
        </div>
    </div>

    <!-- Recent Monitor -->
    <div class="bg-slate-900 border border-slate-800 rounded-3xl shadow-xl overflow-hidden">
        <div class="p-6 border-b border-slate-800 flex justify-between items-center bg-slate-800/20">
            <h2 class="font-black uppercase tracking-widest text-slate-400">Monitor de Actividad Live</h2>
            <div class="flex items-center gap-2 text-xs font-bold text-emerald-500">
                <span class="relative flex h-2 w-2">
                    <span
                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                ACTUALIZANDO
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-800/50 text-slate-500 text-[10px] font-black uppercase tracking-widest">
                    <tr>
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Vehículo</th>
                        <th class="px-6 py-4">PAS Asignado</th>
                        <th class="px-6 py-4">Estado</th>
                        <th class="px-6 py-4">Tiempo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @foreach($recentActivities as $opp)
                        <tr class="hover:bg-slate-800/30 transition-colors">
                            <td class="px-6 py-4 font-mono text-slate-500">#{{ $opp->id }}</td>
                            <td class="px-6 py-4 font-bold text-slate-200">
                                {{ $opp->riskSnapshot?->marca }} {{ $opp->riskSnapshot?->modelo }}
                            </td>
                            <td class="px-6 py-4">
                                @if($opp->status === 'pending')
                                    <span class="text-slate-600 italic text-xs">Buscando...</span>
                                @else
                                    <span
                                        class="font-bold text-emerald-400 text-sm">{{ $opp->assignments->first()?->pas?->name ?? 'N/A' }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest 
                                    @if($opp->status === 'resolved') bg-emerald-500/10 text-emerald-500 
                                    @elseif($opp->status === 'pending') bg-amber-500/10 text-amber-500
                                    @else bg-slate-800 text-slate-500 @endif">
                                    {{ $opp->status }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs font-bold text-slate-400">
                                {{ $opp->created_at->diffForHumans() }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
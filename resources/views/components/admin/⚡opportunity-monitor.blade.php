<?php

use Livewire\Volt\Component;
use App\Models\Opportunity;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public $filterStatus = '';

    public function cancelOpportunity($id)
    {
        $opp = Opportunity::findOrFail($id);
        $opp->status = 'expired'; // Or a specific 'cancelled' if added to enum
        $opp->save();

        // Broadcast cancellation?
    }

    public function with()
    {
        $query = Opportunity::with(['riskSnapshot', 'coveragePreference', 'assignments.pas'])
            ->latest();

        if ($this->filterStatus) {
            $query->where('status', $this->filterStatus);
        }

        return [
            'opportunities' => $query->paginate(12),
        ];
    }
};
?>

<div class="space-y-6">
    <div class="flex justify-between items-center bg-slate-900 p-6 rounded-3xl border border-slate-800 shadow-xl">
        <h2 class="text-2xl font-black text-white uppercase tracking-tighter">Monitor de <span
                class="text-blue-500">Oportunidades</span></h2>
        <select wire:model.live="filterStatus"
            class="bg-slate-800 border-none rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-blue-500 text-slate-300">
            <option value="">Todos los estados</option>
            <option value="pending">Pendientes</option>
            <option value="assigned">Asignadas</option>
            <option value="resolved">Resueltas</option>
            <option value="expired">Expiradas</option>
        </select>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($opportunities as $opp)
            <div
                class="bg-slate-900 border border-slate-800 p-6 rounded-[2.5rem] shadow-xl relative overflow-hidden group hover:border-blue-500/50 transition-all">
                <div class="absolute top-0 right-0 p-4">
                    <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest 
                        @if($opp->status === 'resolved') bg-emerald-500/10 text-emerald-500 
                        @elseif($opp->status === 'pending') bg-amber-500/10 text-amber-500
                        @elseif($opp->status === 'assigned') bg-blue-500/10 text-blue-500
                        @else bg-slate-800 text-slate-600 @endif border border-current opacity-70">
                        {{ $opp->status }}
                    </span>
                </div>

                <div class="flex items-center gap-4 mb-6">
                    <div class="p-3 bg-slate-800 rounded-2xl text-2xl group-hover:scale-110 transition-transform">
                        🚗
                    </div>
                    <div>
                        <h3 class="font-black text-slate-200 text-lg leading-none">{{ $opp->riskSnapshot?->marca }}</h3>
                        <p class="text-xs text-slate-500 font-bold uppercase tracking-widest mt-1">
                            {{ $opp->riskSnapshot?->modelo }} ({{ $opp->riskSnapshot?->year }})</p>
                    </div>
                </div>

                <div class="space-y-3 mb-6">
                    <div class="flex justify-between text-xs">
                        <span class="text-slate-500 font-bold uppercase">Preferencia:</span>
                        <span class="text-slate-300">{{ $opp->coveragePreference?->preference }}</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-slate-500 font-bold uppercase">Creado:</span>
                        <span class="text-slate-400">{{ $opp->created_at->format('H:i') }}
                            ({{ $opp->created_at->diffForHumans() }})</span>
                    </div>
                    <div class="flex justify-between text-xs pt-2 border-t border-slate-800/50">
                        <span class="text-slate-500 font-bold uppercase italic">PAS Actual:</span>
                        <span class="text-blue-400 font-bold">{{ $opp->assignments->first()?->pas?->name ?? '---' }}</span>
                    </div>
                </div>

                @if($opp->status !== 'resolved' && $opp->status !== 'expired')
                    <button wire:click="cancelOpportunity({{ $opp->id }})" wire:confirm="¿Cerrar esta oportunidad?"
                        class="w-full py-3 bg-slate-800 hover:bg-red-500/10 hover:text-red-500 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all">
                        Forzar Cierre
                    </button>
                @endif
            </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $opportunities->links() }}
    </div>
</div>
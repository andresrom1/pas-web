<?php

use Livewire\Volt\Component;
use App\Models\Pas;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public $search = '';

    public function toggleActive($id)
    {
        $pas = Pas::findOrFail($id);
        $pas->is_active = !$pas->is_active;
        $pas->save();
    }

    public function deletePas($id)
    {
        Pas::findOrFail($id)->delete();
    }

    public function with()
    {
        return [
            'pasList' => Pas::where('name', 'like', "%{$this->search}%")
                ->orWhere('email', 'like', "%{$this->search}%")
                ->latest()
                ->paginate(10),
        ];
    }
};
?>

<div class="space-y-6">
    <div class="flex justify-between items-center bg-slate-900 p-6 rounded-3xl border border-slate-800 shadow-xl">
        <h2 class="text-2xl font-black text-white uppercase tracking-tighter">Gestión de <span
                class="text-emerald-500">Productores</span></h2>
        <div class="relative">
            <input type="text" wire:model.live="search" placeholder="Buscar PAS..."
                class="bg-slate-800 border-none rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-emerald-500 w-64 transition-all">
            <span class="absolute right-3 top-2.5 text-slate-500">🔍</span>
        </div>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-3xl shadow-xl overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-slate-800/50 text-slate-500 text-[10px] font-black uppercase tracking-widest">
                <tr>
                    <th class="px-6 py-4">Nombre / Email</th>
                    <th class="px-6 py-4">Rating</th>
                    <th class="px-6 py-4">Métricas (Cierres/Acep)</th>
                    <th class="px-6 py-4">Estado</th>
                    <th class="px-6 py-4">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800">
                @foreach($pasList as $pas)
                    <tr class="hover:bg-slate-800/30 transition-colors">
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-200">{{ $pas->name }}</div>
                            <div class="text-xs text-slate-500">{{ $pas->email }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <span class="text-amber-500 font-black text-lg">{{ $pas->rating_score }}</span>
                                <div class="w-24 h-1.5 bg-slate-800 rounded-full overflow-hidden">
                                    <div class="bg-amber-500 h-full" style="width: {{ $pas->rating_score }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-xs text-slate-300">
                                <strong>{{ $pas->total_closures }}</strong> cierres
                                <span class="text-slate-500 mx-1">|</span>
                                <strong>{{ $pas->total_accepted }}</strong> de {{ $pas->total_offered }} aceptadas
                            </div>
                            <div class="text-[10px] text-slate-500 font-bold mt-1 uppercase">
                                Velocidad: {{ number_format($pas->avg_response_seconds / 60, 1) }}m prom.
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <button wire:click="toggleActive({{ $pas->id }})"
                                class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest transition-all {{ $pas->is_active ? 'bg-emerald-500/10 text-emerald-500 hover:bg-emerald-500/20' : 'bg-red-500/10 text-red-500 hover:bg-red-500/20' }}">
                                {{ $pas->is_active ? 'ACTIVO' : 'INACTIVO' }}
                            </button>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <button
                                    class="p-2 hover:bg-slate-800 rounded-lg text-slate-400 hover:text-white transition-all">✏️</button>
                                <button wire:click="deletePas({{ $pas->id }})" wire:confirm="¿Estás seguro?"
                                    class="p-2 hover:bg-red-500/10 rounded-lg text-slate-500 hover:text-red-500 transition-all">🗑️</button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-6 py-4 border-t border-slate-800">
            {{ $pasList->links() }}
        </div>
    </div>
</div>
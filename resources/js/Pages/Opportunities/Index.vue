<script setup lang="ts">
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

interface Assignment {
  id: number;
  status: string;
  assigned_at: string;
  expires_at: string;
  opportunity: {
    id: number;
    risk_snapshot: {
      marca: string;
      modelo: string;
      version: string;
      year: number;
      combustible: string;
      uso: string;
      codigo_postal: string;
    };
    coverage_preference: { preference: string };
  };
}

const props = defineProps<{
  assignments: {
    data: Assignment[];
    links: any[];
    meta: any;
  };
}>();

const statusMap: Record<string, { label: string; cls: string }> = {
  active:    { label: 'Activa',    cls: 'badge-blue'   },
  resolved:  { label: 'Resuelta', cls: 'badge-ok'     },
  expired:   { label: 'Expirada', cls: 'badge-danger' },
  cancelled: { label: 'Cancelada',cls: 'badge-gray'   },
};

const formatDate = (d: string) =>
  new Date(d).toLocaleDateString('es-AR', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' });

const isExpired = (a: Assignment) => new Date(a.expires_at) <= new Date();

const timeLeft = (expiresAt: string) => {
  const diff = new Date(expiresAt).getTime() - Date.now();
  if (diff <= 0) return null;
  const h = Math.floor(diff / 3_600_000);
  const m = Math.floor((diff % 3_600_000) / 60_000);
  return h > 0 ? `${h}h ${m}m` : `${m}m`;
};

const counts = computed(() => ({
  total:    props.assignments.data.length,
  active:   props.assignments.data.filter(a => a.status === 'active').length,
  resolved: props.assignments.data.filter(a => a.status === 'resolved').length,
  expired:  props.assignments.data.filter(a => a.status === 'expired').length,
}));
</script>

<template>
  <Head title="Mis Oportunidades" />

  <AuthenticatedLayout>
    <template #header>
      <h1 class="text-lg font-bold tracking-tight" style="color: var(--text-1);">Mis Oportunidades</h1>
    </template>

    <div class="p-6 space-y-6">

      <!-- Resumen rápido -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="card p-4 flex items-center gap-3">
          <div class="w-9 h-9 rounded-[10px] bg-emerald-500/10 flex items-center justify-center flex-shrink-0">
            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
            </svg>
          </div>
          <div>
            <p class="text-[10px] font-semibold uppercase tracking-widest" style="color: var(--text-3);">Total</p>
            <p class="text-xl font-black" style="color: var(--text-1);">{{ counts.total }}</p>
          </div>
        </div>
        <div class="card p-4 flex items-center gap-3">
          <div class="w-9 h-9 rounded-[10px] flex items-center justify-center flex-shrink-0" style="background: var(--badge-blue-bg);">
            <svg class="w-4 h-4" :style="`color: var(--badge-blue-txt)`" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
          </div>
          <div>
            <p class="text-[10px] font-semibold uppercase tracking-widest" style="color: var(--text-3);">Activas</p>
            <p class="text-xl font-black" style="color: var(--badge-blue-txt);">{{ counts.active }}</p>
          </div>
        </div>
        <div class="card p-4 flex items-center gap-3">
          <div class="w-9 h-9 rounded-[10px] flex items-center justify-center flex-shrink-0" style="background: var(--badge-ok-bg);">
            <svg class="w-4 h-4" :style="`color: var(--badge-ok-txt)`" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <div>
            <p class="text-[10px] font-semibold uppercase tracking-widest" style="color: var(--text-3);">Resueltas</p>
            <p class="text-xl font-black" style="color: var(--badge-ok-txt);">{{ counts.resolved }}</p>
          </div>
        </div>
        <div class="card p-4 flex items-center gap-3">
          <div class="w-9 h-9 rounded-[10px] flex items-center justify-center flex-shrink-0" style="background: var(--badge-danger-bg);">
            <svg class="w-4 h-4" :style="`color: var(--badge-danger-txt)`" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <div>
            <p class="text-[10px] font-semibold uppercase tracking-widest" style="color: var(--text-3);">Expiradas</p>
            <p class="text-xl font-black" style="color: var(--badge-danger-txt);">{{ counts.expired }}</p>
          </div>
        </div>
      </div>

      <!-- Tabla -->
      <div class="card overflow-hidden">
        <div class="px-6 py-4" style="border-bottom: 1px solid var(--border);">
          <h3 class="text-sm font-bold uppercase tracking-widest" style="color: var(--text-2);">Historial de asignaciones</h3>
        </div>

        <div v-if="assignments.data.length === 0" class="px-6 py-16 text-center">
          <div class="w-14 h-14 rounded-full flex items-center justify-center mx-auto mb-4" style="background: var(--bg-raised);">
            <svg class="w-7 h-7" style="color: var(--text-3);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
          </div>
          <p class="font-semibold mb-1" style="color: var(--text-2);">Sin oportunidades todavía</p>
          <p class="text-sm" style="color: var(--text-3);">Las oportunidades aparecerán acá cuando sean asignadas a tu cuenta.</p>
        </div>

        <div v-else class="overflow-x-auto">
          <table class="w-full text-left">
            <thead style="background: var(--bg-raised); border-bottom: 1px solid var(--border);">
              <tr>
                <th class="px-6 py-3 text-[10px] font-bold uppercase tracking-widest" style="color: var(--text-3);">#</th>
                <th class="px-6 py-3 text-[10px] font-bold uppercase tracking-widest" style="color: var(--text-3);">Vehículo</th>
                <th class="px-6 py-3 text-[10px] font-bold uppercase tracking-widest" style="color: var(--text-3);">Cobertura</th>
                <th class="px-6 py-3 text-[10px] font-bold uppercase tracking-widest" style="color: var(--text-3);">Estado</th>
                <th class="px-6 py-3 text-[10px] font-bold uppercase tracking-widest" style="color: var(--text-3);">Expira</th>
                <th class="px-6 py-3 text-[10px] font-bold uppercase tracking-widest" style="color: var(--text-3);">Asignada</th>
                <th class="px-6 py-3"></th>
              </tr>
            </thead>
            <tbody class="divide-y" style="border-color: var(--border-sub);">
              <tr
                v-for="a in assignments.data"
                :key="a.id"
                class="transition-colors"
                style="background: var(--bg-card);"
                @mouseenter="(e) => (e.currentTarget as HTMLElement).style.background = 'var(--bg-raised)'"
                @mouseleave="(e) => (e.currentTarget as HTMLElement).style.background = 'var(--bg-card)'"
              >
                <td class="px-6 py-4 text-sm font-bold" style="color: var(--text-3);">#{{ a.id }}</td>
                <td class="px-6 py-4">
                  <p class="text-sm font-semibold" style="color: var(--text-1);">
                    {{ a.opportunity.risk_snapshot.marca }} {{ a.opportunity.risk_snapshot.modelo }}
                  </p>
                  <p class="text-xs" style="color: var(--text-3);">
                    {{ a.opportunity.risk_snapshot.year }} · {{ a.opportunity.risk_snapshot.combustible }}
                  </p>
                </td>
                <td class="px-6 py-4">
                  <span class="text-sm" style="color: var(--text-2);">{{ a.opportunity.coverage_preference.preference }}</span>
                </td>
                <td class="px-6 py-4">
                  <span :class="['badge', statusMap[a.status]?.cls ?? 'badge-gray']">
                    {{ statusMap[a.status]?.label ?? a.status }}
                  </span>
                </td>
                <td class="px-6 py-4">
                  <p class="text-sm" style="color: var(--text-2);">{{ formatDate(a.expires_at) }}</p>
                  <p v-if="a.status === 'active' && !isExpired(a)" class="text-xs font-semibold text-emerald-500">
                    {{ timeLeft(a.expires_at) }} restante
                  </p>
                  <p v-else-if="isExpired(a)" class="text-xs font-semibold" style="color: var(--badge-danger-txt);">Expirada</p>
                </td>
                <td class="px-6 py-4 text-sm" style="color: var(--text-3);">{{ formatDate(a.assigned_at) }}</td>
                <td class="px-6 py-4 text-right">
                  <Link
                    v-if="a.status === 'active'"
                    :href="route('opportunity.show', a.id)"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[8px] text-xs font-semibold text-white transition-colors"
                    style="background: var(--accent);"
                    @mouseenter="(e) => (e.currentTarget as HTMLElement).style.background = 'var(--accent-dark)'"
                    @mouseleave="(e) => (e.currentTarget as HTMLElement).style.background = 'var(--accent)'"
                  >
                    Cotizar
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                  </Link>
                  <span v-else class="text-xs" style="color: var(--text-3);">—</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Paginación -->
        <div v-if="assignments.links?.length > 3" class="flex justify-center gap-1 px-6 py-4" style="border-top: 1px solid var(--border);">
          <template v-for="link in assignments.links" :key="link.label">
            <Link
              v-if="link.url"
              :href="link.url"
              class="px-3 py-1.5 rounded-[8px] text-xs font-semibold transition-colors"
              :style="link.active
                ? 'background: var(--accent); color: #ffffff;'
                : 'background: var(--bg-raised); color: var(--text-2);'"
              v-html="link.label"
            />
            <span
              v-else
              class="px-3 py-1.5 rounded-[8px] text-xs font-semibold cursor-not-allowed opacity-40"
              style="background: var(--bg-raised); color: var(--text-3);"
              v-html="link.label"
            />
          </template>
        </div>
      </div>

    </div>
  </AuthenticatedLayout>
</template>

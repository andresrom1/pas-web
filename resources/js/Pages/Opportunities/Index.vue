<script setup lang="ts">
import { computed, ref } from 'vue';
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

const statusStyle = (s: string): Record<string, string> => ({
  active:    { background: '#eff6ff', color: '#1d4ed8' },
  resolved:  { background: '#dcfce7', color: '#15803d' },
  expired:   { background: '#fee2e2', color: '#991b1b' },
  cancelled: { background: 'var(--border-sub)', color: 'var(--text-3)' },
}[s] ?? { background: 'var(--border-sub)', color: 'var(--text-3)' });

const statusLabel = (s: string) => ({
  active:    'Activa',
  resolved:  'Resuelta',
  expired:   'Expirada',
  cancelled: 'Cancelada',
}[s] ?? s);
</script>

<template>
  <Head title="Mis Oportunidades" />

  <AuthenticatedLayout>
    <div class="py-6 px-4 sm:py-8">
      <div class="max-w-7xl mx-auto space-y-6">

        <!-- Header + Toolbar -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div>
            <h1 class="text-2xl font-semibold tracking-tight" style="color: var(--text-1);">Mis Oportunidades</h1>
            <p class="text-sm mt-1" style="color: var(--text-2);">
              Gestioná tus oportunidades asignadas y estados de cotización.
            </p>
          </div>
          <!-- Placeholder de filtros si se necesitaran a futuro -->
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
          <div class="bg-[var(--bg-card)] border border-[var(--border)] rounded-[14px] p-4 shadow-[0_1px_3px_rgba(0,0,0,.07)]">
            <div class="text-[27px] font-bold tracking-tight leading-none" style="color: var(--text-1);">{{ counts.total }}</div>
            <div class="text-xs mt-1.5" style="color: var(--text-3);">Total</div>
          </div>
          <div class="bg-[var(--bg-card)] border border-[var(--border)] rounded-[14px] p-4 shadow-[0_1px_3px_rgba(0,0,0,.07)]">
            <div class="text-[27px] font-bold tracking-tight leading-none" style="color: #1d4ed8;">{{ counts.active }}</div>
            <div class="text-xs mt-1.5" style="color: var(--text-3);">Activas</div>
          </div>
          <div class="bg-[var(--bg-card)] border border-[var(--border)] rounded-[14px] p-4 shadow-[0_1px_3px_rgba(0,0,0,.07)]">
            <div class="text-[27px] font-bold tracking-tight leading-none" style="color: #15803d;">{{ counts.resolved }}</div>
            <div class="text-xs mt-1.5" style="color: var(--text-3);">Resueltas</div>
          </div>
          <div class="bg-[var(--bg-card)] border border-[var(--border)] rounded-[14px] p-4 shadow-[0_1px_3px_rgba(0,0,0,.07)]">
            <div class="text-[27px] font-bold tracking-tight leading-none" style="color: #991b1b;">{{ counts.expired }}</div>
            <div class="text-xs mt-1.5" style="color: var(--text-3);">Expiradas</div>
          </div>
        </div>

        <!-- Empty State -->
        <div v-if="assignments.data.length === 0" class="bg-[var(--bg-card)] border border-dashed border-[var(--border)] rounded-[14px] p-12 text-center">
          <div class="w-12 h-12 rounded-full mx-auto mb-4 flex items-center justify-center" style="background: var(--bg-raised);">
            <svg class="w-5 h-5" style="color: var(--text-3);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
          </div>
          <p class="text-sm font-medium" style="color: var(--text-2);">Sin oportunidades asignadas</p>
          <p class="text-xs mt-1" style="color: var(--text-3);">Las nuevas asignaciones aparecerán automáticamente aquí.</p>
        </div>

        <template v-else>
          <!-- Desktop Table -->
          <div class="hidden md:block bg-[var(--bg-card)] border border-[var(--border)] rounded-[14px] overflow-hidden shadow-[0_1px_3px_rgba(0,0,0,.07)]">
            <table class="min-w-full text-sm">
              <thead style="background: var(--bg-raised); border-bottom: 1px solid var(--border);">
                <tr>
                  <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wider" style="color: var(--text-3);">ID</th>
                  <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wider" style="color: var(--text-3);">Vehículo</th>
                  <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wider" style="color: var(--text-3);">Cobertura</th>
                  <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wider" style="color: var(--text-3);">Estado</th>
                  <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wider" style="color: var(--text-3);">Expira</th>
                  <th class="px-5 py-3 text-left text-[11px] font-semibold uppercase tracking-wider" style="color: var(--text-3);">Asignada</th>
                  <th class="px-5 py-3 w-10"></th>
                </tr>
              </thead>
              <tbody class="divide-y divide-[var(--border-sub)]">
                <tr v-for="a in assignments.data" :key="a.id" class="group hover:bg-[var(--border-sub)] transition-colors">
                  <td class="px-5 py-3 font-mono text-xs" style="color: var(--text-3);">#{{ a.id }}</td>
                  <td class="px-5 py-3">
                    <p class="text-sm font-semibold leading-tight" style="color: var(--text-1);">
                      {{ a.opportunity.risk_snapshot.marca }} {{ a.opportunity.risk_snapshot.modelo }}
                    </p>
                    <p class="text-xs mt-0.5 truncate" style="color: var(--text-3);">
                      {{ a.opportunity.risk_snapshot.year }} · {{ a.opportunity.risk_snapshot.combustible }}
                    </p>
                  </td>
                  <td class="px-5 py-3 text-sm" style="color: var(--text-2);">
                    {{ a.opportunity.coverage_preference.preference }}
                  </td>
                  <td class="px-5 py-3">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold" :style="statusStyle(a.status)">
                      {{ statusLabel(a.status) }}
                    </span>
                  </td>
                  <td class="px-5 py-3">
                    <p class="text-xs" style="color: var(--text-2);">{{ formatDate(a.expires_at) }}</p>
                    <p v-if="a.status === 'active' && !isExpired(a)" class="text-[11px] font-semibold mt-0.5" style="color:#16a349;">
                      {{ timeLeft(a.expires_at) }} restante
                    </p>
                    <p v-else-if="isExpired(a)" class="text-[11px] font-semibold mt-0.5" style="color:#dc2626;">Expirada</p>
                  </td>
                  <td class="px-5 py-3 text-xs" style="color: var(--text-3);">
                    {{ formatDate(a.assigned_at) }}
                  </td>
                  <td class="px-5 py-3 text-right">
                    <Link
                      v-if="a.status === 'active'"
                      :href="route('opportunity.show', a.id)"
                      class="inline-flex items-center justify-center w-7 h-7 rounded-[6px] transition-all hover:bg-[var(--accent-100)] hover:text-[var(--accent-600)]"
                      style="color: var(--text-3);"
                      title="Ver detalle"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                      </svg>
                    </Link>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Mobile Cards -->
          <div class="md:hidden space-y-3">
            <Link
              v-for="a in assignments.data"
              :key="a.id"
              :href="route('opportunity.show', a.id)"
              class="block bg-[var(--bg-card)] border border-[var(--border)] rounded-[14px] p-4 shadow-[0_1px_3px_rgba(0,0,0,.07)] active:bg-[var(--border-sub)] hover:border-[#9b9dfb] transition-all"
            >
              <div class="flex items-start justify-between mb-2">
                <span class="font-mono text-xs" style="color: var(--text-3);">#{{ a.id }}</span>
              <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide" :style="statusStyle(a.status)">
                  {{ statusLabel(a.status) }}
                </span>
              </div>
              <p class="text-sm font-semibold mb-0.5" style="color: var(--text-1);">
                {{ a.opportunity.risk_snapshot.marca }} {{ a.opportunity.risk_snapshot.modelo }}
              </p>
              <p class="text-xs mb-3" style="color: var(--text-3);">
                {{ a.opportunity.risk_snapshot.year }} · {{ a.opportunity.coverage_preference.preference }}
              </p>
              <div class="flex items-center justify-between pt-3 border-t border-[var(--border-sub)]">
                <div class="text-xs">
                   <span v-if="a.status === 'active' && !isExpired(a)" class="font-semibold" style="color:#16a349;">
                     {{ timeLeft(a.expires_at) }}
                   </span>
                   <span v-else style="color: var(--text-3);">{{ formatDate(a.assigned_at) }}</span>
                </div>
                <div class="flex items-center gap-1 text-xs font-medium" style="color: var(--accent-600);">
                  Ver detalle
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                  </svg>
                </div>
              </div>
            </Link>
          </div>
        </template>

        <!-- Pagination -->
        <div v-if="assignments.links?.length > 3" class="bg-[var(--bg-card)] border border-[var(--border)] rounded-[14px] px-4 py-3 flex flex-col sm:flex-row items-center justify-between gap-3">
           <span class="text-xs text-[var(--text-3)]">
             Mostrando {{ assignments.meta.from }}–{{ assignments.meta.to }} de {{ assignments.meta.total }} resultados
           </span>
           <div class="flex flex-wrap gap-1 justify-center">
             <template v-for="(link, i) in assignments.links" :key="i">
               <Link
                 v-if="link.url"
                 :href="link.url"
                 class="px-3 py-1.5 rounded-[8px] text-xs font-medium transition-colors"
                 :style="link.active
                   ? 'background: #5b5ef6; color: #ffffff;'
                   : 'color: var(--text-2); hover:bg: var(--border-sub);'"
                 :class="{ 'bg-[var(--border-sub)]': !link.active && link.url }"
                 v-html="link.label"
               />
               <span
                 v-else
                 class="px-3 py-1.5 rounded-[8px] text-xs font-medium opacity-40 pointer-events-none"
                 style="color: var(--text-3);"
                 v-html="link.label"
               />
             </template>
           </div>
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>

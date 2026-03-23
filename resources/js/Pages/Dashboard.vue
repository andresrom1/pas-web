<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps<{
  stats?: {
    total_assignments: number;
    resolved: number;
    active: number;
    acceptance_rate: number;
  };
  recent_assignments?: Array<{
    id: number;
    status: string;
    assigned_at: string;
    expires_at: string;
    opportunity: {
      id: number;
      risk_snapshot: { marca: string; modelo: string; year: number };
      coverage_preference: { preference: string };
    };
  }>;
}>();

const stats = props.stats ?? {
  total_assignments: 0,
  resolved: 0,
  active: 0,
  acceptance_rate: 0,
};

const recent = props.recent_assignments ?? [];

const formatDate = (d: string) =>
  new Date(d).toLocaleDateString('es-AR', { day: '2-digit', month: '2-digit', year: 'numeric' });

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
  <Head title="Dashboard" />

  <AuthenticatedLayout>
    <div class="py-6 px-4 sm:py-8">
      <div class="max-w-7xl mx-auto space-y-6">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <div>
            <h1 class="text-2xl font-semibold tracking-tight" style="color: var(--text-1);">Dashboard</h1>
            <p class="text-sm mt-1" style="color: var(--text-2);">
              Resumen de tu actividad y asignaciones recientes.
            </p>
          </div>
          <Link :href="route('opportunities.index')" class="btn btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Nueva cotización
          </Link>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
          <!-- Total -->
          <div class="bg-[var(--bg-card)] border border-[var(--border)] rounded-[14px] p-4 shadow-[0_1px_3px_rgba(0,0,0,.07)]">
            <div class="text-[27px] font-bold tracking-tight leading-none" style="color: var(--text-1);">
              {{ stats.total_assignments }}
            </div>
            <div class="text-xs mt-1.5" style="color: var(--text-3);">Total asignaciones</div>
          </div>

          <!-- Activas -->
          <div class="bg-[var(--bg-card)] border border-[var(--border)] rounded-[14px] p-4 shadow-[0_1px_3px_rgba(0,0,0,.07)]">
            <div class="text-[27px] font-bold tracking-tight leading-none" style="color: #1d4ed8;">
              {{ stats.active }}
            </div>
            <div class="text-xs mt-1.5" style="color: var(--text-3);">En curso</div>
          </div>

          <!-- Resueltas -->
          <div class="bg-[var(--bg-card)] border border-[var(--border)] rounded-[14px] p-4 shadow-[0_1px_3px_rgba(0,0,0,.07)]">
            <div class="text-[27px] font-bold tracking-tight leading-none" style="color: #15803d;">
              {{ stats.resolved }}
            </div>
            <div class="text-xs mt-1.5" style="color: var(--text-3);">Completadas</div>
          </div>

          <!-- Tasa -->
          <div class="bg-[var(--bg-card)] border border-[var(--border)] rounded-[14px] p-4 shadow-[0_1px_3px_rgba(0,0,0,.07)]">
            <div class="text-[27px] font-bold tracking-tight leading-none" style="color: var(--text-1);">
              {{ stats.acceptance_rate }}%
            </div>
            <div class="text-xs mt-1.5" style="color: var(--text-3);">Tasa de aceptación</div>
          </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-[var(--bg-card)] border border-[var(--border)] rounded-[14px] overflow-hidden shadow-[0_1px_3px_rgba(0,0,0,.07)]">
          <div class="px-5 py-4 border-b border-[var(--border)] flex items-center justify-between">
            <h2 class="text-[11px] font-semibold uppercase tracking-wider" style="color: var(--text-3);">
              Actividad reciente
            </h2>
            <Link :href="route('opportunities.index')" class="text-xs font-medium hover:underline" style="color: var(--accent-600);">
              Ver todas
            </Link>
          </div>

          <div v-if="recent.length === 0" class="p-8 text-center">
            <div class="w-12 h-12 rounded-full mx-auto mb-3 flex items-center justify-center" style="background: var(--bg-raised);">
              <svg class="w-5 h-5" style="color: var(--text-3);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <p class="text-sm font-medium" style="color: var(--text-2);">Sin actividad reciente</p>
          </div>

          <div v-else class="divide-y divide-[var(--border-sub)]">
            <Link
              v-for="a in recent"
              :key="a.id"
              :href="route('opportunity.show', a.id)"
              class="flex items-center gap-4 px-5 py-3 transition-colors hover:bg-[var(--border-sub)] group"
            >
              <!-- Icon/Avatar placeholder -->
              <div class="w-10 h-10 rounded-[10px] flex items-center justify-center flex-shrink-0"
                   style="background: var(--accent-100); color: var(--accent-600);">
                 <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                 </svg>
              </div>

              <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold truncate" style="color: var(--text-1);">
                  {{ a.opportunity.risk_snapshot.marca }} {{ a.opportunity.risk_snapshot.modelo }}
                </p>
                <p class="text-xs truncate mt-0.5" style="color: var(--text-3);">
                  {{ a.opportunity.coverage_preference.preference }} · {{ formatDate(a.assigned_at) }}
                </p>
              </div>

              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold" :style="statusStyle(a.status)">
                {{ statusLabel(a.status) }}
              </span>

              <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" style="color: var(--text-3);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </Link>
          </div>
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>

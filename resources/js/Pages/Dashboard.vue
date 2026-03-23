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

const statusMap: Record<string, { label: string; cls: string }> = {
  active:    { label: 'Activa',    cls: 'badge-blue'    },
  resolved:  { label: 'Resuelta', cls: 'badge-ok'      },
  expired:   { label: 'Expirada', cls: 'badge-danger'  },
  cancelled: { label: 'Cancelada',cls: 'badge-gray'    },
};
</script>

<template>
  <Head title="Dashboard" />

  <AuthenticatedLayout>
    <template #header>
      <h1 class="text-lg font-bold tracking-tight" style="color: var(--text-1);">Dashboard</h1>
    </template>

    <div class="p-6 space-y-6">

      <!-- Hero bienvenida -->
      <div class="relative overflow-hidden rounded-2xl p-8 text-white"
        style="background: linear-gradient(135deg, #059669 0%, #0284c7 100%);">
        <div class="relative z-10">
          <p class="text-sm font-medium text-emerald-100 mb-1">Bienvenido de vuelta</p>
          <h2 class="text-3xl font-black mb-3">{{ $page.props.auth.user.name }}</h2>
          <p class="text-emerald-100 text-sm max-w-md leading-relaxed">
            Revisá tus oportunidades activas y completá las cotizaciones pendientes a tiempo.
          </p>
        </div>
        <div class="absolute -right-16 -top-16 w-64 h-64 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -right-8 -bottom-8 w-40 h-40 bg-white/5 rounded-full blur-2xl pointer-events-none"></div>
      </div>

      <!-- Stats -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="card p-5 space-y-1">
          <p class="text-[11px] font-semibold uppercase tracking-widest" style="color: var(--text-3);">Total</p>
          <p class="text-2xl font-black" style="color: var(--text-1);">{{ stats.total_assignments }}</p>
          <p class="text-xs" style="color: var(--text-3);">asignaciones</p>
        </div>
        <div class="card p-5 space-y-1">
          <p class="text-[11px] font-semibold uppercase tracking-widest" style="color: var(--text-3);">Activas</p>
          <p class="text-2xl font-black text-emerald-500">{{ stats.active }}</p>
          <p class="text-xs" style="color: var(--text-3);">en curso</p>
        </div>
        <div class="card p-5 space-y-1">
          <p class="text-[11px] font-semibold uppercase tracking-widest" style="color: var(--text-3);">Resueltas</p>
          <p class="text-2xl font-black text-blue-500">{{ stats.resolved }}</p>
          <p class="text-xs" style="color: var(--text-3);">completadas</p>
        </div>
        <div class="card p-5 space-y-1">
          <p class="text-[11px] font-semibold uppercase tracking-widest" style="color: var(--text-3);">Tasa</p>
          <p class="text-2xl font-black text-emerald-500">{{ stats.acceptance_rate }}%</p>
          <p class="text-xs" style="color: var(--text-3);">aceptación</p>
        </div>
      </div>

      <!-- Actividad reciente -->
      <div class="card overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4" style="border-bottom: 1px solid var(--border);">
          <h3 class="text-sm font-bold uppercase tracking-widest" style="color: var(--text-2);">Actividad reciente</h3>
          <Link :href="route('opportunities.index')" class="text-xs font-semibold text-emerald-500 hover:text-emerald-600 transition-colors">
            Ver todas →
          </Link>
        </div>

        <div v-if="recent.length === 0" class="px-6 py-12 text-center">
          <div class="w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-3" style="background: var(--bg-raised);">
            <svg class="w-6 h-6" style="color: var(--text-3);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
            </svg>
          </div>
          <p class="text-sm" style="color: var(--text-3);">No hay asignaciones recientes</p>
        </div>

        <div v-else class="divide-y" style="border-color: var(--border-sub);">
          <div
            v-for="a in recent"
            :key="a.id"
            class="flex items-center gap-4 px-6 py-4 transition-colors hover:opacity-90"
            style="background: var(--bg-card);"
          >
            <div class="w-9 h-9 rounded-[10px] flex items-center justify-center flex-shrink-0 bg-emerald-500/10">
              <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10" />
              </svg>
            </div>
            <div class="flex-1 min-w-0">
              <p class="text-sm font-semibold truncate" style="color: var(--text-1);">
                {{ a.opportunity.risk_snapshot.marca }} {{ a.opportunity.risk_snapshot.modelo }}
                <span class="font-normal" style="color: var(--text-3);">{{ a.opportunity.risk_snapshot.year }}</span>
              </p>
              <p class="text-xs" style="color: var(--text-3);">
                {{ a.opportunity.coverage_preference.preference }} · Asignada {{ formatDate(a.assigned_at) }}
              </p>
            </div>
            <span :class="['badge', statusMap[a.status]?.cls ?? 'badge-gray']">
              {{ statusMap[a.status]?.label ?? a.status }}
            </span>
            <Link
              :href="route('opportunity.show', a.id)"
              class="flex-shrink-0 w-7 h-7 rounded-[8px] flex items-center justify-center transition-colors"
              style="color: var(--text-3);"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </Link>
          </div>
        </div>
      </div>

    </div>
  </AuthenticatedLayout>
</template>

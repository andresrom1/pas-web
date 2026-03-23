<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import InputLabel from '@/Components/InputLabel.vue';

interface Opportunity {
  id: number;
  status: string;
  expires_at: string;
  assignment_count: number;
  risk_snapshot: { marca: string; modelo: string; year: number; combustible: string } | null;
  coverage_preference: { preference: string } | null;
  assignments: Array<{ id: number; status: string; assigned_at: string; pas?: { name: string; email: string } }>;
  rejections: any[];
  created_at: string;
}

const props = defineProps<{
  opportunities: { data: Opportunity[]; links: any[]; meta: any };
}>();

const showModal   = ref(false);
const showPasModal = ref<number | null>(null);
const editingId   = ref<number | null>(null);
const actionType  = ref<'expires_at' | 'status' | 'dispatch' | null>(null);

const expiresAtForm = useForm({ expires_at: '' });
const statusForm    = useForm({ status: '' });
const dispatchForm  = useForm({ tier: '1' });

const selectedOpportunity = computed(() =>
  props.opportunities.data.find(o => o.id === (editingId.value ?? showPasModal.value)) ?? null
);

const openModal = (o: Opportunity, type: 'expires_at' | 'status' | 'dispatch') => {
  editingId.value = o.id;
  actionType.value = type;
  if (type === 'expires_at') {
    const d = new Date(o.expires_at);
    const pad = (n: number) => String(n).padStart(2, '0');
    expiresAtForm.expires_at = `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
  } else if (type === 'status') {
    statusForm.status = o.status;
  }
  showModal.value = true;
};

const closeModal = () => {
  showModal.value = false;
  editingId.value = null;
  actionType.value = null;
  expiresAtForm.reset(); statusForm.reset(); dispatchForm.reset();
};

const updateExpiresAt = () => {
  if (!selectedOpportunity.value) return;
  expiresAtForm.put(route('admin.opportunities.update-expires-at', selectedOpportunity.value.id), { onSuccess: closeModal });
};

const updateStatus = () => {
  if (!selectedOpportunity.value) return;
  statusForm.put(route('admin.opportunities.update-status', selectedOpportunity.value.id), { onSuccess: closeModal });
};

const dispatchOpportunity = (immediate = false) => {
  if (!selectedOpportunity.value) return;
  dispatchForm.post(
    route(immediate ? 'admin.opportunities.dispatch-now' : 'admin.opportunities.dispatch', selectedOpportunity.value.id),
    { onSuccess: closeModal }
  );
};

const statusMap: Record<string, { label: string; cls: string }> = {
  pending:  { label: 'Pendiente', cls: 'badge-pending' },
  assigned: { label: 'Asignada',  cls: 'badge-blue'   },
  resolved: { label: 'Resuelta', cls: 'badge-ok'      },
  expired:  { label: 'Expirada', cls: 'badge-danger'  },
  no_pas:   { label: 'Sin PAS',  cls: 'badge-gray'    },
};

const assignStatusMap: Record<string, string> = {
  active:    'badge-blue',
  resolved:  'badge-ok',
  expired:   'badge-danger',
  cancelled: 'badge-gray',
};

const isExpired = (o: Opportunity) => new Date(o.expires_at) <= new Date();

const formatDate = (d: string) =>
  new Date(d).toLocaleString('es-AR', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' });

const timeLeft = (expiresAt: string) => {
  const diff = new Date(expiresAt).getTime() - Date.now();
  if (diff <= 0) return null;
  const h = Math.floor(diff / 3_600_000);
  const m = Math.floor((diff % 3_600_000) / 60_000);
  return h > 0 ? `${h}h ${m}m` : `${m}m`;
};

const counts = computed(() => ({
  pending:  props.opportunities.data.filter(o => o.status === 'pending').length,
  assigned: props.opportunities.data.filter(o => o.status === 'assigned').length,
  resolved: props.opportunities.data.filter(o => o.status === 'resolved').length,
  expired:  props.opportunities.data.filter(o => isExpired(o)).length,
}));
</script>

<template>
  <Head title="Administrar Oportunidades" />

  <AuthenticatedLayout>
    <template #header>
      <h1 class="text-lg font-bold tracking-tight" style="color: var(--text-1);">Administrar Oportunidades</h1>
    </template>

    <div class="p-6 space-y-6">

      <!-- Stats -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="card p-4 flex items-center gap-3">
          <div class="w-9 h-9 rounded-[10px] flex-shrink-0 flex items-center justify-center" style="background: var(--badge-pending-bg);">
            <svg class="w-4 h-4" :style="`color: var(--badge-pending-txt)`" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
          </div>
          <div>
            <p class="text-[10px] font-semibold uppercase tracking-widest" style="color: var(--text-3);">Pendientes</p>
            <p class="text-xl font-black" style="color: var(--badge-pending-txt);">{{ counts.pending }}</p>
          </div>
        </div>
        <div class="card p-4 flex items-center gap-3">
          <div class="w-9 h-9 rounded-[10px] flex-shrink-0 flex items-center justify-center" style="background: var(--badge-blue-bg);">
            <svg class="w-4 h-4" :style="`color: var(--badge-blue-txt)`" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
          </div>
          <div>
            <p class="text-[10px] font-semibold uppercase tracking-widest" style="color: var(--text-3);">Asignadas</p>
            <p class="text-xl font-black" style="color: var(--badge-blue-txt);">{{ counts.assigned }}</p>
          </div>
        </div>
        <div class="card p-4 flex items-center gap-3">
          <div class="w-9 h-9 rounded-[10px] flex-shrink-0 flex items-center justify-center" style="background: var(--badge-ok-bg);">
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
          <div class="w-9 h-9 rounded-[10px] flex-shrink-0 flex items-center justify-center" style="background: var(--badge-danger-bg);">
            <svg class="w-4 h-4" :style="`color: var(--badge-danger-txt)`" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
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
          <h3 class="text-sm font-bold uppercase tracking-widest" style="color: var(--text-2);">Todas las oportunidades</h3>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-left">
            <thead style="background: var(--bg-raised); border-bottom: 1px solid var(--border);">
              <tr>
                <th class="px-6 py-3 text-[10px] font-bold uppercase tracking-widest" style="color: var(--text-3);">#</th>
                <th class="px-6 py-3 text-[10px] font-bold uppercase tracking-widest" style="color: var(--text-3);">Vehículo</th>
                <th class="px-6 py-3 text-[10px] font-bold uppercase tracking-widest" style="color: var(--text-3);">PAS</th>
                <th class="px-6 py-3 text-[10px] font-bold uppercase tracking-widest" style="color: var(--text-3);">Estado</th>
                <th class="px-6 py-3 text-[10px] font-bold uppercase tracking-widest" style="color: var(--text-3);">Expira</th>
                <th class="px-6 py-3 text-[10px] font-bold uppercase tracking-widest" style="color: var(--text-3);">Creada</th>
                <th class="px-6 py-3 text-[10px] font-bold uppercase tracking-widest" style="color: var(--text-3);">Acciones</th>
              </tr>
            </thead>
            <tbody class="divide-y" style="border-color: var(--border-sub);">
              <tr
                v-for="o in opportunities.data"
                :key="o.id"
                class="transition-colors"
                style="background: var(--bg-card);"
                @mouseenter="(e) => (e.currentTarget as HTMLElement).style.background = 'var(--bg-raised)'"
                @mouseleave="(e) => (e.currentTarget as HTMLElement).style.background = 'var(--bg-card)'"
              >
                <td class="px-6 py-4 text-sm font-bold" style="color: var(--text-3);">#{{ o.id }}</td>
                <td class="px-6 py-4">
                  <p class="text-sm font-semibold" style="color: var(--text-1);">
                    {{ o.risk_snapshot ? `${o.risk_snapshot.marca} ${o.risk_snapshot.modelo}` : 'Sin datos' }}
                  </p>
                  <p v-if="o.risk_snapshot" class="text-xs" style="color: var(--text-3);">
                    {{ o.risk_snapshot.year }} · {{ o.risk_snapshot.combustible }}
                  </p>
                </td>
                <td class="px-6 py-4">
                  <div v-if="o.assignments.length > 0" class="flex items-center gap-2">
                    <span class="badge badge-ok">{{ o.assignments.length }} PAS</span>
                    <button @click="showPasModal = o.id" class="text-xs font-semibold text-emerald-500 hover:text-emerald-600">Ver</button>
                  </div>
                  <span v-else class="text-sm" style="color: var(--text-3);">—</span>
                </td>
                <td class="px-6 py-4">
                  <span :class="['badge', statusMap[o.status]?.cls ?? 'badge-gray']">
                    {{ statusMap[o.status]?.label ?? o.status }}
                  </span>
                </td>
                <td class="px-6 py-4">
                  <p class="text-sm" style="color: var(--text-2);">{{ formatDate(o.expires_at) }}</p>
                  <p v-if="!isExpired(o)" class="text-xs font-semibold text-emerald-500">{{ timeLeft(o.expires_at) }}</p>
                  <p v-else class="text-xs font-semibold" style="color: var(--badge-danger-txt);">Expirada</p>
                </td>
                <td class="px-6 py-4 text-sm" style="color: var(--text-3);">{{ formatDate(o.created_at) }}</td>
                <td class="px-6 py-4">
                  <div class="flex items-center gap-1.5">
                    <button
                      v-if="o.status === 'pending' && !isExpired(o)"
                      @click="openModal(o, 'dispatch')"
                      title="Despachar"
                      class="w-7 h-7 rounded-[6px] flex items-center justify-center text-xs transition-colors text-white"
                      style="background: #10b981;"
                      @mouseenter="(e) => (e.currentTarget as HTMLElement).style.background = '#059669'"
                      @mouseleave="(e) => (e.currentTarget as HTMLElement).style.background = '#10b981'"
                    >📡</button>
                    <button
                      @click="openModal(o, 'expires_at')"
                      title="Editar expiración"
                      class="w-7 h-7 rounded-[6px] flex items-center justify-center text-xs transition-colors text-white"
                      style="background: #3b82f6;"
                      @mouseenter="(e) => (e.currentTarget as HTMLElement).style.background = '#2563eb'"
                      @mouseleave="(e) => (e.currentTarget as HTMLElement).style.background = '#3b82f6'"
                    >🕐</button>
                    <button
                      @click="openModal(o, 'status')"
                      title="Cambiar estado"
                      class="w-7 h-7 rounded-[6px] flex items-center justify-center text-xs transition-colors text-white"
                      style="background: #8b5cf6;"
                      @mouseenter="(e) => (e.currentTarget as HTMLElement).style.background = '#7c3aed'"
                      @mouseleave="(e) => (e.currentTarget as HTMLElement).style.background = '#8b5cf6'"
                    >✏️</button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Paginación -->
        <div v-if="opportunities.links?.length > 3" class="flex justify-center gap-1 px-6 py-4" style="border-top: 1px solid var(--border);">
          <template v-for="link in opportunities.links" :key="link.label">
            <Link v-if="link.url" :href="link.url"
              class="px-3 py-1.5 rounded-[8px] text-xs font-semibold transition-colors"
              :style="link.active ? 'background: var(--accent); color: #fff;' : 'background: var(--bg-raised); color: var(--text-2);'"
              v-html="link.label"
            />
            <span v-else class="px-3 py-1.5 rounded-[8px] text-xs opacity-40 cursor-not-allowed"
              style="background: var(--bg-raised); color: var(--text-3);" v-html="link.label" />
          </template>
        </div>
      </div>
    </div>

    <!-- Modal acciones -->
    <Modal :show="showModal" @close="closeModal">
      <div class="p-6 space-y-5">

        <!-- Expiración -->
        <template v-if="actionType === 'expires_at'">
          <h3 class="text-base font-bold" style="color: var(--text-1);">Editar expiración — #{{ selectedOpportunity?.id }}</h3>
          <div>
            <InputLabel for="expires_at" value="Nueva fecha/hora" />
            <input id="expires_at" v-model="expiresAtForm.expires_at" type="datetime-local"
              class="mt-1 field" />
            <p v-if="expiresAtForm.errors.expires_at" class="mt-1 text-xs text-red-500">{{ expiresAtForm.errors.expires_at }}</p>
          </div>
          <div class="flex gap-2 justify-end">
            <button @click="closeModal" class="px-4 py-2 text-sm rounded-[10px] font-medium transition-colors" style="background: var(--bg-raised); color: var(--text-2);">Cancelar</button>
            <button @click="updateExpiresAt" :disabled="expiresAtForm.processing" class="btn btn-primary">{{ expiresAtForm.processing ? 'Guardando...' : 'Guardar' }}</button>
          </div>
        </template>

        <!-- Estado -->
        <template v-else-if="actionType === 'status'">
          <h3 class="text-base font-bold" style="color: var(--text-1);">Cambiar estado — #{{ selectedOpportunity?.id }}</h3>
          <div>
            <InputLabel for="status" value="Nuevo estado" />
            <select id="status" v-model="statusForm.status" class="mt-1 field">
              <option value="pending">Pendiente</option>
              <option value="assigned">Asignada</option>
              <option value="resolved">Resuelta</option>
              <option value="expired">Expirada</option>
              <option value="no_pas">Sin PAS</option>
            </select>
            <p v-if="statusForm.errors.status" class="mt-1 text-xs text-red-500">{{ statusForm.errors.status }}</p>
          </div>
          <div class="flex gap-2 justify-end">
            <button @click="closeModal" class="px-4 py-2 text-sm rounded-[10px] font-medium transition-colors" style="background: var(--bg-raised); color: var(--text-2);">Cancelar</button>
            <button @click="updateStatus" :disabled="statusForm.processing" class="btn btn-primary">{{ statusForm.processing ? 'Guardando...' : 'Guardar' }}</button>
          </div>
        </template>

        <!-- Despachar -->
        <template v-else-if="actionType === 'dispatch'">
          <h3 class="text-base font-bold" style="color: var(--text-1);">Despachar oportunidad — #{{ selectedOpportunity?.id }}</h3>
          <div>
            <InputLabel for="tier" value="Tier de rating" />
            <select id="tier" v-model="dispatchForm.tier" class="mt-1 field">
              <option value="1">Tier 1 — Rating ≥ 80</option>
              <option value="2">Tier 2 — Rating ≥ 60</option>
              <option value="3">Tier 3 — Rating ≥ 0</option>
            </select>
            <p class="mt-1 text-xs" style="color: var(--text-3);">Se despachará a todos los PAS que cumplan el rating mínimo.</p>
          </div>
          <div class="flex gap-2 justify-end">
            <button @click="closeModal" class="px-4 py-2 text-sm rounded-[10px] font-medium" style="background: var(--bg-raised); color: var(--text-2);">Cancelar</button>
            <button @click="dispatchOpportunity(false)" :disabled="dispatchForm.processing" class="px-4 py-2 text-sm rounded-[10px] font-medium text-white transition-colors" style="background: #3b82f6;">Cola</button>
            <button @click="dispatchOpportunity(true)"  :disabled="dispatchForm.processing" class="btn btn-primary">{{ dispatchForm.processing ? 'Despachando...' : 'Ahora' }}</button>
          </div>
        </template>

      </div>
    </Modal>

    <!-- Modal PAS asignados -->
    <Modal :show="showPasModal !== null" @close="showPasModal = null">
      <div class="p-6 space-y-4">
        <h3 class="text-base font-bold" style="color: var(--text-1);">PAS asignados — #{{ showPasModal }}</h3>
        <div class="space-y-2">
          <div
            v-for="a in selectedOpportunity?.assignments ?? []"
            :key="a.id"
            class="flex items-center justify-between p-3 rounded-[10px]"
            style="background: var(--bg-raised); border: 1px solid var(--border);"
          >
            <div>
              <p class="text-sm font-semibold" style="color: var(--text-1);">{{ a.pas?.name }}</p>
              <p class="text-xs" style="color: var(--text-3);">{{ a.pas?.email }}</p>
            </div>
            <span :class="['badge', assignStatusMap[a.status] ?? 'badge-gray']">{{ a.status }}</span>
          </div>
        </div>
        <div class="flex justify-end">
          <button @click="showPasModal = null" class="px-4 py-2 text-sm rounded-[10px] font-medium" style="background: var(--bg-raised); color: var(--text-2);">Cerrar</button>
        </div>
      </div>
    </Modal>

  </AuthenticatedLayout>
</template>

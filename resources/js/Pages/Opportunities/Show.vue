<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps<{
  assignment: {
    id: number;
    expires_at: string;
    risk_snapshot: any;
    coverage_preference: any;
  };
}>();

const form = useForm({ quotations: [] as any[] });
const uploadedPdfs = ref<File[]>([]);
const uploading    = ref(false);
const dragOver     = ref(false);
const timeLeft     = ref('');
let timer: any     = null;

const updateTimer = () => {
  const diff = new Date(props.assignment.expires_at).getTime() - Date.now();
  if (diff <= 0) { timeLeft.value = 'Expirado'; clearInterval(timer); return; }
  const m = Math.floor((diff % 3_600_000) / 60_000);
  const s = Math.floor((diff % 60_000) / 1_000);
  timeLeft.value = `${m}:${s < 10 ? '0' : ''}${s}`;
};

onMounted(() => { updateTimer(); timer = setInterval(updateTimer, 1000); });
onUnmounted(() => { if (timer) clearInterval(timer); });

const handleDrop = async (e: DragEvent) => {
  dragOver.value = false;
  const files = Array.from(e.dataTransfer?.files || []).filter(f => f.type === 'application/pdf');
  if (files.length + uploadedPdfs.value.length > 3) return alert('Máximo 3 PDFs');
  for (const file of files) await uploadPdf(file);
};

const handleFileSelect = async (e: Event) => {
  const files = Array.from((e.target as HTMLInputElement).files || []);
  for (const file of files) await uploadPdf(file);
};

const uploadPdf = async (file: File) => {
  if (uploadedPdfs.value.length >= 3) return alert('Máximo 3 PDFs');
  uploading.value = true;
  const fd = new FormData();
  fd.append('pdf', file);
  try {
    const res = await window.axios.post(route('opportunity.upload-pdf', props.assignment.id), fd, {
      headers: { 'Content-Type': 'multipart/form-data', 'Accept': 'application/json' },
    });
    if (res.data.success) {
      uploadedPdfs.value.push(file);
      form.quotations.push(res.data.data);
    } else {
      alert('Error al parsear PDF: ' + (res.data.error ?? 'Error desconocido'));
    }
  } catch (err: any) {
    const msg = err.response?.data?.error ?? err.response?.data?.message ?? err.message ?? 'Error al subir PDF';
    alert(err.response?.status === 419 ? 'Sesión expirada. Recargá la página.' : msg);
  } finally {
    uploading.value = false;
  }
};

const removePdf = (i: number) => {
  uploadedPdfs.value.splice(i, 1);
  form.quotations.splice(i, 1);
};

const submit = () => form.post(route('assignments.quotations.store', props.assignment.id));

const expired = () => timeLeft.value === 'Expirado';
</script>

<template>
  <Head title="Cargar Cotizaciones" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <h1 class="text-lg font-bold tracking-tight" style="color: var(--text-1);">
          Oportunidad <span style="color: var(--accent);">#{{ assignment.id }}</span>
        </h1>
        <div
          class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-sm font-bold border-2 transition-all"
          :style="expired()
            ? 'border-color: var(--badge-danger-txt); color: var(--badge-danger-txt); background: var(--badge-danger-bg);'
            : 'border-color: var(--accent); color: var(--accent); background: var(--accent-light);'"
        >
          <span>⏱</span> {{ timeLeft }}
        </div>
      </div>
    </template>

    <div class="p-6 space-y-6">

      <!-- Datos del riesgo -->
      <div class="card p-6">
        <div class="flex items-center gap-3 mb-5">
          <div class="w-9 h-9 rounded-[10px] flex items-center justify-center flex-shrink-0" style="background: var(--accent-light);">
            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10" />
            </svg>
          </div>
          <h2 class="text-sm font-bold uppercase tracking-widest" style="color: var(--text-2);">Datos del riesgo</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div>
            <p class="text-[10px] font-semibold uppercase tracking-widest mb-1" style="color: var(--text-3);">Vehículo</p>
            <p class="font-bold text-lg" style="color: var(--text-1);">{{ assignment.risk_snapshot.marca }} {{ assignment.risk_snapshot.modelo }}</p>
            <p class="text-sm" style="color: var(--text-3);">{{ assignment.risk_snapshot.version }} ({{ assignment.risk_snapshot.year }})</p>
          </div>
          <div>
            <p class="text-[10px] font-semibold uppercase tracking-widest mb-1" style="color: var(--text-3);">Detalles</p>
            <p class="text-sm" style="color: var(--text-2);">Combustible: <span class="font-semibold" style="color: var(--text-1);">{{ assignment.risk_snapshot.combustible }}</span></p>
            <p class="text-sm" style="color: var(--text-2);">Uso: <span class="font-semibold" style="color: var(--text-1);">{{ assignment.risk_snapshot.uso }}</span></p>
            <p class="text-sm" style="color: var(--text-2);">CP: <span class="font-semibold" style="color: var(--text-1);">{{ assignment.risk_snapshot.codigo_postal }}</span></p>
          </div>
          <div>
            <p class="text-[10px] font-semibold uppercase tracking-widest mb-1" style="color: var(--text-3);">Cobertura preferida</p>
            <span class="badge badge-ok text-sm px-3 py-1">{{ assignment.coverage_preference.preference }}</span>
          </div>
        </div>
      </div>

      <!-- Upload PDFs -->
      <div class="card p-6">
        <h2 class="text-sm font-bold uppercase tracking-widest mb-4" style="color: var(--text-2);">Subir cotizaciones (2–3 PDFs)</h2>

        <div
          @drop.prevent="handleDrop"
          @dragover.prevent="dragOver = true"
          @dragleave="dragOver = false"
          class="rounded-[12px] border-2 border-dashed p-8 text-center transition-all"
          :style="dragOver
            ? 'border-color: var(--accent); background: var(--accent-light);'
            : 'border-color: var(--border);'"
        >
          <div v-if="uploading" class="flex flex-col items-center gap-3">
            <div class="w-10 h-10 rounded-full border-2 border-emerald-500 border-t-transparent animate-spin"></div>
            <p class="text-sm text-emerald-500 font-medium">Procesando PDF con IA...</p>
          </div>
          <div v-else>
            <div class="w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-3" style="background: var(--bg-raised);">
              <svg class="w-6 h-6" style="color: var(--text-3);" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
              </svg>
            </div>
            <p class="text-sm" style="color: var(--text-2);">
              Arrastrá PDFs aquí o
              <label class="font-semibold cursor-pointer text-emerald-500 hover:text-emerald-600">
                seleccioná archivos
                <input type="file" accept="application/pdf" multiple @change="handleFileSelect" class="hidden" :disabled="uploadedPdfs.length >= 3" />
              </label>
            </p>
            <p class="text-xs mt-1" style="color: var(--text-3);">Máximo 3 PDFs · 10MB cada uno</p>
          </div>
        </div>
      </div>

      <!-- Formularios por PDF -->
      <div v-if="form.quotations.length > 0" class="space-y-4">
        <div class="rounded-[10px] px-4 py-3 text-sm font-medium" style="background: var(--badge-ok-bg); color: var(--badge-ok-txt);">
          ✅ PDFs procesados. Revisá y corregí la información antes de enviar.
        </div>

        <form @submit.prevent="submit" class="space-y-4">
          <div v-for="(q, i) in form.quotations" :key="i" class="card p-6 relative">

            <button type="button" @click="removePdf(i)"
              class="absolute top-4 right-4 w-7 h-7 rounded-[8px] flex items-center justify-center transition-colors"
              style="color: var(--text-3);"
              @mouseenter="(e) => (e.currentTarget as HTMLElement).style.color = 'var(--badge-danger-txt)'"
              @mouseleave="(e) => (e.currentTarget as HTMLElement).style.color = 'var(--text-3)'"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
              </svg>
            </button>

            <div class="flex items-center gap-3 mb-5">
              <div class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-black text-white" style="background: var(--accent);">{{ i + 1 }}</div>
              <div>
                <p class="text-sm font-semibold" style="color: var(--text-1);">{{ uploadedPdfs[i]?.name }}</p>
                <p class="text-xs text-emerald-500">Confianza: {{ ((q.confidence_score ?? 0) * 100).toFixed(0) }}%</p>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
              <div>
                <label :for="`company-${i}`" class="block text-[10px] font-semibold uppercase tracking-widest mb-1" style="color: var(--text-3);">Compañía *</label>
                <input :id="`company-${i}`" v-model="q.company" type="text" class="field" required />
              </div>
              <div>
                <label :for="`coverage-${i}`" class="block text-[10px] font-semibold uppercase tracking-widest mb-1" style="color: var(--text-3);">Tipo de cobertura *</label>
                <input :id="`coverage-${i}`" v-model="q.coverage_type" type="text" class="field" required />
              </div>
              <div>
                <label :for="`grade-${i}`" class="block text-[10px] font-semibold uppercase tracking-widest mb-1" style="color: var(--text-3);">Grado normalizado</label>
                <select :id="`grade-${i}`" v-model="q.normalized_grade" class="field">
                  <option value="liability">Responsabilidad Civil</option>
                  <option value="basic">Básico</option>
                  <option value="third_party_complete">Terceros Completo</option>
                  <option value="all_risk">Todo Riesgo</option>
                </select>
              </div>
              <div>
                <label :for="`monthly-${i}`" class="block text-[10px] font-semibold uppercase tracking-widest mb-1" style="color: var(--text-3);">Precio mensual *</label>
                <div class="relative">
                  <span class="absolute inset-y-0 left-3 flex items-center text-sm" style="color: var(--text-3);">$</span>
                  <input :id="`monthly-${i}`" v-model="q.monthly_price" type="number" step="0.01" class="field pl-7" required />
                </div>
              </div>
              <div>
                <label :for="`annual-${i}`" class="block text-[10px] font-semibold uppercase tracking-widest mb-1" style="color: var(--text-3);">Precio anual</label>
                <div class="relative">
                  <span class="absolute inset-y-0 left-3 flex items-center text-sm" style="color: var(--text-3);">$</span>
                  <input :id="`annual-${i}`" v-model="q.annual_price" type="number" step="0.01" class="field pl-7" />
                </div>
              </div>
              <div>
                <label :for="`titulo-${i}`" class="block text-[10px] font-semibold uppercase tracking-widest mb-1" style="color: var(--text-3);">Título / Código</label>
                <input :id="`titulo-${i}`" v-model="q.titulo" type="text" class="field" />
              </div>
            </div>
          </div>

          <div v-if="form.quotations.length >= 2" class="flex justify-end">
            <button type="submit" :disabled="form.processing" class="btn btn-primary px-6 py-2.5">
              {{ form.processing ? 'Enviando...' : 'Enviar cotizaciones 🚀' }}
            </button>
          </div>
          <p v-else class="text-center text-sm" style="color: var(--text-3);">
            💡 Necesitás al menos 2 cotizaciones para enviar
          </p>
        </form>
      </div>

    </div>
  </AuthenticatedLayout>
</template>

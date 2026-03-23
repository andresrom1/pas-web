<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps<{
    status: string;
    opportunity: any;
}>();

const statusData = {
    resolved: {
        title: '¡Oportunidad Completada!',
        message: 'Las cotizaciones han sido enviadas exitosamente al cliente. ¡Gran trabajo!',
        icon: '✅',
        color: 'text-emerald-500',
        bg: 'bg-emerald-100 dark:bg-emerald-900/20',
        border: 'border-emerald-500/30'
    },
    expired: {
        title: 'Oportunidad Expirada',
        message: 'El tiempo para cargar las cotizaciones ha finalizado. La oportunidad ha sido re-asignada o cancelada.',
        icon: '⏱️',
        color: 'text-amber-500',
        bg: 'bg-amber-100 dark:bg-amber-900/20',
        border: 'border-amber-500/30'
    },
    cancelled: {
        title: 'Oportunidad Cancelada',
        message: 'Esta oportunidad ya no está disponible por motivos administrativos.',
        icon: '❌',
        color: 'text-red-500',
        bg: 'bg-red-100 dark:bg-red-900/20',
        border: 'border-red-500/30'
    }
};

const currentStatus = statusData[props.status as keyof typeof statusData] || {
    title: 'Estado Desconocido',
    message: 'No pudimos determinar el estado de esta oportunidad.',
    icon: '❓',
    color: 'text-gray-500',
    bg: 'bg-gray-100 dark:bg-gray-900/20',
    border: 'border-gray-500/30'
};
</script>

<template>
    <Head :title="currentStatus.title" />

    <AuthenticatedLayout>
        <div class="min-h-[calc(100vh-64px)] flex items-center justify-center p-6">
            <div class="max-w-md w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 shadow-2xl rounded-3xl overflow-hidden p-8 text-center space-y-6">
                
                <div :class="['w-24 h-24 mx_auto flex items-center justify-center text-5xl rounded-full mb-4 mx-auto', currentStatus.bg, currentStatus.border, 'border-2']">
                    {{ currentStatus.icon }}
                </div>

                <h2 :class="['text-3xl font-bold', currentStatus.color]">
                    {{ currentStatus.title }}
                </h2>

                <p class="text-gray-600 dark:text-gray-400 text-lg leading-relaxed">
                    {{ currentStatus.message }}
                </p>

                <div class="pt-6">
                    <Link :href="route('dashboard')" class="inline-flex items-center px-8 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-2xl shadow-xl shadow-emerald-600/30 transition-all active:scale-95">
                        Volver al Dashboard
                    </Link>
                </div>
                
                <p class="text-xs text-gray-500 pt-4 font-mono uppercase tracking-widest">
                    ID Transacción: {{ opportunity.id }}
                </p>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

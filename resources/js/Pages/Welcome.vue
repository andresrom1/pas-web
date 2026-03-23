<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    canLogin?: boolean;
    canRegister?: boolean;
}>();
</script>

<template>
    <Head title="PAS Opportunities - Cotizaciones en Tiempo Real" />
    
    <div class="min-h-screen bg-[#0a0f18] text-white selection:bg-emerald-500 selection:text-white font-sans overflow-hidden relative">
        <!-- Background Orbs -->
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-emerald-600/20 rounded-full blur-[120px] animate-pulse"></div>
        <div class="absolute top-1/2 -right-24 w-80 h-80 bg-blue-600/10 rounded-full blur-[100px]"></div>

        <!-- Navigation -->
        <nav class="relative z-10 max-w-7xl mx-auto px-6 py-8 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-emerald-500 rounded-xl flex items-center justify-center shadow-[0_0_20px_rgba(16,185,129,0.4)]">
                    <span class="text-xl font-bold">P</span>
                </div>
                <span class="text-2xl font-black tracking-tighter">PAS<span class="text-emerald-500">OPPS</span></span>
            </div>
            
            <div v-if="canLogin" class="flex gap-4">
                <Link v-if="$page.props.auth.user" :href="route('dashboard')" class="px-6 py-2 bg-emerald-600 hover:bg-emerald-700 rounded-full font-bold transition-all hover:shadow-[0_0_20px_rgba(16,185,129,0.4)] active:scale-95">
                    Ir al Dashboard
                </Link>
                <template v-else>
                    <Link :href="route('login')" class="px-6 py-2 text-gray-400 hover:text-white transition-colors">
                        Ingresar
                    </Link>
                    <Link v-if="canRegister" :href="route('register')" class="px-6 py-2 bg-white text-black hover:bg-gray-200 rounded-full font-bold transition-all active:scale-95">
                        Registrarse
                    </Link>
                </template>
            </div>
        </nav>

        <!-- Hero Section -->
        <main class="relative z-10 max-w-7xl mx-auto px-6 pt-20 pb-32 grid lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-8 animate-in fade-in slide-in-from-left duration-1000">
                <div class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs font-bold uppercase tracking-widest">
                    ✨ Sistema de Matching Inteligente
                </div>
                <h1 class="text-6xl lg:text-8xl font-black leading-[1.1] tracking-tight">
                    Multiplica tus <br/>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 to-blue-500">Oportunidades</span>
                </h1>
                <p class="text-xl text-gray-400 max-w-lg leading-relaxed">
                    Conectamos el backend de chat IA con los mejores Productores Asesores de Seguros en tiempo real. Cotiza más rápido, gana más clientes.
                </p>
                <div class="flex flex-col sm:flex-row gap-6">
                    <Link :href="route('register')" class="group relative px-8 py-4 bg-emerald-600 rounded-2xl font-bold text-lg overflow-hidden transition-all hover:bg-emerald-700 hover:scale-105 active:scale-95 shadow-2xl shadow-emerald-600/20">
                        <span class="relative z-10">Comenzar Ahora</span>
                        <div class="absolute inset-0 bg-white/10 translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-500 skew-x-12"></div>
                    </Link>
                    <div class="flex items-center gap-4 text-gray-500 italic">
                        <div class="flex -space-x-3">
                            <div class="w-10 h-10 rounded-full border-2 border-[#0a0f18] bg-gray-800 flex items-center justify-center">👨‍💼</div>
                            <div class="w-10 h-10 rounded-full border-2 border-[#0a0f18] bg-gray-800 flex items-center justify-center">👩‍💼</div>
                            <div class="w-10 h-10 rounded-full border-2 border-[#0a0f18] bg-gray-800 flex items-center justify-center">👨‍💻</div>
                        </div>
                        <span>+50 PAS activos</span>
                    </div>
                </div>
            </div>

            <!-- Decorative Element -->
            <div class="relative lg:block hidden animate-in fade-in slide-in-from-right duration-1000">
                <div class="absolute inset-0 bg-emerald-500/10 rotate-6 rounded-[40px] border border-emerald-500/20"></div>
                <div class="relative bg-[#111827] border border-gray-800 p-8 rounded-[40px] shadow-2xl shadow-black/50">
                    <div class="flex justify-between items-center mb-10">
                        <div class="flex gap-2">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <div class="w-3 h-3 rounded-full bg-amber-500"></div>
                            <div class="w-3 h-3 rounded-full bg-emerald-500"></div>
                        </div>
                        <div class="px-3 py-1 bg-emerald-500/20 text-emerald-400 rounded-lg text-xs font-bold">LIVE MATCHING</div>
                    </div>
                    
                    <!-- Simulación de Card -->
                    <div class="space-y-4">
                        <div class="p-4 bg-gray-900 rounded-2xl border border-gray-800 animate-pulse">
                            <div class="flex justify-between items-center mb-2">
                                <div class="w-24 h-4 bg-gray-700 rounded"></div>
                                <div class="w-12 h-4 bg-emerald-500/40 rounded"></div>
                            </div>
                            <div class="w-full h-8 bg-gray-800 rounded mb-2"></div>
                            <div class="w-2/3 h-4 bg-gray-800 rounded"></div>
                        </div>
                        <div class="p-4 bg-emerald-600/10 rounded-2xl border border-emerald-500/40 transform -rotate-2 scale-105 shadow-xl">
                            <div class="flex justify-between items-center mb-2 text-emerald-400 font-bold text-xs uppercase">
                                <span>Nueva Oportunidad</span>
                                <span class="animate-ping">●</span>
                            </div>
                            <h4 class="text-xl font-bold mb-1">Toyota Corolla 2023</h4>
                            <p class="text-xs text-gray-400">Terceros Completo - CP 1425</p>
                            <div class="mt-4 flex gap-2">
                                <div class="flex-1 h-8 bg-emerald-600 rounded-lg flex items-center justify-center text-[10px] font-bold uppercase">Aceptar</div>
                                <div class="w-8 h-8 bg-gray-800 rounded-lg flex items-center justify-center text-xs">✖</div>
                            </div>
                        </div>
                        <div class="p-4 bg-gray-900 rounded-2xl border border-gray-800 opacity-50">
                            <div class="w-32 h-4 bg-gray-700 rounded mb-2"></div>
                            <div class="w-full h-4 bg-gray-800 rounded"></div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="relative z-10 py-10 border-t border-gray-900 text-center text-gray-600 text-sm">
            &copy; 2026 PAS Opportunities. All rights reserved.
        </footer>
    </div>
</template>

<style>
@keyframes pulse {
    0%, 100% { opacity: 0.2; }
    50% { opacity: 0.4; }
}

.animate-pulse {
    animation: pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

/* Base tailwind animate classes might need enabling if not default */
.animate-in { animation-duration: 0.5s; animation-fill-mode: both; }
.fade-in { animation-name: fadeIn; }
.slide-in-from-left { animation-name: slideInFromLeft; }
.slide-in-from-right { animation-name: slideInFromRight; }

@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
@keyframes slideInFromLeft { from { transform: translateX(-100px); } to { transform: translateX(0); } }
@keyframes slideInFromRight { from { transform: translateX(100px); } to { transform: translateX(0); } }
</style>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    canLogin?: boolean;
    canRegister?: boolean;
}>();
</script>

<template>
    <Head title="PAS Opportunities - Cotizaciones en Tiempo Real" />

    <div class="min-h-screen selection:bg-[#5b5ef6] selection:text-white font-sans overflow-hidden relative"
         style="background: var(--bg-app); color: var(--text-1);">

        <!-- Background Orbs -->
        <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full blur-[120px] animate-blob" style="background: rgba(91,94,246,0.12);"></div>
        <div class="absolute top-1/2 -right-24 w-80 h-80 rounded-full blur-[100px]" style="background: rgba(91,94,246,0.07);"></div>

        <!-- Navigation -->
        <nav class="relative z-10 max-w-7xl mx-auto px-6 py-8 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shadow-[0_0_20px_rgba(91,94,246,0.35)]" style="background:#5b5ef6;">
                    <span class="text-xl font-bold text-white">P</span>
                </div>
                <span class="text-2xl font-black tracking-tighter" style="color: var(--text-1);">
                    PAS<span style="color:#5b5ef6;">OPPS</span>
                </span>
            </div>

            <div v-if="canLogin" class="flex gap-4 items-center">
                <Link v-if="$page.props.auth.user" :href="route('dashboard')"
                      class="px-6 py-2 rounded-full font-bold transition-all active:scale-95"
                      style="background:#5b5ef6; color:#fff;">
                    Ir al Dashboard
                </Link>
                <template v-else>
                    <Link :href="route('login')"
                          class="px-5 py-2 text-sm font-medium rounded-full transition-colors"
                          style="color: var(--text-2);">
                        Ingresar
                    </Link>
                    <Link v-if="canRegister" :href="route('register')"
                          class="px-6 py-2 rounded-full font-bold transition-all active:scale-95 text-sm"
                          style="background: var(--bg-card); color: var(--text-1); border: 1px solid var(--border);">
                        Registrarse
                    </Link>
                </template>
            </div>
        </nav>

        <!-- Hero Section -->
        <main class="relative z-10 max-w-7xl mx-auto px-6 pt-5 pb-32 grid lg:grid-cols-2 gap-12 items-center">
            <div class="relative z-20 scale-95 space-y-8 animate-in fade-in slide-in-from-left duration-1000">
                <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-widest"
                     style="background: rgba(91,94,246,0.1); border: 1px solid rgba(91,94,246,0.25); color:#7375f8;">
                    ✨ Sistema de Matching Inteligente
                </div>
                <h1 class="text-6xl lg:text-8xl font-black leading-[1.1] tracking-tight" style="color: var(--text-1);">
                    Multiplica tus <br/>
                    <span class="gradient-text">Oportunidades</span>
                </h1>
                <p class="text-l max-w-lg leading-relaxed" style="color: var(--text-2);">
                    Conectamos Clientes con Productores Asesores de Seguros en tiempo real. Dá el salto tecnológico hoy, ganá más clientes.
                </p>
                <div class="flex flex-col sm:flex-row gap-6">
                    <Link :href="route('register')"
                          class="group relative px-8 py-4 rounded-2xl font-bold text-lg overflow-hidden transition-all hover:scale-105 active:scale-95 text-white"
                          style="background:#5b5ef6; box-shadow: 0 8px 32px rgba(91,94,246,0.25);">
                        <span class="relative z-10">Comenzar Ahora</span>
                        <div class="absolute inset-0 bg-white/10 translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-500 skew-x-12"></div>
                    </Link>
                    <div class="flex items-center gap-4 italic" style="color: var(--text-3);">
                        <div class="flex -space-x-3">
                            <div class="w-10 h-10 rounded-full border-2 flex items-center justify-center text-sm"
                                 style="background: var(--bg-card); border-color: var(--border);">👨‍💼</div>
                            <div class="w-10 h-10 rounded-full border-2 flex items-center justify-center text-sm"
                                 style="background: var(--bg-card); border-color: var(--border);">👩‍💼</div>
                            <div class="w-10 h-10 rounded-full border-2 flex items-center justify-center text-sm"
                                 style="background: var(--bg-card); border-color: var(--border);">👨‍💻</div>
                        </div>
                        <span>+50 PAS activos</span>
                    </div>
                </div>
            </div>

            <!-- Decorative Card Mockup -->
            <div class="relative lg:block hidden animate-in fade-in slide-in-from-right duration-1000 scale-90 origin-right">
                <div class="absolute inset-0 rotate-6 rounded-[40px]"
                     style="background: rgba(91,94,246,0.07); border: 1px solid rgba(91,94,246,0.15);"></div>
                <div class="relative p-8 rounded-[40px]"
                     style="background: var(--bg-card); border: 1px solid var(--border); box-shadow: var(--shadow-card);">
                    <div class="flex justify-between items-center mb-10">
                        <div class="flex gap-2">
                            <div class="w-3 h-3 rounded-full bg-red-500"></div>
                            <div class="w-3 h-3 rounded-full bg-amber-400"></div>
                            <div class="w-3 h-3 rounded-full" style="background:#5b5ef6;"></div>
                        </div>
                        <div class="px-3 py-1 rounded-lg text-xs font-bold" style="background:rgba(91,94,246,0.12); color:#7375f8;">LIVE MATCHING</div>
                    </div>

                    <!-- Simulación de Cards -->
                    <div class="space-y-4">
                        <!-- Skeleton card -->
                        <div class="p-4 rounded-2xl" style="background: var(--bg-raised); border: 1px solid var(--border);">
                            <div class="flex justify-between items-center mb-2">
                                <div class="w-24 h-4 rounded" style="background: var(--border);"></div>
                                <div class="w-12 h-4 rounded" style="background: rgba(91,94,246,0.25);"></div>
                            </div>
                            <div class="w-full h-8 rounded mb-2" style="background: var(--border-sub);"></div>
                            <div class="w-2/3 h-4 rounded" style="background: var(--border-sub);"></div>
                        </div>

                        <!-- Active opportunity card — gradient border wrapper -->
                        <div class="transform -rotate-2 scale-105 rounded-[18px]"
                             style="padding: 2px; background: linear-gradient(135deg, #5b5ef6, #9b9dfb, #c084fc, #f59e0b, #ef4444, #5b5ef6); background-size: 300% 300%; animation: border-flow 4s ease infinite; box-shadow: 0 0 24px rgba(91,94,246,0.45), 0 4px 16px rgba(91,94,246,0.25);">
                        <div class="p-4 rounded-[16px]" style="background-color: var(--bg-card); background-image: linear-gradient(rgba(91,94,246,0.08), rgba(91,94,246,0.08));">
                            <div class="flex justify-between items-center mb-2 text-xs font-bold uppercase" style="color:#7375f8;">
                                <span>Nueva Oportunidad</span>
                                <span class="animate-ping" style="color:#5b5ef6;">●</span>
                            </div>
                            <h4 class="text-xl font-bold mb-1" style="color: var(--text-1);">Toyota Corolla 2023</h4>
                            <p class="text-xs" style="color: var(--text-3);">Terceros Completo - CP 1425</p>
                            <div class="mt-4 flex gap-2">
                                <div class="flex-1 h-8 rounded-lg flex items-center justify-center text-[10px] font-bold uppercase text-white" style="background:#5b5ef6;">Aceptar</div>
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center text-xs" style="background: var(--border-sub); color: var(--text-3);">✖</div>
                            </div>
                        </div>

                        </div>

                        <!-- Skeleton card 2 -->
                        <div class="p-4 rounded-2xl opacity-50" style="background: var(--bg-raised); border: 1px solid var(--border);">
                            <div class="w-32 h-4 rounded mb-2" style="background: var(--border);"></div>
                            <div class="w-full h-4 rounded" style="background: var(--border-sub);"></div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="relative z-10 py-10 text-center text-sm" style="border-top: 1px solid var(--border); color: var(--text-3);">
            &copy; 2026 PAS Opportunities. All rights reserved.
        </footer>
    </div>
</template>

<style>
@keyframes blob {
    0%, 100% { opacity: 0.12; transform: scale(1); }
    50% { opacity: 0.2; transform: scale(1.08); }
}
.animate-blob { animation: blob 6s ease-in-out infinite; }
.animate-in { animation-duration: 0.6s; animation-fill-mode: both; }
.fade-in { animation-name: fadeIn; }
.slide-in-from-left { animation-name: slideInFromLeft; }
.slide-in-from-right { animation-name: slideInFromRight; }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
@keyframes slideInFromLeft { from { transform: translateX(-60px); opacity:0; } to { transform: translateX(0); opacity:1; } }
@keyframes slideInFromRight { from { transform: translateX(60px); opacity:0; } to { transform: translateX(0); opacity:1; } }

/* Gradient border animation */
@keyframes border-flow {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Gradient text */
.gradient-text {
    background: linear-gradient(135deg, #5b5ef6 0%, #9b9dfb 50%, #c084fc 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* Gradient border card — uses a pseudo-element wrapper */
.gradient-border-card {
    position: relative;
    border-radius: 16px;
}
.gradient-border-card::before {
    content: '';
    position: absolute;
    inset: -1.5px;
    border-radius: 17.5px;
    background: linear-gradient(135deg, #5b5ef6, #9b9dfb, #c084fc);
    z-index: -1;
}
.gradient-border-card::after {
    content: '';
    position: absolute;
    inset: -1.5px;
    border-radius: 17.5px;
    background: linear-gradient(135deg, #5b5ef6, #9b9dfb, #c084fc);
    filter: blur(12px);
    opacity: 0.5;
    z-index: -2;
}
</style>

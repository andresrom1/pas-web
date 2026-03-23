<template>
  <div class="h-screen flex overflow-hidden" style="background: var(--bg-app);">

    <!-- Overlay mobile -->
    <Transition name="fade">
      <div
        v-if="open && isMobile"
        class="fixed inset-0 bg-black/50 z-20 lg:hidden"
        @click="open = false"
      />
    </Transition>

    <!-- ═══════════════ SIDEBAR ═══════════════ -->
    <aside
      :class="[
        'flex flex-col flex-shrink-0 transition-all duration-[250ms] ease-in-out',
        'lg:relative lg:translate-x-0',
        'fixed top-0 left-0 h-full z-30',
        open ? 'translate-x-0 w-[220px]' : '-translate-x-full lg:translate-x-0 lg:w-14 w-[220px]',
      ]"
      :style="`background: var(--sb-bg); border-right: 1px solid var(--sb-border);`"
    >
      <!-- Logo -->
      <div class="flex items-center h-14 px-3 flex-shrink-0" :style="`border-bottom: 1px solid var(--sb-border);`">
        <div class="w-8 h-8 rounded-[8px] flex items-center justify-center flex-shrink-0 bg-emerald-500">
          <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0
                 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622
                 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
          </svg>
        </div>
        <Transition name="slide-text">
          <span v-if="open" class="ml-2.5 text-[13px] font-semibold whitespace-nowrap tracking-tight" :style="`color: var(--sb-logo-text);`">
            PAS Web
          </span>
        </Transition>
      </div>

      <!-- Navegación -->
      <nav class="flex-1 py-3 overflow-y-auto overflow-x-hidden">

        <NavGroup :label="open ? 'Principal' : ''" :open="open">
          <NavItem :open="open" :href="route('dashboard')" :active="isActive('/dashboard')" label="Dashboard">
            <template #icon>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
              </svg>
            </template>
          </NavItem>

          <NavItem :open="open" :href="route('opportunities.index')" :active="isActive('/opportunities')" label="Mis Oportunidades">
            <template #icon>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M13 10V3L4 14h7v7l9-11h-7z" />
              </svg>
            </template>
          </NavItem>
        </NavGroup>

        <NavGroup :label="open ? 'Administración' : ''" :open="open">
          <NavItem :open="open" :href="route('admin.opportunities.index')" :active="isActive('/admin/opportunities')" label="Oportunidades">
            <template #icon>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0
                     01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
            </template>
          </NavItem>

          <NavItem :open="open" :href="route('admin.pas')" :active="isActive('/admin/pas')" label="PAS">
            <template #icon>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857
                     M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857
                     m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
            </template>
          </NavItem>
        </NavGroup>

        <NavGroup :label="open ? 'Cuenta' : ''" :open="open">
          <NavItem :open="open" :href="route('profile.edit')" :active="isActive('/profile')" label="Perfil">
            <template #icon>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
            </template>
          </NavItem>
        </NavGroup>

      </nav>

      <!-- Footer -->
      <div class="flex-shrink-0" :style="`border-top: 1px solid var(--sb-border);`">

        <!-- User info + logout + tema — sidebar abierto -->
        <Transition name="slide-text">
          <div v-if="open" class="px-3 py-2.5 space-y-2">
            <div class="px-2.5 py-2 rounded-[8px]" style="background: var(--sb-item-hover-bg);">
              <p class="text-[12px] font-semibold truncate" style="color: var(--sb-logo-text);">{{ $page.props.auth.user.name }}</p>
              <p class="text-[11px] truncate" style="color: var(--sb-group-label);">{{ $page.props.auth.user.email }}</p>
            </div>
            <div class="flex items-center rounded-[8px] p-0.5 gap-0.5" :style="`background: var(--sb-item-hover-bg);`">
              <button
                v-for="opt in themeOptions"
                :key="opt.value"
                @click="setTheme(opt.value)"
                :title="opt.label"
                class="flex-1 flex items-center justify-center gap-1.5 h-7 rounded-[6px] text-[11px] font-medium transition-all"
                :style="currentTheme === opt.value ? 'background: #10b981; color: #ffffff;' : `background: transparent; color: var(--sb-collapse-text);`"
              >
                <svg v-if="opt.value === 'light'" class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <circle cx="12" cy="12" r="4" stroke-width="2"/>
                  <path stroke-linecap="round" stroke-width="2" d="M12 2v2M12 20v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M2 12h2M20 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
                </svg>
                <svg v-if="opt.value === 'system'" class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <rect x="2" y="3" width="20" height="14" rx="2" stroke-width="2"/>
                  <path stroke-linecap="round" stroke-width="2" d="M8 21h8M12 17v4"/>
                </svg>
                <svg v-if="opt.value === 'dark'" class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
                </svg>
                <span class="leading-none">{{ opt.label }}</span>
              </button>
            </div>
            <Link
              :href="route('logout')"
              method="post"
              as="button"
              class="w-full flex items-center gap-2 px-2.5 h-8 rounded-[8px] text-[12px] font-medium transition-all"
              style="color: var(--sb-collapse-text);"
              @mouseenter="e => { (e.currentTarget as HTMLElement).style.background = 'var(--sb-item-hover-bg)'; (e.currentTarget as HTMLElement).style.color = 'var(--sb-item-hover-text)' }"
              @mouseleave="e => { (e.currentTarget as HTMLElement).style.background = 'transparent'; (e.currentTarget as HTMLElement).style.color = 'var(--sb-collapse-text)' }"
            >
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
              </svg>
              Cerrar sesión
            </Link>
          </div>
        </Transition>

        <!-- Ícono tema — colapsado -->
        <div v-if="!open" class="flex justify-center py-2">
          <button @click="cycleTheme" class="w-8 h-8 rounded-[8px] flex items-center justify-center transition-all" :style="`color: var(--sb-collapse-text);`">
            <svg v-if="currentTheme === 'light'" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <circle cx="12" cy="12" r="4" stroke-width="2"/>
              <path stroke-linecap="round" stroke-width="2" d="M12 2v2M12 20v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M2 12h2M20 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
            </svg>
            <svg v-else-if="currentTheme === 'system'" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <rect x="2" y="3" width="20" height="14" rx="2" stroke-width="2"/>
              <path stroke-linecap="round" stroke-width="2" d="M8 21h8M12 17v4"/>
            </svg>
            <svg v-else class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
            </svg>
          </button>
        </div>

        <!-- Botón colapsar — solo desktop -->
        <div class="hidden lg:flex items-center h-11 px-3" :style="`border-top: 1px solid var(--sb-divider);`">
          <button
            @click="open = !open"
            class="w-8 h-8 rounded-[8px] flex items-center justify-center transition-all"
            :style="`color: var(--sb-collapse-text);`"
            @mouseenter="e => { (e.currentTarget as HTMLElement).style.background = 'var(--sb-collapse-hover)'; (e.currentTarget as HTMLElement).style.color = 'var(--sb-item-hover-text)' }"
            @mouseleave="e => { (e.currentTarget as HTMLElement).style.background = 'transparent'; (e.currentTarget as HTMLElement).style.color = 'var(--sb-collapse-text)' }"
            :title="open ? 'Colapsar' : 'Expandir'"
          >
            <svg class="w-3.5 h-3.5 transition-transform duration-[250ms]" :class="open ? '' : 'rotate-180'"
              fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
          </button>
          <Transition name="slide-text">
            <span v-if="open" class="ml-2 text-[11px] whitespace-nowrap" :style="`color: var(--sb-collapse-text);`">Colapsar</span>
          </Transition>
        </div>
      </div>
    </aside>

    <!-- ═══════════════ CONTENIDO ═══════════════ -->
    <div class="flex-1 flex flex-col min-w-0 h-full">

      <!-- Topbar mobile -->
      <header class="lg:hidden flex items-center h-14 px-4 flex-shrink-0"
        style="background: var(--bg-card); border-bottom: 1px solid var(--border); box-shadow: var(--shadow-card);">
        <button @click="open = !open" class="w-8 h-8 rounded-[8px] flex items-center justify-center" style="color: var(--text-2);">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
        <span class="ml-3 text-sm font-semibold" style="color: var(--text-1);">PAS Web</span>
        <button @click="cycleTheme" class="ml-auto w-8 h-8 rounded-[8px] flex items-center justify-center" style="color: var(--text-2);">
          <svg v-if="currentTheme === 'light'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="4" stroke-width="2"/>
            <path stroke-linecap="round" stroke-width="2" d="M12 2v2M12 20v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M2 12h2M20 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
          </svg>
          <svg v-else-if="currentTheme === 'system'" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <rect x="2" y="3" width="20" height="14" rx="2" stroke-width="2"/>
            <path stroke-linecap="round" stroke-width="2" d="M8 21h8M12 17v4"/>
          </svg>
          <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-width="2" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"/>
          </svg>
        </button>
      </header>

      <!-- Page Heading -->
      <div v-if="$slots.header" class="px-6 pt-6 pb-0">
        <slot name="header" />
      </div>

      <main class="flex-1 overflow-y-auto">
        <slot />
      </main>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue'
import { usePage, Link } from '@inertiajs/vue3'
import NavItem from '@/Components/Sidebar/NavItem.vue'
import NavGroup from '@/Components/Sidebar/NavGroup.vue'

const isMobile = ref(false)
const open = ref(true)

const checkMobile = () => {
  isMobile.value = window.innerWidth < 1024
  open.value = !isMobile.value
}

onMounted(() => { checkMobile(); window.addEventListener('resize', checkMobile) })
onUnmounted(() => { window.removeEventListener('resize', checkMobile) })

const page = usePage()
const isActive = (path: string) =>
  path === '/' ? page.url === '/' : page.url.startsWith(path)

type Theme = 'light' | 'dark' | 'system'
const STORAGE_KEY = 'pas-web-theme'

const themeOptions: { value: Theme; label: string }[] = [
  { value: 'light',  label: 'Claro'  },
  { value: 'system', label: 'Auto'   },
  { value: 'dark',   label: 'Oscuro' },
]

const getStoredTheme = (): Theme => (localStorage.getItem(STORAGE_KEY) as Theme) ?? 'system'
const currentTheme = ref<Theme>(getStoredTheme())

const applyTheme = (t: Theme) => {
  const html = document.documentElement
  if (t === 'system') {
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches
    html.setAttribute('data-theme', prefersDark ? 'dark' : 'light')
  } else {
    html.setAttribute('data-theme', t)
  }
}

const setTheme = (t: Theme) => {
  currentTheme.value = t
  localStorage.setItem(STORAGE_KEY, t)
  applyTheme(t)
}

const themeOrder: Theme[] = ['light', 'system', 'dark']
const cycleTheme = () => {
  const idx = themeOrder.indexOf(currentTheme.value)
  setTheme(themeOrder[(idx + 1) % themeOrder.length])
}

let mediaQuery: MediaQueryList | null = null
onMounted(() => {
  applyTheme(currentTheme.value)
  mediaQuery = window.matchMedia('(prefers-color-scheme: dark)')
  mediaQuery.addEventListener('change', () => { if (currentTheme.value === 'system') applyTheme('system') })
})
onUnmounted(() => { mediaQuery?.removeEventListener('change', () => {}) })
</script>

<style scoped>
.fade-enter-active, .fade-leave-active { transition: opacity 0.2s ease; }
.fade-enter-from, .fade-leave-to { opacity: 0; }
.slide-text-enter-active, .slide-text-leave-active { transition: opacity 0.12s ease, transform 0.12s ease; }
.slide-text-enter-from, .slide-text-leave-to { opacity: 0; transform: translateX(-4px); }
</style>

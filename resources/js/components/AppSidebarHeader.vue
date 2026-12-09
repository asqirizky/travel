<script setup lang="ts">
import { Calendar, Clock, Moon, Sun } from '@lucide/vue';
import { onMounted, onUnmounted, ref } from 'vue';
import Breadcrumbs from '@/components/Breadcrumbs.vue';
import { Button } from '@/components/ui/button';
import { SidebarTrigger } from '@/components/ui/sidebar';
import { useAppearance } from '@/composables/useAppearance';
import type { BreadcrumbItem } from '@/types';

withDefaults(
    defineProps<{
        breadcrumbs?: BreadcrumbItem[];
    }>(),
    {
        breadcrumbs: () => [],
    },
);

const { resolvedAppearance, updateAppearance } = useAppearance();

const toggleDarkMode = () => {
    updateAppearance(resolvedAppearance.value === 'dark' ? 'light' : 'dark');
};

const now = ref(new Date());
let timerId: ReturnType<typeof setInterval> | null = null;

const formattedDate = () =>
    new Intl.DateTimeFormat('id-ID', {
        weekday: 'short',
        day: '2-digit',
        month: 'short',
        year: 'numeric',
    }).format(now.value);

const formattedTime = () =>
    new Intl.DateTimeFormat('id-ID', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: false,
    })
        .format(now.value)
        .replace(/\./g, ':');

onMounted(() => {
    timerId = setInterval(() => {
        now.value = new Date();
    }, 1000);
});

onUnmounted(() => {
    if (timerId) {
        clearInterval(timerId);
    }
});
</script>

<template>
    <header
        class="sticky top-0 z-30 flex h-16 shrink-0 items-center justify-between gap-3 border-b border-slate-200/70 bg-white/85 px-4 backdrop-blur-xl transition-[height] duration-300 dark:border-slate-800/80 dark:bg-slate-950/85 sm:px-6"
        :class="[
            'group-has-data-[collapsible=icon]/sidebar-wrapper:h-14'
        ]"
    >
        <div class="flex min-w-0 items-center gap-3">
            <SidebarTrigger
                class="-ml-1 rounded-lg text-slate-500 transition-colors hover:bg-indigo-50 hover:text-indigo-600 dark:hover:bg-indigo-500/10 dark:hover:text-indigo-400"
            />

            <div class="h-5 w-px bg-slate-200 dark:bg-slate-700" />

            <div class="min-w-0 truncate">
                <template v-if="breadcrumbs && breadcrumbs.length > 0">
                    <Breadcrumbs :breadcrumbs="breadcrumbs" />
                </template>

                <span
                    v-else
                    class="text-sm font-semibold text-slate-800 dark:text-slate-100"
                >
                    Dashboard
                </span>
            </div>
        </div>

        <div class="flex shrink-0 items-center gap-2.5">
            <!-- Tanggal & Jam Real-Time -->
            <div
                class="hidden items-center gap-2.5 rounded-full border border-slate-200/80 bg-slate-50/90 px-3.5 py-1.5 text-xs font-medium text-slate-700 shadow-2xs dark:border-slate-800 dark:bg-slate-900/90 dark:text-slate-200 sm:flex"
            >
                <span class="inline-flex items-center gap-1.5">
                    <Calendar class="h-3.5 w-3.5 text-indigo-500" />
                    <span>{{ formattedDate() }}</span>
                </span>

                <span class="h-3.5 w-px bg-slate-300 dark:bg-slate-700" />

                <span class="inline-flex items-center gap-1.5 font-mono tabular-nums text-indigo-700 dark:text-indigo-300">
                    <Clock class="h-3.5 w-3.5 text-violet-500" />
                    <span>{{ formattedTime() }}</span>
                </span>
            </div>

            <!-- Tombol Toggle Dark Mode -->
            <Button
                type="button"
                variant="outline"
                size="icon"
                class="h-9 w-9 rounded-xl border-slate-200/80 bg-white text-slate-600 shadow-2xs transition-all hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300 dark:hover:border-indigo-500/40 dark:hover:bg-indigo-500/15 dark:hover:text-indigo-300"
                :aria-label="
                    resolvedAppearance === 'dark'
                        ? 'Aktifkan mode terang'
                        : 'Aktifkan mode gelap'
                "
                :title="
                    resolvedAppearance === 'dark'
                        ? 'Mode Terang'
                        : 'Mode Gelap'
                "
                @click="toggleDarkMode"
            >
                <Sun
                    v-if="resolvedAppearance === 'dark'"
                    class="h-4 w-4 text-amber-400"
                />
                <Moon
                    v-else
                    class="h-4 w-4 text-indigo-600 dark:text-indigo-400"
                />
            </Button>
        </div>
    </header>
</template>
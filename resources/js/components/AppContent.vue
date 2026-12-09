
<script setup lang="ts">
import { computed } from 'vue';
import { SidebarInset } from '@/components/ui/sidebar';
import type { AppVariant } from '@/types';

type Props = {
    variant?: AppVariant;
    class?: string;
};

const props = withDefaults(defineProps<Props>(), {
    variant: 'sidebar',
});

const className = computed(() => props.class);
</script>

<template>
    <SidebarInset
        v-if="props.variant === 'sidebar'"
        :class="[
            'min-h-svh min-w-0 flex-1',
            'bg-slate-50/80 dark:bg-slate-950',
            'text-slate-900 dark:text-slate-100',
            className,
        ]"
    >
        <slot />
    </SidebarInset>

    <main
        v-else
        :class="[
            'mx-auto flex h-full w-full max-w-7xl flex-1 flex-col gap-4',
            'rounded-2xl bg-slate-50/80 p-4 sm:p-6',
            'dark:bg-slate-950',
            className,
        ]"
    >
        <slot />
    </main>
</template>

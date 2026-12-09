<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    SidebarGroup,
    SidebarGroupLabel,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import type { NavItem } from '@/types';

withDefaults(
    defineProps<{
        label?: string;
        items: NavItem[];
    }>(),
    {
        label: 'Platform',
    },
);

const { isCurrentUrl } = useCurrentUrl();
</script>

<template>
    <SidebarGroup class="px-2 py-0">
        <SidebarGroupLabel
            class="px-3 text-[11px] font-bold uppercase tracking-[0.15em] text-slate-400"
        >
            {{ label }}
        </SidebarGroupLabel>

        <SidebarMenu class="gap-1">
            <SidebarMenuItem v-for="item in items" :key="item.title">
                <SidebarMenuButton
                    as-child
                    :is-active="isCurrentUrl(item.href)"
                    :tooltip="item.title"
                    class="h-10 rounded-lg px-3 transition-all duration-150 hover:translate-x-0.5 hover:bg-indigo-50/70 data-[active=true]:bg-indigo-50 data-[active=true]:font-semibold data-[active=true]:text-indigo-600 dark:hover:bg-indigo-500/10 dark:data-[active=true]:bg-indigo-500/15 dark:data-[active=true]:text-indigo-300"
                >
                    <Link :href="item.href" class="flex items-center gap-2.5">
                        <component
                            :is="item.icon"
                            class="h-4 w-4 shrink-0 transition-transform duration-150 group-hover:scale-110"
                        />
                        <span class="flex-1 truncate text-sm">
                            {{ item.title }}
                        </span>
                    </Link>
                </SidebarMenuButton>
            </SidebarMenuItem>
        </SidebarMenu>
    </SidebarGroup>
</template>
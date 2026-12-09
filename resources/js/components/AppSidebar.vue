
<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    // BookOpen,
    // FolderGit2,
    MapPinned,
    Package,
    ShieldCheck,
    Users,
    Sparkles,
} from '@lucide/vue';
import { computed } from 'vue';

// import AppLogo from '@/components/AppLogo.vue';
// import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';

import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';

import { dashboard as adminDashboard } from '@/routes/admin';
import { index as adminDestinationsIndex } from '@/routes/admin/destinations';
import { index as adminpackages } from '@/routes/admin/packages';
import { index as adminUsersIndex } from '@/routes/admin/users';

import type { NavItem } from '@/types';

const page = usePage();

const authUser = computed(() => page.props.auth?.user);

const isAdminOrOperator = computed(() =>
    ['admin', 'operator'].includes(
        (authUser.value?.role as string | undefined) ?? '',
    ),
);

const adminNavItems: NavItem[] = [
    {
        title: 'Dashboard Admin',
        href: adminDashboard(),
        icon: ShieldCheck,
    },
    {
        title: 'Manajemen Pengguna',
        href: adminUsersIndex(),
        icon: Users,
    },
    {
        title: 'Manajemen Wisata',
        href: adminpackages(),
        icon: Package,
    },
    {
        title: 'Manajemen Destinasi',
        href: adminDestinationsIndex(),
        icon: MapPinned,
    },
];

// const footerNavItems: NavItem[] = [
//     {
//         title: 'Repository',
//         href: 'https://github.com/laravel/vue-starter-kit',
//         icon: FolderGit2,
//     },
//     {
//         title: 'Documentation',
//         href: 'https://laravel.com/docs/starter-kits#vue',
//         icon: BookOpen,
//     },
// ];
</script>

<template>
    <Sidebar
        collapsible="icon"
        variant="inset"
        class="border-0"
        style="--sidebar-width-icon: 4.5rem;"
    >
        <!-- Brand / Logo -->
        <SidebarHeader class="px-3 pb-4 pt-5">
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton
                        size="lg"
                        as-child
                        class="h-14 rounded-xl px-2 transition-all hover:bg-indigo-50 dark:hover:bg-indigo-500/10"
                    >
                        <Link :href="adminDashboard()">
                            <div class="flex items-center gap-3">
                                <img
                                    src="/logo/logo_travel.png"
                                    alt="Logo Aplikasi"
                                    class="h-10 w-10 shrink-0 object-contain"
                                />

                                <div class="grid flex-1 text-left leading-tight">
                                    <span class="truncate text-sm font-bold tracking-tight text-slate-900 dark:text-white">
                                        Culture Trip
                                        Indonesia 
                                    </span>

                                    <!-- <span class="truncate text-xs text-slate-500 dark:text-slate-400">
                                    </span> -->
                                </div>
                            </div>
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <!-- Navigation -->
        <SidebarContent class="px-3 py-2">
            <div
                v-if="isAdminOrOperator"
                class="mb-3 flex items-center gap-2 px-3 group-data-[collapsible=icon]:hidden"
            >
                <Sparkles class="h-3.5 w-3.5 text-indigo-500" />

                <span class="text-[11px] font-bold uppercase tracking-[0.15em] text-slate-400">
                    Menu Utama
                </span>
            </div>

            <NavMain
                v-if="isAdminOrOperator"
                label="Admin"
                :items="adminNavItems"
            />
        </SidebarContent>

        <!-- Footer -->
        <SidebarFooter class="gap-3 border-t border-slate-200/70 p-3 dark:border-slate-800">
            <div class="px-2 group-data-[collapsible=icon]:hidden">
                <span class="text-[11px] font-bold uppercase tracking-[0.15em] text-slate-400">
                    Lainnya
                </span>
            </div>

            <!-- <NavFooter :items="footerNavItems" /> -->

            <div class="rounded-xl bg-indigo-50/80 p-1 dark:bg-indigo-500/10">
                <NavUser />
            </div>
        </SidebarFooter>
    </Sidebar>

    <slot />
</template>

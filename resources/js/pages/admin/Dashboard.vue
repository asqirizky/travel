<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

import {
    Activity,
    ArrowUpRight,
    BriefcaseBusiness,
    CheckCircle2,
    Clock,
    Compass,
    FileEdit,
    Layers,
    MapPin,
    Package as PackageIcon,
    ShieldCheck,
    Sparkles,
    UserPlus,
    UserRound,
    Users,
} from '@lucide/vue';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { Badge } from '@/components/ui/badge';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { dashboard } from '@/routes/admin';
import { index as destinationsIndex } from '@/routes/admin/destinations';
import { index as packagesIndex } from '@/routes/admin/packages';
import type { AdminStats, AdminUser, UserRole } from '@/types';

type DashboardStats = AdminStats & {
    totalPackages?: number;
    activePackages?: number;
    draftPackages?: number;
    totalDestinations?: number;
    activeDestinations?: number;
    draftDestinations?: number;
};

type RecentPackage = {
    id: number;
    title: string;
    location?: string | null;
    duration_days: number;
    duration_nights: number;
    is_active: boolean;
    created_at?: string;
};

type RecentDestination = {
    id: number;
    name: string;
    location?: string | null;
    is_active: boolean;
    sections_count?: number;
    created_at?: string;
};

type Props = {
    stats: DashboardStats;
    recentUsers: AdminUser[];
    recentPackages?: RecentPackage[];
    recentDestinations?: RecentDestination[];
};

const props = withDefaults(defineProps<Props>(), {
    recentPackages: () => [],
    recentDestinations: () => [],
});

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard Admin',
                href: dashboard(),
            },
        ],
    },
});

const roleLabel: Record<UserRole, string> = {
    admin: 'Admin',
    operator: 'Operator',
    user: 'User',
};

const roleBadgeClass: Record<UserRole, string> = {
    admin: 'bg-violet-50 text-violet-700 ring-violet-200 dark:bg-violet-500/15 dark:text-violet-300 dark:ring-violet-500/30',
    operator:
        'bg-sky-50 text-sky-700 ring-sky-200 dark:bg-sky-500/15 dark:text-sky-300 dark:ring-sky-500/30',
    user: 'bg-amber-50 text-amber-700 ring-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:ring-amber-500/30',
};

const userStatCards = [
    {
        label: 'Total Pengguna',
        key: 'totalUsers',
        description: 'Seluruh pengguna terdaftar',
        icon: Users,
        color: 'text-violet-600 dark:text-violet-400',
        bg: 'bg-violet-100 dark:bg-violet-500/15',
        accent: 'from-violet-500 to-indigo-500',
    },
    {
        label: 'Administrator',
        key: 'admins',
        description: 'Pengelola sistem',
        icon: ShieldCheck,
        color: 'text-emerald-600 dark:text-emerald-400',
        bg: 'bg-emerald-100 dark:bg-emerald-500/15',
        accent: 'from-emerald-500 to-teal-500',
    },
    {
        label: 'Operator',
        key: 'operators',
        description: 'Petugas operasional',
        icon: BriefcaseBusiness,
        color: 'text-sky-600 dark:text-sky-400',
        bg: 'bg-sky-100 dark:bg-sky-500/15',
        accent: 'from-sky-500 to-cyan-500',
    },
    {
        label: 'Pengguna',
        key: 'regularUsers',
        description: 'Pengguna reguler',
        icon: UserRound,
        color: 'text-amber-600 dark:text-amber-400',
        bg: 'bg-amber-100 dark:bg-amber-500/15',
        accent: 'from-amber-500 to-orange-500',
    },
] as const;

const catalogStatCards = [
    {
        label: 'Total Paket Wisata',
        key: 'totalPackages',
        description: 'Seluruh paket tour terdaftar',
        icon: PackageIcon,
        color: 'text-indigo-600 dark:text-indigo-400',
        bg: 'bg-indigo-100 dark:bg-indigo-500/15',
        accent: 'from-indigo-500 to-violet-600',
        href: packagesIndex(),
    },
    {
        label: 'Paket Aktif',
        key: 'activePackages',
        description: 'Paket wisata siap ditampilkan',
        icon: CheckCircle2,
        color: 'text-emerald-600 dark:text-emerald-400',
        bg: 'bg-emerald-100 dark:bg-emerald-500/15',
        accent: 'from-emerald-500 to-teal-500',
        href: packagesIndex(),
    },
    {
        label: 'Total Destinasi',
        key: 'totalDestinations',
        description: 'Destinasi wisata & sub bab',
        icon: Compass,
        color: 'text-violet-600 dark:text-violet-400',
        bg: 'bg-violet-100 dark:bg-violet-500/15',
        accent: 'from-violet-500 to-purple-600',
        href: destinationsIndex(),
    },
    {
        label: 'Destinasi Aktif',
        key: 'activeDestinations',
        description: 'Destinasi berstatus aktif',
        icon: MapPin,
        color: 'text-sky-600 dark:text-sky-400',
        bg: 'bg-sky-100 dark:bg-sky-500/15',
        accent: 'from-sky-500 to-indigo-500',
        href: destinationsIndex(),
    },
] as const;

// Logika Sapaan Real Time
const now = ref(new Date());
let timer: ReturnType<typeof setInterval> | undefined;

onMounted(() => {
    timer = setInterval(() => {
        now.value = new Date();
    }, 60_000); // update tiap 1 menit agar otomatis berganti saat melewati batas jam
});

onUnmounted(() => {
    if (timer) {
        clearInterval(timer);
    } 
});

const timeGreeting = computed(() => {
    const hour = new Date().getHours();

    if (hour >= 4 && hour < 11) {
        return {
            label: 'Selamat Pagi',
            badge: 'Pagi • Admin Control Center',
        };
    }

    if (hour >= 11 && hour < 15) {
        return {
            label: 'Selamat Siang',
            badge: 'Siang • Admin Control Center',
        };
    }

    if (hour >= 15 && hour < 18) {
        return {
            label: 'Selamat Sore',
            badge: 'Sore • Admin Control Center',
        };
    }

    return {
        label: 'Selamat Malam',
        badge: 'Malam • Admin Control Center',
    };
});
</script>

<template>
    <Head title="Dashboard Admin" />

    <div
        class="min-h-screen space-y-8 bg-slate-50/70 p-4 sm:p-6 lg:p-8 dark:bg-slate-950"
    >
        <!-- Welcome Section -->
        <section
            class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 via-violet-600 to-purple-700 p-6 text-white shadow-xl shadow-indigo-500/10 sm:p-8"
        >
            <div
                class="pointer-events-none absolute -top-24 -right-16 h-72 w-72 rounded-full border-[35px] border-white/10"
            />
            <div
                class="pointer-events-none absolute right-1/4 -bottom-32 h-64 w-64 rounded-full bg-white/5 blur-2xl"
            />

            <div
                class="relative z-10 flex flex-col justify-between gap-6 sm:flex-row sm:items-center"
            >
                <div class="space-y-3">
                    <div
                        class="flex w-fit items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-medium backdrop-blur-sm"
                    >
                        <Sparkles class="h-3.5 w-3.5" />
                        {{ timeGreeting.badge }}
                    </div>

                    <div>
                        <h1
                            class="text-2xl font-bold tracking-tight sm:text-3xl"
                        >
                            {{ timeGreeting.label }}, Admin!
                        </h1>
                        <p
                            class="mt-2 max-w-xl text-sm leading-relaxed text-indigo-100 sm:text-base"
                        >
                            Pantau statistik pengguna, paket wisata, serta
                            destinasi secara real-time melalui dashboard ini.
                        </p>
                    </div>
                </div>

                <div
                    class="flex h-20 w-20 shrink-0 items-center justify-center self-start rounded-2xl border border-white/20 bg-white/10 backdrop-blur-md sm:h-24 sm:w-24"
                >
                    <ShieldCheck class="h-10 w-10 text-white sm:h-12 sm:w-12" />
                </div>
            </div>
        </section>

        <!-- Catalog Statistics (Packages & Destinations) -->
        <section class="space-y-4">
            <div
                class="flex flex-col justify-between gap-2 sm:flex-row sm:items-end"
            >
                <div>
                    <div
                        class="mb-1 flex items-center gap-2 text-sm font-medium text-indigo-600 dark:text-indigo-400"
                    >
                        <Compass class="h-4 w-4" />
                        Catalog Overview
                    </div>
                    <h2
                        class="text-xl font-bold tracking-tight text-slate-900 dark:text-white"
                    >
                        Statistik Paket Wisata & Destinasi
                    </h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Ringkasan jumlah paket wisata dan destinasi berdasarkan
                        status publikasi.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <Badge
                        variant="secondary"
                        class="gap-1.5 rounded-full px-3 py-1 text-xs font-medium"
                    >
                        <FileEdit class="h-3.5 w-3.5 text-amber-500" />
                        Draft Paket: {{ props.stats.draftPackages ?? 0 }}
                    </Badge>
                    <Badge
                        variant="secondary"
                        class="gap-1.5 rounded-full px-3 py-1 text-xs font-medium"
                    >
                        <FileEdit class="h-3.5 w-3.5 text-amber-500" />
                        Draft Destinasi:
                        {{ props.stats.draftDestinations ?? 0 }}
                    </Badge>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <Link
                    v-for="card in catalogStatCards"
                    :key="card.label"
                    :href="card.href"
                    class="block"
                >
                    <Card
                        class="group relative h-full overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:border-indigo-200 hover:shadow-lg hover:shadow-slate-200/50 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-slate-700"
                    >
                        <div
                            class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r"
                            :class="card.accent"
                        />

                        <CardContent class="p-5">
                            <div class="flex items-start justify-between">
                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-xl transition-transform duration-300 group-hover:scale-110"
                                    :class="card.bg"
                                >
                                    <component
                                        :is="card.icon"
                                        class="h-6 w-6"
                                        :class="card.color"
                                    />
                                </div>

                                <div
                                    class="rounded-lg p-2 text-slate-300 transition-colors group-hover:text-indigo-500 dark:text-slate-600"
                                >
                                    <ArrowUpRight class="h-5 w-5" />
                                </div>
                            </div>

                            <div class="mt-5 space-y-1">
                                <p
                                    class="text-sm font-medium text-muted-foreground"
                                >
                                    {{ card.label }}
                                </p>

                                <div
                                    class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white"
                                >
                                    {{ props.stats[card.key] ?? 0 }}
                                </div>

                                <p class="text-xs text-muted-foreground">
                                    {{ card.description }}
                                </p>
                            </div>
                        </CardContent>
                    </Card>
                </Link>
            </div>
        </section>

        <!-- User Statistics -->
        <section class="space-y-4">
            <div
                class="flex flex-col justify-between gap-2 sm:flex-row sm:items-end"
            >
                <div>
                    <div
                        class="mb-1 flex items-center gap-2 text-sm font-medium text-indigo-600 dark:text-indigo-400"
                    >
                        <Activity class="h-4 w-4" />
                        Overview
                    </div>
                    <h2
                        class="text-xl font-bold tracking-tight text-slate-900 dark:text-white"
                    >
                        Statistik Pengguna
                    </h2>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Ringkasan data pengguna aplikasi secara keseluruhan.
                    </p>
                </div>

                <Badge
                    variant="outline"
                    class="w-fit gap-1.5 rounded-full px-3 py-1.5"
                >
                    <span class="h-2 w-2 rounded-full bg-emerald-500" />
                    Dashboard Aktif
                </Badge>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <Card
                    v-for="card in userStatCards"
                    :key="card.label"
                    class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg hover:shadow-slate-200/50 dark:border-slate-800 dark:bg-slate-900"
                >
                    <div
                        class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r"
                        :class="card.accent"
                    />

                    <CardContent class="p-5">
                        <div class="flex items-start justify-between">
                            <div
                                class="flex h-12 w-12 items-center justify-center rounded-xl transition-transform duration-300 group-hover:scale-110"
                                :class="card.bg"
                            >
                                <component
                                    :is="card.icon"
                                    class="h-6 w-6"
                                    :class="card.color"
                                />
                            </div>

                            <div
                                class="rounded-lg p-2 text-slate-300 transition-colors group-hover:text-slate-500 dark:text-slate-600"
                            >
                                <ArrowUpRight class="h-5 w-5" />
                            </div>
                        </div>

                        <div class="mt-5 space-y-1">
                            <p
                                class="text-sm font-medium text-muted-foreground"
                            >
                                {{ card.label }}
                            </p>

                            <div
                                class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white"
                            >
                                {{ props.stats[card.key] }}
                            </div>

                            <p class="text-xs text-muted-foreground">
                                {{ card.description }}
                            </p>
                        </div>
                    </CardContent>
                </Card>
            </div>
        </section>

        <!-- Recent Packages & Destinations -->
        <section class="grid gap-6 lg:grid-cols-2">
            <!-- Recent Packages -->
            <Card
                class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900"
            >
                <CardHeader
                    class="flex flex-row items-center justify-between gap-4 border-b border-slate-100 px-5 py-5 sm:px-6 dark:border-slate-800"
                >
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <div
                                class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-100 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-400"
                            >
                                <PackageIcon class="h-5 w-5" />
                            </div>
                            <CardTitle class="text-lg font-bold">
                                Paket Wisata Terbaru
                            </CardTitle>
                        </div>
                        <CardDescription class="pl-11">
                            Paket tour yang baru ditambahkan.
                        </CardDescription>
                    </div>

                    <Link
                        :href="packagesIndex()"
                        class="inline-flex items-center gap-1 rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 transition-colors hover:bg-indigo-100 dark:bg-indigo-500/15 dark:text-indigo-300 dark:hover:bg-indigo-500/25"
                    >
                        Lihat Semua
                        <ArrowUpRight class="h-3.5 w-3.5" />
                    </Link>
                </CardHeader>

                <CardContent class="p-0">
                    <div
                        v-if="props.recentPackages.length > 0"
                        class="divide-y divide-slate-100 dark:divide-slate-800"
                    >
                        <div
                            v-for="pkg in props.recentPackages"
                            :key="pkg.id"
                            class="flex items-center justify-between gap-3 px-5 py-4 transition-colors hover:bg-slate-50/80 sm:px-6 dark:hover:bg-slate-800/40"
                        >
                            <div class="min-w-0 space-y-1">
                                <p
                                    class="truncate text-sm font-semibold text-slate-900 dark:text-white"
                                >
                                    {{ pkg.title }}
                                </p>
                                <div
                                    class="flex flex-wrap items-center gap-2.5 text-xs text-muted-foreground"
                                >
                                    <span
                                        v-if="pkg.location"
                                        class="inline-flex items-center gap-1"
                                    >
                                        <MapPin
                                            class="h-3.5 w-3.5 text-indigo-500"
                                        />
                                        {{ pkg.location }}
                                    </span>
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2 py-0.5 font-medium text-slate-600 dark:bg-slate-800 dark:text-slate-300"
                                    >
                                        <Clock
                                            class="h-3 w-3 text-violet-500"
                                        />
                                        {{ pkg.duration_days }}H
                                        {{ pkg.duration_nights }}M
                                    </span>
                                </div>
                            </div>

                            <span
                                class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset"
                                :class="
                                    pkg.is_active
                                        ? 'bg-emerald-50 text-emerald-700 ring-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:ring-emerald-500/30'
                                        : 'bg-amber-50 text-amber-700 ring-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:ring-amber-500/30'
                                "
                            >
                                <span
                                    class="h-1.5 w-1.5 rounded-full"
                                    :class="
                                        pkg.is_active
                                            ? 'bg-emerald-500'
                                            : 'bg-amber-500'
                                    "
                                />
                                {{ pkg.is_active ? 'Aktif' : 'Draft' }}
                            </span>
                        </div>
                    </div>

                    <div
                        v-else
                        class="flex flex-col items-center justify-center px-6 py-12 text-center"
                    >
                        <div
                            class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-400"
                        >
                            <PackageIcon class="h-7 w-7" />
                        </div>
                        <h3
                            class="text-sm font-semibold text-slate-900 dark:text-white"
                        >
                            Belum Ada Paket Wisata
                        </h3>
                        <p class="mt-1 text-xs text-muted-foreground">
                            Paket wisata terbaru akan tampil di sini.
                        </p>
                    </div>
                </CardContent>
            </Card>

            <!-- Recent Destinations -->
            <Card
                class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900"
            >
                <CardHeader
                    class="flex flex-row items-center justify-between gap-4 border-b border-slate-100 px-5 py-5 sm:px-6 dark:border-slate-800"
                >
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <div
                                class="flex h-9 w-9 items-center justify-center rounded-lg bg-violet-100 text-violet-600 dark:bg-violet-500/15 dark:text-violet-400"
                            >
                                <Compass class="h-5 w-5" />
                            </div>
                            <CardTitle class="text-lg font-bold">
                                Destinasi Terbaru
                            </CardTitle>
                        </div>
                        <CardDescription class="pl-11">
                            Destinasi wisata dan jumlah sub babnya.
                        </CardDescription>
                    </div>

                    <Link
                        :href="destinationsIndex()"
                        class="inline-flex items-center gap-1 rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 transition-colors hover:bg-indigo-100 dark:bg-indigo-500/15 dark:text-indigo-300 dark:hover:bg-indigo-500/25"
                    >
                        Lihat Semua
                        <ArrowUpRight class="h-3.5 w-3.5" />
                    </Link>
                </CardHeader>

                <CardContent class="p-0">
                    <div
                        v-if="props.recentDestinations.length > 0"
                        class="divide-y divide-slate-100 dark:divide-slate-800"
                    >
                        <div
                            v-for="dest in props.recentDestinations"
                            :key="dest.id"
                            class="flex items-center justify-between gap-3 px-5 py-4 transition-colors hover:bg-slate-50/80 sm:px-6 dark:hover:bg-slate-800/40"
                        >
                            <div class="min-w-0 space-y-1">
                                <p
                                    class="truncate text-sm font-semibold text-slate-900 dark:text-white"
                                >
                                    {{ dest.name }}
                                </p>
                                <div
                                    class="flex flex-wrap items-center gap-2.5 text-xs text-muted-foreground"
                                >
                                    <span
                                        v-if="dest.location"
                                        class="inline-flex items-center gap-1"
                                    >
                                        <MapPin
                                            class="h-3.5 w-3.5 text-indigo-500"
                                        />
                                        {{ dest.location }}
                                    </span>
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2 py-0.5 font-medium text-slate-600 dark:bg-slate-800 dark:text-slate-300"
                                    >
                                        <Layers
                                            class="h-3 w-3 text-violet-500"
                                        />
                                        {{ dest.sections_count ?? 0 }} sub bab
                                    </span>
                                </div>
                            </div>

                            <span
                                class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset"
                                :class="
                                    dest.is_active
                                        ? 'bg-emerald-50 text-emerald-700 ring-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:ring-emerald-500/30'
                                        : 'bg-amber-50 text-amber-700 ring-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:ring-amber-500/30'
                                "
                            >
                                <span
                                    class="h-1.5 w-1.5 rounded-full"
                                    :class="
                                        dest.is_active
                                            ? 'bg-emerald-500'
                                            : 'bg-amber-500'
                                    "
                                />
                                {{ dest.is_active ? 'Aktif' : 'Draft' }}
                            </span>
                        </div>
                    </div>

                    <div
                        v-else
                        class="flex flex-col items-center justify-center px-6 py-12 text-center"
                    >
                        <div
                            class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-50 text-violet-600 dark:bg-violet-500/15 dark:text-violet-400"
                        >
                            <Compass class="h-7 w-7" />
                        </div>
                        <h3
                            class="text-sm font-semibold text-slate-900 dark:text-white"
                        >
                            Belum Ada Destinasi
                        </h3>
                        <p class="mt-1 text-xs text-muted-foreground">
                            Destinasi terbaru akan tampil di sini.
                        </p>
                    </div>
                </CardContent>
            </Card>
        </section>

        <!-- Recent Users -->
        <section>
            <Card
                class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900"
            >
                <CardHeader
                    class="flex flex-row items-center justify-between gap-4 border-b border-slate-100 px-5 py-5 sm:px-6 dark:border-slate-800"
                >
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <div
                                class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-100 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-400"
                            >
                                <UserPlus class="h-5 w-5" />
                            </div>
                            <CardTitle class="text-lg font-bold">
                                Pengguna Terbaru
                            </CardTitle>
                        </div>

                        <CardDescription class="pl-11">
                            Lima pengguna terakhir yang bergabung.
                        </CardDescription>
                    </div>

                    <Badge
                        variant="secondary"
                        class="shrink-0 rounded-full px-3"
                    >
                        {{ props.recentUsers.length }} Pengguna
                    </Badge>
                </CardHeader>

                <CardContent class="p-0">
                    <div
                        v-if="props.recentUsers.length > 0"
                        class="divide-y divide-slate-100 dark:divide-slate-800"
                    >
                        <div
                            v-for="user in props.recentUsers"
                            :key="user.id"
                            class="group flex items-center justify-between gap-3 px-5 py-4 transition-colors hover:bg-slate-50/80 sm:px-6 dark:hover:bg-slate-800/40"
                        >
                            <div
                                class="flex min-w-0 items-center gap-3 sm:gap-4"
                            >
                                <div
                                    class="relative flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 text-base font-bold text-white shadow-sm shadow-indigo-500/20"
                                >
                                    {{ user.name.charAt(0).toUpperCase() }}
                                    <span
                                        class="absolute -right-1 -bottom-1 h-3.5 w-3.5 rounded-full border-2 border-white bg-emerald-500 dark:border-slate-900"
                                    />
                                </div>

                                <div class="min-w-0 space-y-1">
                                    <p
                                        class="truncate text-sm font-semibold text-slate-900 dark:text-white"
                                    >
                                        {{ user.name }}
                                    </p>
                                    <p
                                        class="truncate text-xs text-muted-foreground sm:text-sm"
                                    >
                                        {{ user.email }}
                                    </p>
                                </div>
                            </div>

                            <Badge
                                variant="outline"
                                class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset"
                                :class="roleBadgeClass[user.role]"
                            >
                                {{ roleLabel[user.role] }}
                            </Badge>
                        </div>
                    </div>

                    <div
                        v-else
                        class="flex flex-col items-center justify-center px-6 py-16 text-center"
                    >
                        <div
                            class="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 dark:bg-slate-800"
                        >
                            <Users class="h-8 w-8 text-slate-400" />
                        </div>

                        <h3
                            class="font-semibold text-slate-900 dark:text-white"
                        >
                            Belum Ada Pengguna
                        </h3>

                        <p class="mt-1 max-w-xs text-sm text-muted-foreground">
                            Pengguna yang baru mendaftar akan muncul di bagian
                            ini.
                        </p>
                    </div>
                </CardContent>
            </Card>
        </section>

        <!-- Footer -->
        <div
            class="flex flex-col items-center justify-between gap-2 border-t border-slate-200 pt-5 text-xs text-muted-foreground sm:flex-row dark:border-slate-800"
        >
            <p>Admin Dashboard · Management System</p>
            <p class="flex items-center gap-1">
                Crafted with
                <span class="text-rose-500">♥</span>
                for better management
            </p>
        </div>
    </div>
</template>

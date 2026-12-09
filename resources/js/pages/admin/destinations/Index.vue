<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import {
    AlertTriangle,
    Compass,
    Layers,
    MapPin,
    Pencil,
    Plus,
    Trash2,
} from '@lucide/vue';
import { ref } from 'vue';
import Heading from '@/components/Heading.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { create, destroy, edit, index } from '@/routes/admin/destinations';
import type { Destination } from '@/types';

defineProps<{
    destinations: Destination[];
}>();

const deleteDialogOpen = ref(false);
const destinationToDelete = ref<Destination | null>(null);

const confirmDelete = (destination: Destination) => {
    destinationToDelete.value = destination;
    deleteDialogOpen.value = true;
};

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Manajemen Destinasi',
                href: index(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Manajemen Destinasi" />

    <div
        class="min-h-screen space-y-6 bg-slate-50/70 p-4 dark:bg-slate-950 sm:p-6 lg:p-8"
    >
        <!-- Header Card -->
        <div
            class="flex flex-col justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:flex-row sm:items-center sm:p-6"
        >
            <div class="space-y-1.5">
                <div
                    class="inline-flex items-center gap-2 rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300"
                >
                    <Compass class="h-3.5 w-3.5" />
                    Destination Catalog
                </div>

                <Heading
                    variant="small"
                    title="Manajemen Destinasi"
                    description="Kelola destinasi wisata, foto, dan sub bab informasinya"
                />
            </div>

            <div class="flex items-center gap-3 self-start sm:self-center">
                <Badge
                    variant="secondary"
                    class="rounded-full px-3 py-1.5 text-xs font-semibold"
                >
                    {{ destinations.length }} Destinasi
                </Badge>

                <Button
                    as-child
                    class="rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-md shadow-indigo-500/20 transition-all hover:from-indigo-500 hover:to-violet-500"
                >
                    <Link :href="create()">
                        <Plus class="mr-1.5 h-4 w-4" />
                        Tambah Destinasi
                    </Link>
                </Button>
            </div>
        </div>

        <!-- Destinations List -->
        <div class="space-y-3">
            <div
                v-for="item in destinations"
                :key="item.id"
                class="group relative flex flex-col justify-between gap-4 overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md dark:border-slate-800 dark:bg-slate-900 dark:hover:border-slate-700 sm:flex-row sm:items-center sm:p-5"
            >
                <!-- Left Accent Bar on Hover -->
                <div
                    class="absolute inset-y-0 left-0 w-1 bg-gradient-to-b from-indigo-500 to-violet-600 opacity-0 transition-opacity duration-200 group-hover:opacity-100"
                />

                <div class="flex min-w-0 items-center gap-4">
                    <!-- Thumbnail -->
                    <div
                        class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-slate-200/80 bg-slate-100 dark:border-slate-800 dark:bg-slate-800/70"
                    >
                        <img
                            v-if="item.image"
                            :src="item.image"
                            :alt="item.name"
                            class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105"
                        />
                        <MapPin
                            v-else
                            class="h-6 w-6 text-slate-400 dark:text-slate-500"
                        />
                    </div>

                    <!-- Destination Info -->
                    <div class="min-w-0 space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span
                                class="truncate text-sm font-semibold text-slate-900 dark:text-white sm:text-base"
                            >
                                {{ item.name }}
                            </span>

                            <span
                                class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset"
                                :class="
                                    item.is_active
                                        ? 'bg-emerald-50 text-emerald-700 ring-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:ring-emerald-500/30'
                                        : 'bg-amber-50 text-amber-700 ring-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:ring-amber-500/30'
                                "
                            >
                                <span
                                    class="h-1.5 w-1.5 rounded-full"
                                    :class="
                                        item.is_active
                                            ? 'bg-emerald-500'
                                            : 'bg-amber-500'
                                    "
                                />
                                {{ item.is_active ? 'Aktif' : 'Draft' }}
                            </span>
                        </div>

                        <div
                            class="flex flex-wrap items-center gap-3 text-xs text-muted-foreground sm:text-sm"
                        >
                            <span
                                v-if="item.location"
                                class="inline-flex items-center gap-1.5"
                            >
                                <MapPin class="h-3.5 w-3.5 text-indigo-500" />
                                {{ item.location }}
                            </span>

                            <span
                                class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600 dark:bg-slate-800 dark:text-slate-300"
                            >
                                <Layers class="h-3.5 w-3.5 text-violet-500" />
                                {{ item.sections_count ?? 0 }} sub bab
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div
                    class="flex items-center justify-end gap-1.5 border-t border-slate-100 pt-3 dark:border-slate-800 sm:border-t-0 sm:pt-0"
                >
                    <Button
                        variant="ghost"
                        size="icon"
                        as-child
                        class="h-9 w-9 rounded-xl text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 dark:text-slate-400 dark:hover:bg-indigo-500/15 dark:hover:text-indigo-300"
                    >
                        <Link :href="edit(item.id)">
                            <Pencil class="h-4 w-4" />
                        </Link>
                    </Button>

                    <Button
                        variant="ghost"
                        size="icon"
                        class="h-9 w-9 rounded-xl text-slate-600 hover:bg-rose-50 hover:text-rose-600 dark:text-slate-400 dark:hover:bg-rose-500/15 dark:hover:text-rose-400"
                        @click="confirmDelete(item)"
                    >
                        <Trash2 class="h-4 w-4" />
                    </Button>
                </div>
            </div>

            <!-- Empty State -->
            <div
                v-if="destinations.length === 0"
                class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center dark:border-slate-800 dark:bg-slate-900"
            >
                <div
                    class="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-400"
                >
                    <MapPin class="h-8 w-8" />
                </div>

                <h3
                    class="text-base font-semibold text-slate-900 dark:text-white"
                >
                    Belum Ada Destinasi
                </h3>

                <p class="mt-1 max-w-sm text-sm text-muted-foreground">
                    Destinasi wisata yang baru ditambahkan akan tampil di daftar
                    ini beserta jumlah sub babnya.
                </p>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Dialog -->
    <Dialog :open="deleteDialogOpen" @update:open="deleteDialogOpen = $event">
        <DialogContent class="rounded-2xl sm:max-w-md">
            <Form
                v-if="destinationToDelete"
                v-bind="destroy.form(destinationToDelete.id)"
                v-slot="{ processing }"
                class="space-y-4"
            >
                <DialogHeader class="space-y-2">
                    <div
                        class="flex h-11 w-11 items-center justify-center rounded-xl bg-rose-50 text-rose-600 dark:bg-rose-500/15 dark:text-rose-400"
                    >
                        <AlertTriangle class="h-5 w-5" />
                    </div>
                    <DialogTitle class="text-lg font-bold">
                        Hapus Destinasi
                    </DialogTitle>
                    <DialogDescription class="text-sm leading-relaxed">
                        Apakah Anda yakin ingin menghapus destinasi
                        <span
                            class="font-semibold text-slate-900 dark:text-white"
                        >
                            "{{ destinationToDelete.name }}"
                        </span>
                        ? Semua sub bab dan fotonya juga akan dihapus.
                    </DialogDescription>
                </DialogHeader>

                <DialogFooter class="gap-2 pt-2">
                    <DialogClose as-child>
                        <Button
                            type="button"
                            variant="secondary"
                            class="rounded-xl"
                        >
                            Batal
                        </Button>
                    </DialogClose>

                    <Button
                        type="submit"
                        variant="destructive"
                        class="rounded-xl"
                        :disabled="processing"
                    >
                        Hapus
                    </Button>
                </DialogFooter>
            </Form>
        </DialogContent>
    </Dialog>
</template>
<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import {
    AlertTriangle,
    Pencil,
    Plus,
    Shield,
    Trash2,
    Users,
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
import {
    Tooltip,
    TooltipContent,
    TooltipProvider,
    TooltipTrigger,
} from '@/components/ui/tooltip';
import { useInitials } from '@/composables/useInitials';
import { create, destroy, edit, index } from '@/routes/admin/users';
import type { AdminUser, UserRole } from '@/types';

type Props = {
    users: AdminUser[];
};

defineProps<Props>();

const { getInitials } = useInitials();

const deleteDialogOpen = ref(false);
const userToDelete = ref<AdminUser | null>(null);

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

const avatarGradientClass: Record<UserRole, string> = {
    admin: 'from-violet-500 to-indigo-600 shadow-violet-500/20',
    operator: 'from-sky-500 to-cyan-600 shadow-sky-500/20',
    user: 'from-amber-500 to-orange-600 shadow-amber-500/20',
};

const permissionLabels: {
    key: 'can_view' | 'can_create' | 'can_edit' | 'can_delete';
    label: string;
}[] = [
    { key: 'can_view', label: 'Lihat' },
    { key: 'can_create', label: 'Tambah' },
    { key: 'can_edit', label: 'Edit' },
    { key: 'can_delete', label: 'Hapus' },
];

const confirmDelete = (user: AdminUser) => {
    userToDelete.value = user;
    deleteDialogOpen.value = true;
};

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Manajemen Pengguna',
                href: index(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Manajemen Pengguna" />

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
                    <Shield class="h-3.5 w-3.5" />
                    Access & Role Control
                </div>

                <Heading
                    variant="small"
                    title="Manajemen Pengguna"
                    description="Kelola akun pengguna dan hak akses mereka"
                />
            </div>

            <div class="flex items-center gap-3 self-start sm:self-center">
                <Badge
                    variant="secondary"
                    class="rounded-full px-3 py-1.5 text-xs font-semibold"
                >
                    {{ users.length }} Pengguna
                </Badge>

                <Button
                    as-child
                    class="rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-md shadow-indigo-500/20 transition-all hover:from-indigo-500 hover:to-violet-500"
                >
                    <Link :href="create()">
                        <Plus class="mr-1.5 h-4 w-4" />
                        Tambah Pengguna
                    </Link>
                </Button>
            </div>
        </div>

        <!-- User List -->
        <div class="space-y-3">
            <div
                v-for="user in users"
                :key="user.id"
                class="group relative flex flex-col justify-between gap-4 overflow-hidden rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md dark:border-slate-800 dark:bg-slate-900 dark:hover:border-slate-700 sm:flex-row sm:items-center sm:p-5"
            >
                <!-- Left Accent Bar on Hover -->
                <div
                    class="absolute inset-y-0 left-0 w-1 bg-gradient-to-b from-indigo-500 to-violet-600 opacity-0 transition-opacity duration-200 group-hover:opacity-100"
                />

                <div class="flex min-w-0 items-start gap-4 sm:items-center">
                    <!-- Avatar -->
                    <div
                        class="relative flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br text-sm font-bold text-white shadow-sm"
                        :class="avatarGradientClass[user.role]"
                    >
                        {{ getInitials(user.name) }}
                        <span
                            class="absolute -bottom-1 -right-1 h-3.5 w-3.5 rounded-full border-2 border-white bg-emerald-500 dark:border-slate-900"
                        />
                    </div>

                    <!-- User Details & Permissions -->
                    <div class="min-w-0 space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2">
                            <span
                                class="truncate text-sm font-semibold text-slate-900 dark:text-white sm:text-base"
                            >
                                {{ user.name }}
                            </span>
                            <Badge
                                variant="outline"
                                class="rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset"
                                :class="roleBadgeClass[user.role]"
                            >
                                {{ roleLabel[user.role] }}
                            </Badge>
                        </div>

                        <p class="truncate text-xs text-muted-foreground sm:text-sm">
                            {{ user.email }}
                        </p>

                        <div class="flex flex-wrap gap-1.5 pt-1">
                            <span
                                v-for="permission in permissionLabels"
                                :key="permission.key"
                                class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-medium transition-colors"
                                :class="
                                    user[permission.key]
                                        ? 'border-emerald-200 bg-emerald-50/80 text-emerald-700 dark:border-emerald-500/30 dark:bg-emerald-500/10 dark:text-emerald-300'
                                        : 'border-slate-200 bg-slate-50 text-slate-400 line-through dark:border-slate-800 dark:bg-slate-800/50 dark:text-slate-500'
                                "
                            >
                                <span
                                    class="h-1.5 w-1.5 rounded-full"
                                    :class="
                                        user[permission.key]
                                            ? 'bg-emerald-500'
                                            : 'bg-slate-300 dark:bg-slate-600'
                                    "
                                />
                                {{ permission.label }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div
                    class="flex items-center justify-end gap-1.5 border-t border-slate-100 pt-3 dark:border-slate-800 sm:border-t-0 sm:pt-0"
                >
                    <TooltipProvider>
                        <Tooltip>
                            <TooltipTrigger as-child>
                                <Button
                                    variant="ghost"
                                    size="icon"
                                    as-child
                                    class="h-9 w-9 rounded-xl text-slate-600 hover:bg-indigo-50 hover:text-indigo-600 dark:text-slate-400 dark:hover:bg-indigo-500/15 dark:hover:text-indigo-300"
                                >
                                    <Link :href="edit(user.id)">
                                        <Pencil class="h-4 w-4" />
                                    </Link>
                                </Button>
                            </TooltipTrigger>
                            <TooltipContent>
                                <p>Edit pengguna</p>
                            </TooltipContent>
                        </Tooltip>

                        <Tooltip>
                            <TooltipTrigger as-child>
                                <Button
                                    variant="ghost"
                                    size="icon"
                                    class="h-9 w-9 rounded-xl text-slate-600 hover:bg-rose-50 hover:text-rose-600 dark:text-slate-400 dark:hover:bg-rose-500/15 dark:hover:text-rose-400"
                                    @click="confirmDelete(user)"
                                >
                                    <Trash2 class="h-4 w-4" />
                                </Button>
                            </TooltipTrigger>
                            <TooltipContent>
                                <p>Hapus pengguna</p>
                            </TooltipContent>
                        </Tooltip>
                    </TooltipProvider>
                </div>
            </div>

            <!-- Empty State -->
            <div
                v-if="users.length === 0"
                class="flex flex-col items-center justify-center rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center dark:border-slate-800 dark:bg-slate-900"
            >
                <div
                    class="mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-400"
                >
                    <Users class="h-8 w-8" />
                </div>

                <h3 class="text-base font-semibold text-slate-900 dark:text-white">
                    Belum Ada Pengguna
                </h3>

                <p class="mt-1 max-w-sm text-sm text-muted-foreground">
                    Pengguna yang baru ditambahkan akan muncul di daftar ini beserta hak aksesnya.
                </p>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Dialog -->
    <Dialog :open="deleteDialogOpen" @update:open="deleteDialogOpen = $event">
        <DialogContent class="sm:max-w-md rounded-2xl">
            <Form
                v-if="userToDelete"
                v-bind="destroy.form(userToDelete.id)"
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
                        Hapus pengguna
                    </DialogTitle>
                    <DialogDescription class="text-sm leading-relaxed">
                        Apakah Anda yakin ingin menghapus
                        <span class="font-semibold text-slate-900 dark:text-white">
                            "{{ userToDelete.name }}"
                        </span>
                        ? Tindakan ini tidak dapat dibatalkan.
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
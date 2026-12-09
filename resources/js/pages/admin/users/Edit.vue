<script setup lang="ts">
import { Form, Head, Link } from '@inertiajs/vue3';
import { ArrowLeft, KeyRound, UserCog } from '@lucide/vue';
import { ref } from 'vue';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Card,
    CardContent,
    CardDescription,
    CardHeader,
    CardTitle,
} from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { useInitials } from '@/composables/useInitials';
import { edit, index, update } from '@/routes/admin/users';
import type { AdminRoleOption, AdminUser, UserRole } from '@/types';

type Props = {
    user: AdminUser;
    roles: AdminRoleOption[];
};

const props = defineProps<Props>();

const { getInitials } = useInitials();

const role = ref<UserRole>(props.user.role);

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

const permissions: {
    key: 'can_view' | 'can_create' | 'can_edit' | 'can_delete';
    label: string;
    description: string;
}[] = [
    { key: 'can_view', label: 'Lihat', description: 'Dapat melihat data' },
    { key: 'can_create', label: 'Tambah', description: 'Dapat menambah data' },
    { key: 'can_edit', label: 'Edit', description: 'Dapat mengubah data' },
    { key: 'can_delete', label: 'Hapus', description: 'Dapat menghapus data' },
];

defineOptions({
    layout: (props: { user: AdminUser }) => ({
        breadcrumbs: [
            {
                title: 'Manajemen Pengguna',
                href: index(),
            },
            {
                title: 'Edit Pengguna',
                href: edit(props.user.id),
            },
        ],
    }),
});
</script>

<template>
    <Head title="Edit Pengguna" />

    <div
        class="min-h-screen space-y-6 bg-slate-50/70 p-4 dark:bg-slate-950 sm:p-6 lg:p-8"
    >
        <!-- Back Action -->
        <div class="mx-auto flex w-full max-w-2xl items-center justify-between">
            <Button
                variant="ghost"
                size="sm"
                as-child
                class="rounded-xl text-slate-600 hover:bg-white hover:text-slate-900 dark:text-slate-400 dark:hover:bg-slate-900 dark:hover:text-white"
            >
                <Link :href="index()">
                    <ArrowLeft class="mr-1.5 h-4 w-4" />
                    Kembali ke Daftar
                </Link>
            </Button>
        </div>

        <!-- Form Card -->
        <Card
            class="mx-auto w-full max-w-2xl overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900"
        >
            <!-- Top Accent Bar -->
            <div
                class="h-1.5 w-full bg-gradient-to-r from-indigo-600 via-violet-600 to-purple-600"
            />

            <CardHeader
                class="border-b border-slate-100 px-6 py-5 dark:border-slate-800"
            >
                <div class="flex items-start justify-between gap-4">
                    <div class="flex items-start gap-3.5">
                        <div
                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 text-sm font-bold text-white shadow-sm shadow-indigo-500/20"
                        >
                            {{ getInitials(user.name) }}
                        </div>

                        <div class="space-y-1">
                            <div
                                class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-2.5 py-0.5 text-[11px] font-semibold text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300"
                            >
                                <UserCog class="h-3 w-3" />
                                Account Update
                            </div>

                            <CardTitle class="text-xl font-bold tracking-tight">
                                Edit Pengguna
                            </CardTitle>
                            <CardDescription>
                                Perbarui data dan hak akses
                                <span
                                    class="font-semibold text-slate-800 dark:text-slate-200"
                                >
                                    "{{ user.name }}"
                                </span>
                                .
                            </CardDescription>
                        </div>
                    </div>

                    <Badge
                        variant="outline"
                        class="shrink-0 rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset"
                        :class="roleBadgeClass[role]"
                    >
                        {{ roleLabel[role] }}
                    </Badge>
                </div>
            </CardHeader>

            <CardContent class="p-6">
                <Form
                    v-bind="update.form(user.id)"
                    class="space-y-5"
                    v-slot="{ errors, processing }"
                >
                    <div class="grid gap-2">
                        <Label
                            for="name"
                            class="text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300"
                        >
                            Nama
                        </Label>
                        <Input
                            id="name"
                            name="name"
                            :default-value="user.name"
                            required
                            autocomplete="name"
                            class="h-10 rounded-xl border-slate-200 bg-slate-50/50 focus-visible:ring-indigo-500 dark:border-slate-800 dark:bg-slate-950/60"
                        />
                        <InputError :message="errors.name" />
                    </div>

                    <div class="grid gap-2">
                        <Label
                            for="email"
                            class="text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300"
                        >
                            Email
                        </Label>
                        <Input
                            id="email"
                            name="email"
                            type="email"
                            :default-value="user.email"
                            required
                            autocomplete="username"
                            class="h-10 rounded-xl border-slate-200 bg-slate-50/50 focus-visible:ring-indigo-500 dark:border-slate-800 dark:bg-slate-950/60"
                        />
                        <InputError :message="errors.email" />
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="grid gap-2">
                            <Label
                                for="password"
                                class="text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300"
                            >
                                Kata Sandi Baru
                            </Label>
                            <PasswordInput
                                id="password"
                                name="password"
                                autocomplete="new-password"
                                placeholder="Biarkan kosong jika tidak diubah"
                                class="h-10 rounded-xl border-slate-200 bg-slate-50/50 dark:border-slate-800 dark:bg-slate-950/60"
                            />
                            <InputError :message="errors.password" />
                        </div>

                        <div class="grid gap-2">
                            <Label
                                for="password_confirmation"
                                class="text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300"
                            >
                                Konfirmasi Kata Sandi Baru
                            </Label>
                            <PasswordInput
                                id="password_confirmation"
                                name="password_confirmation"
                                autocomplete="new-password"
                                placeholder="Ulangi kata sandi baru"
                                class="h-10 rounded-xl border-slate-200 bg-slate-50/50 dark:border-slate-800 dark:bg-slate-950/60"
                            />
                        </div>
                    </div>

                    <div class="grid gap-2">
                        <Label
                            for="role"
                            class="text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300"
                        >
                            Role
                        </Label>
                        <Select v-model="role" name="role">
                            <SelectTrigger
                                class="h-10 w-full rounded-xl border-slate-200 bg-slate-50/50 dark:border-slate-800 dark:bg-slate-950/60"
                            >
                                <SelectValue placeholder="Pilih role" />
                            </SelectTrigger>
                            <SelectContent class="rounded-xl">
                                <SelectItem
                                    v-for="option in roles"
                                    :key="option.value"
                                    :value="option.value"
                                >
                                    {{ option.label }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                        <InputError :message="errors.role" />
                    </div>

                    <!-- Permissions Section -->
                    <div class="space-y-3 pt-1">
                        <div class="flex items-start justify-between gap-2">
                            <div class="space-y-0.5">
                                <Label
                                    class="flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300"
                                >
                                    <KeyRound
                                        class="h-3.5 w-3.5 text-indigo-500"
                                    />
                                    Hak Akses
                                </Label>
                                <p class="text-xs text-muted-foreground sm:text-sm">
                                    {{
                                        role === 'admin'
                                            ? 'Admin selalu memiliki semua hak akses secara otomatis.'
                                            : 'Atur hak akses untuk pengguna ini.'
                                    }}
                                </p>
                            </div>

                            <span
                                v-if="role === 'admin'"
                                class="shrink-0 rounded-full bg-violet-50 px-2.5 py-1 text-[11px] font-semibold text-violet-700 ring-1 ring-inset ring-violet-200 dark:bg-violet-500/15 dark:text-violet-300 dark:ring-violet-500/30"
                            >
                                Full Access
                            </span>
                        </div>

                        <div class="grid gap-2.5 sm:grid-cols-2">
                            <Label
                                v-for="permission in permissions"
                                :key="permission.key"
                                :for="permission.key"
                                class="flex cursor-pointer items-center justify-between gap-3 rounded-xl border border-slate-200/80 bg-slate-50/60 p-3.5 transition-colors hover:border-indigo-200 hover:bg-indigo-50/40 dark:border-slate-800 dark:bg-slate-950/50 dark:hover:border-slate-700"
                                :class="
                                    role === 'admin'
                                        ? 'cursor-not-allowed opacity-60'
                                        : ''
                                "
                            >
                                <div class="min-w-0 space-y-0.5">
                                    <span
                                        class="block text-sm font-semibold text-slate-900 dark:text-white"
                                    >
                                        {{ permission.label }}
                                    </span>
                                    <span
                                        class="block text-xs text-muted-foreground"
                                    >
                                        {{ permission.description }}
                                    </span>
                                </div>
                                <Checkbox
                                    :id="permission.key"
                                    :name="permission.key"
                                    :checked="
                                        role === 'admin'
                                            ? true
                                            : user[permission.key]
                                    "
                                    :disabled="role === 'admin'"
                                    class="shrink-0"
                                />
                            </Label>
                        </div>
                    </div>

                    <!-- Submit Footer -->
                    <div
                        class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5 dark:border-slate-800"
                    >
                        <Button
                            type="button"
                            variant="outline"
                            as-child
                            class="rounded-xl"
                        >
                            <Link :href="index()">Batal</Link>
                        </Button>

                        <Button
                            type="submit"
                            data-test="update-user-button"
                            :disabled="processing"
                            class="rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 text-white shadow-md shadow-indigo-500/20 transition-all hover:from-indigo-500 hover:to-violet-500"
                        >
                            Simpan Perubahan
                        </Button>
                    </div>
                </Form>
            </CardContent>
        </Card>
    </div>
</template>
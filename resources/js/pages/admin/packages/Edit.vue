<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import {
    ArrowLeft,
    CheckSquare,
    Clock,
    DollarSign,
    FileText,
    Image as ImageIcon,
    MapPin,
    Package as PackageIcon,
    Save,
    Upload,
    Users,
    X,
} from '@lucide/vue';
import { ref } from 'vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import type { TourPackage } from '@/types';

// 1. Tentukan Interface Props dengan Jelas
interface Service {
    id: number;
    name: string;
    type: string;
}

interface Props {
    package: TourPackage & { services?: Service[] }; // Termasuk relasi services jika ada
    services: Service[]; // List seluruh service master dari controller
}

// 2. Gunakan defineProps tunggal yang valid
const props = defineProps<Props>();

// Preview thumbnail yang sudah ada dari database
const previewUrl = ref<string | null>(props.package.thumbnail || null);

// 3. Ambil ID service yang sudah terhubung dengan paket ini (untuk auto-check)
const initialServiceIds = props.package.services
    ? props.package.services.map((s) => s.id)
    : [];

const form = useForm({
    _method: 'PUT',
    title: props.package.name_package,
    location: props.package.location,
    short_description: props.package.short_description,
    price: props.package.price,
    duration_days: props.package.duration_days,
    duration_nights: props.package.duration_nights,
    max_capacity: props.package.max_capacity,
    is_active: props.package.is_active,
    thumbnail: null as File | null,
    services: initialServiceIds, // Masukkan ID service awal agar checkbox otomatis ter-centang
});

const handleImageUpload = (event: Event) => {
    const target = event.target as HTMLInputElement;

    if (target.files && target.files[0]) {
        const file = target.files[0];
        form.thumbnail = file;
        previewUrl.value = URL.createObjectURL(file);
    }
};

const removeImage = () => {
    form.thumbnail = null;
    previewUrl.value = null;
};

const submit = () => {
    // Pakai form.post dengan _method PUT untuk penanganan file upload multipart di Laravel
    form.post(`/admin/packages/${props.package.id}`);
};
</script>

<template>
    <Head title="Edit Paket Wisata" />

    <div
        class="min-h-screen bg-slate-50/70 p-4 dark:bg-slate-950 sm:p-6 lg:p-8"
    >
        <div class="mx-auto max-w-4xl space-y-6">
            <!-- Header Card -->
            <div
                class="flex flex-col justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:flex-row sm:items-center sm:p-6"
            >
                <div class="flex items-start gap-4 sm:items-center">
                    <Button
                        variant="outline"
                        size="icon"
                        as-child
                        class="h-10 w-10 shrink-0 rounded-xl border-slate-200/80 bg-white text-slate-600 shadow-sm hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-indigo-500/15 dark:hover:text-indigo-300"
                    >
                        <Link href="/admin/packages">
                            <ArrowLeft class="h-4 w-4" />
                        </Link>
                    </Button>

                    <div class="space-y-1.5">
                        <div
                            class="inline-flex items-center gap-2 rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300"
                        >
                            <PackageIcon class="h-3.5 w-3.5" />
                            Edit Tour Package
                        </div>

                        <Heading
                            variant="small"
                            title="Edit Paket Wisata"
                            :description="`Perbarui informasi paket tur ${props.package.name_package}`"
                        />
                    </div>
                </div>
            </div>

            <!-- Form Card -->
            <form
                @submit.prevent="submit"
                class="space-y-6 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-6"
            >
                <!-- Status Aktif / Draft -->
                <label
                    for="is_active"
                    class="flex cursor-pointer items-center justify-between gap-4 rounded-2xl border p-4 transition-all"
                    :class="
                        form.is_active
                            ? 'border-emerald-200/90 bg-emerald-50/40 dark:border-emerald-500/30 dark:bg-emerald-500/10'
                            : 'border-slate-200/80 bg-slate-50/60 dark:border-slate-800 dark:bg-slate-950/40'
                    "
                >
                    <div class="space-y-0.5">
                        <span
                            class="block text-sm font-semibold text-slate-900 dark:text-white"
                        >
                            Status Publikasi Paket
                        </span>
                        <span class="block text-xs text-muted-foreground">
                            Aktifkan agar paket wisata tampil dan dapat dipilih
                            pengguna
                        </span>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <span
                            class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset"
                            :class="
                                form.is_active
                                    ? 'bg-emerald-50 text-emerald-700 ring-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:ring-emerald-500/30'
                                    : 'bg-amber-50 text-amber-700 ring-amber-200 dark:bg-amber-500/15 dark:text-amber-300 dark:ring-amber-500/30'
                            "
                        >
                            <span
                                class="h-1.5 w-1.5 rounded-full"
                                :class="
                                    form.is_active
                                        ? 'bg-emerald-500'
                                        : 'bg-amber-500'
                                "
                            />
                            {{ form.is_active ? 'Aktif' : 'Draft' }}
                        </span>

                        <input
                            id="is_active"
                            type="checkbox"
                            v-model="form.is_active"
                            class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-950"
                        />
                    </div>
                </label>

                <!-- Thumbnail Upload -->
                <div class="space-y-2.5">
                    <label
                        class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-900 dark:text-white"
                    >
                        <ImageIcon class="h-4 w-4 text-indigo-500" />
                        Foto Thumbnail Paket
                    </label>

                    <div
                        v-if="previewUrl"
                        class="group relative w-full max-w-sm overflow-hidden rounded-2xl border border-slate-200/80 bg-slate-100 shadow-sm dark:border-slate-800 dark:bg-slate-800"
                    >
                        <img
                            :src="previewUrl"
                            alt="Preview Thumbnail"
                            class="h-44 w-full object-cover"
                        />
                        <button
                            type="button"
                            @click="removeImage"
                            class="absolute right-2.5 top-2.5 inline-flex h-8 w-8 items-center justify-center rounded-xl bg-rose-600 text-white shadow-md transition-colors hover:bg-rose-500"
                            title="Hapus gambar"
                        >
                            <X class="h-4 w-4" />
                        </button>
                    </div>

                    <div v-else class="flex w-full items-center justify-center">
                        <label
                            for="thumbnail"
                            class="group flex h-40 w-full cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-300/90 bg-slate-50/50 transition-all hover:border-indigo-400 hover:bg-indigo-50/40 dark:border-slate-700 dark:bg-slate-800/40 dark:hover:border-indigo-500/60 dark:hover:bg-indigo-500/10"
                            :class="{
                                'border-rose-500 dark:border-rose-500':
                                    form.errors.thumbnail,
                            }"
                        >
                            <div
                                class="flex flex-col items-center justify-center px-4 py-5 text-center"
                            >
                                <div
                                    class="mb-2.5 flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 transition-transform duration-200 group-hover:scale-105 dark:bg-indigo-500/15 dark:text-indigo-400"
                                >
                                    <Upload class="h-5 w-5" />
                                </div>
                                <p
                                    class="mb-1 text-sm text-slate-600 dark:text-slate-300"
                                >
                                    <span
                                        class="font-semibold text-indigo-600 dark:text-indigo-400"
                                        >Klik untuk ganti gambar</span
                                    >
                                    atau seret file ke sini
                                </p>
                                <p class="text-xs text-muted-foreground">
                                    PNG, JPG, WEBP (Maks. 2MB)
                                </p>
                            </div>
                            <input
                                id="thumbnail"
                                type="file"
                                accept="image/*"
                                class="hidden"
                                @change="handleImageUpload"
                            />
                        </label>
                    </div>
                    <p
                        v-if="form.errors.thumbnail"
                        class="text-xs font-medium text-rose-600 dark:text-rose-400"
                    >
                        {{ form.errors.thumbnail }}
                    </p>
                </div>

                <!-- Title -->
                <div
                    class="space-y-2 border-t border-slate-100 pt-6 dark:border-slate-800"
                >
                    <label
                        for="title"
                        class="text-sm font-semibold text-slate-900 dark:text-white"
                    >
                        Nama Paket
                    </label>
                    <input
                        id="title"
                        type="text"
                        v-model="form.title"
                        class="flex h-10 w-full rounded-xl border border-slate-200/80 bg-white px-3.5 py-2 text-sm text-slate-900 shadow-sm transition-colors placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-800 dark:bg-slate-950/60 dark:text-white dark:placeholder:text-slate-500"
                        :class="{
                            'border-rose-500 focus:border-rose-500 focus:ring-rose-500/20':
                                form.errors.title,
                        }"
                    />
                    <p
                        v-if="form.errors.title"
                        class="text-xs font-medium text-rose-600 dark:text-rose-400"
                    >
                        {{ form.errors.title }}
                    </p>
                </div>

                <!-- Location & Price -->
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div class="space-y-2">
                        <label
                            for="location"
                            class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-900 dark:text-white"
                        >
                            <MapPin class="h-3.5 w-3.5 text-indigo-500" />
                            Lokasi Destinasi
                        </label>
                        <input
                            id="location"
                            type="text"
                            v-model="form.location"
                            class="flex h-10 w-full rounded-xl border border-slate-200/80 bg-white px-3.5 py-2 text-sm text-slate-900 shadow-sm transition-colors placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-800 dark:bg-slate-950/60 dark:text-white dark:placeholder:text-slate-500"
                            :class="{
                                'border-rose-500 focus:border-rose-500 focus:ring-rose-500/20':
                                    form.errors.location,
                            }"
                        />
                        <p
                            v-if="form.errors.location"
                            class="text-xs font-medium text-rose-600 dark:text-rose-400"
                        >
                            {{ form.errors.location }}
                        </p>
                    </div>

                    <div class="space-y-2">
                        <label
                            for="price"
                            class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-900 dark:text-white"
                        >
                            <DollarSign class="h-3.5 w-3.5 text-violet-500" />
                            Harga (IDR)
                        </label>
                        <input
                            id="price"
                            type="number"
                            v-model="form.price"
                            class="flex h-10 w-full rounded-xl border border-slate-200/80 bg-white px-3.5 py-2 text-sm text-slate-900 shadow-sm transition-colors placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-800 dark:bg-slate-950/60 dark:text-white dark:placeholder:text-slate-500"
                            :class="{
                                'border-rose-500 focus:border-rose-500 focus:ring-rose-500/20':
                                    form.errors.price,
                            }"
                        />
                        <p
                            v-if="form.errors.price"
                            class="text-xs font-medium text-rose-600 dark:text-rose-400"
                        >
                            {{ form.errors.price }}
                        </p>
                    </div>
                </div>

                <!-- Duration & Capacity -->
                <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                    <div class="space-y-2">
                        <label
                            for="duration_days"
                            class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-900 dark:text-white"
                        >
                            <Clock class="h-3.5 w-3.5 text-violet-500" />
                            Durasi (Hari)
                        </label>
                        <input
                            id="duration_days"
                            type="number"
                            v-model="form.duration_days"
                            min="1"
                            class="flex h-10 w-full rounded-xl border border-slate-200/80 bg-white px-3.5 py-2 text-sm text-slate-900 shadow-sm transition-colors focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-800 dark:bg-slate-950/60 dark:text-white"
                        />
                    </div>

                    <div class="space-y-2">
                        <label
                            for="duration_nights"
                            class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-900 dark:text-white"
                        >
                            <Clock class="h-3.5 w-3.5 text-violet-500" />
                            Durasi (Malam)
                        </label>
                        <input
                            id="duration_nights"
                            type="number"
                            v-model="form.duration_nights"
                            min="0"
                            class="flex h-10 w-full rounded-xl border border-slate-200/80 bg-white px-3.5 py-2 text-sm text-slate-900 shadow-sm transition-colors focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-800 dark:bg-slate-950/60 dark:text-white"
                        />
                    </div>

                    <div class="space-y-2">
                        <label
                            for="max_capacity"
                            class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-900 dark:text-white"
                        >
                            <Users class="h-3.5 w-3.5 text-indigo-500" />
                            Kapasitas Maksimal (Orang)
                        </label>
                        <input
                            id="max_capacity"
                            type="number"
                            v-model="form.max_capacity"
                            min="1"
                            class="flex h-10 w-full rounded-xl border border-slate-200/80 bg-white px-3.5 py-2 text-sm text-slate-900 shadow-sm transition-colors focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-800 dark:bg-slate-950/60 dark:text-white"
                        />
                    </div>
                </div>

                <!-- Fasilitas & Service Paket -->
                <div
                    class="space-y-3 border-t border-slate-100 pt-6 dark:border-slate-800"
                >
                    <div class="flex items-center justify-between">
                        <label
                            class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-900 dark:text-white"
                        >
                            <CheckSquare class="h-4 w-4 text-indigo-500" />
                            Fasilitas & Service Paket
                        </label>
                        <span
                            class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600 dark:bg-slate-800 dark:text-slate-300"
                        >
                            {{ form.services.length }} dipilih
                        </span>
                    </div>

                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                        <label
                            v-for="service in services"
                            :key="service.id"
                            :for="`service-${service.id}`"
                            class="flex cursor-pointer items-center gap-3 rounded-xl border p-3.5 transition-all"
                            :class="
                                form.services.includes(service.id)
                                    ? 'border-indigo-300 bg-indigo-50/50 shadow-sm dark:border-indigo-500/40 dark:bg-indigo-500/10'
                                    : 'border-slate-200/80 bg-white hover:border-indigo-200 hover:bg-slate-50/80 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-slate-700'
                            "
                        >
                            <input
                                type="checkbox"
                                :id="`service-${service.id}`"
                                :value="service.id"
                                v-model="form.services"
                                class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-950"
                            />
                            <div
                                class="flex min-w-0 flex-1 items-center justify-between gap-2 text-sm font-medium"
                            >
                                <span
                                    class="truncate text-slate-800 dark:text-slate-200"
                                >
                                    {{ service.name }}
                                </span>
                                <span
                                    class="shrink-0 rounded-full px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-wide ring-1 ring-inset"
                                    :class="
                                        service.type === 'include'
                                            ? 'bg-emerald-50 text-emerald-700 ring-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-300 dark:ring-emerald-500/30'
                                            : 'bg-rose-50 text-rose-700 ring-rose-200 dark:bg-rose-500/15 dark:text-rose-300 dark:ring-rose-500/30'
                                    "
                                >
                                    {{ service.type }}
                                </span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Deskripsi Singkat -->
                <div
                    class="space-y-2 border-t border-slate-100 pt-6 dark:border-slate-800"
                >
                    <label
                        for="short_description"
                        class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-900 dark:text-white"
                    >
                        <FileText class="h-4 w-4 text-indigo-500" />
                        Deskripsi Singkat
                    </label>
                    <textarea
                        id="short_description"
                        v-model="form.short_description"
                        rows="3"
                        class="flex min-h-[96px] w-full rounded-xl border border-slate-200/80 bg-white px-3.5 py-2.5 text-sm text-slate-900 shadow-sm transition-colors placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-800 dark:bg-slate-950/60 dark:text-white dark:placeholder:text-slate-500"
                        :class="{
                            'border-rose-500 focus:border-rose-500 focus:ring-rose-500/20':
                                form.errors.short_description,
                        }"
                    ></textarea>
                    <p
                        v-if="form.errors.short_description"
                        class="text-xs font-medium text-rose-600 dark:text-rose-400"
                    >
                        {{ form.errors.short_description }}
                    </p>
                </div>

                <!-- Actions -->
                <div
                    class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5 dark:border-slate-800"
                >
                    <Button
                        variant="secondary"
                        as-child
                        class="rounded-xl"
                    >
                        <Link href="/admin/packages">
                            Batal
                        </Link>
                    </Button>

                    <Button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 text-white shadow-md shadow-indigo-500/20 transition-all hover:from-indigo-500 hover:to-violet-500 disabled:opacity-50"
                    >
                        <Save class="mr-1.5 h-4 w-4" />
                        {{ form.processing ? 'Menyimpan...' : 'Update Paket' }}
                    </Button>
                </div>
            </form>
        </div>
    </div>
</template>
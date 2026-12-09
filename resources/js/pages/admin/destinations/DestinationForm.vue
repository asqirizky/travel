<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    ArrowLeft,
    Compass,
    ImagePlus,
    Layers,
    Plus,
    Trash2,
    Upload,
    X,
} from '@lucide/vue';
import { ref } from 'vue';

const props = defineProps<{
    mode: 'create' | 'edit';
    title: string;
    subtitle: string;
    submitLabel: string;
    cancelHref: string;
    existingImage?: string | null;
    onSubmit: () => void;
}>();

const form = defineModel<any>('form', { required: true });

const heroPreview = ref<string | null>(props.existingImage ?? null);

const revoke = (url: string | null) => {
    if (url && url.startsWith('blob:')) {
        URL.revokeObjectURL(url);
    }
};

const toSectionIndex = (index: number | string): number | null => {
    const parsed = Number(index);

    if (Number.isNaN(parsed) || parsed < 0 || !form.value.sections[parsed]) {
        return null;
    }

    return parsed;
};

const onHeroChange = (event: Event) => {
    const file = (event.target as HTMLInputElement).files?.[0];

    if (!file) {
        return;
    }

    revoke(heroPreview.value);

    form.value.image = file;
    form.value.remove_image = false;
    heroPreview.value = URL.createObjectURL(file);
};

const removeHero = () => {
    revoke(heroPreview.value);

    form.value.image = null;
    form.value.remove_image = props.mode === 'edit';
    heroPreview.value = null;
};

const addSection = () => {
    form.value.sections.push({
        id: null,
        title: '',
        description: '',
        image: null,
        existing_image: null,
        remove_image: false,
        preview: null,
    });
};

const removeSection = (index: number | string) => {
    const idx = toSectionIndex(index);

    if (idx === null) {
        return;
    }

    revoke(form.value.sections[idx].preview);

    form.value.sections.splice(idx, 1);
};

const onSectionImageChange = (event: Event, index: number | string) => {
    const idx = toSectionIndex(index);
    const file = (event.target as HTMLInputElement).files?.[0];

    if (idx === null || !file) {
        return;
    }

    const section = form.value.sections[idx];

    revoke(section.preview);

    section.image = file;
    section.remove_image = false;
    section.preview = URL.createObjectURL(file);
};

const removeSectionImage = (index: number | string) => {
    const idx = toSectionIndex(index);

    if (idx === null) {
        return;
    }

    const section = form.value.sections[idx];

    revoke(section.preview);

    section.image = null;
    section.remove_image = Boolean(section.existing_image);
    section.preview = null;
};

const errorFor = (key: string): string | undefined => form.value.errors?.[key];
</script>

<template>
    <div class="mx-auto flex max-w-4xl flex-col space-y-6">
        <!-- Top Header -->
        <div
            class="flex flex-col justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:flex-row sm:items-center sm:p-6"
        >
            <div class="flex items-start gap-3.5 sm:items-center">
                <Link
                    :href="cancelHref"
                    class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-slate-200 bg-slate-50/70 text-slate-600 transition-colors hover:border-indigo-200 hover:bg-indigo-50 hover:text-indigo-600 dark:border-slate-800 dark:bg-slate-950/60 dark:text-slate-400 dark:hover:border-slate-700 dark:hover:text-white"
                >
                    <ArrowLeft class="h-4 w-4" />
                </Link>

                <div class="space-y-1">
                    <div
                        class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 px-2.5 py-0.5 text-[11px] font-semibold text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300"
                    >
                        <Compass class="h-3 w-3" />
                        {{
                            mode === 'create'
                                ? 'New Destination'
                                : 'Edit Destination'
                        }}
                    </div>

                    <h2
                        class="text-xl font-bold tracking-tight text-slate-900 dark:text-white"
                    >
                        {{ title }}
                    </h2>
                    <p class="text-sm text-muted-foreground">{{ subtitle }}</p>
                </div>
            </div>
        </div>

        <form class="space-y-6" @submit.prevent="onSubmit">
            <!-- Main Info Card -->
            <div
                class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900"
            >
                <div
                    class="h-1.5 w-full bg-gradient-to-r from-indigo-600 via-violet-600 to-purple-600"
                />

                <div class="space-y-6 p-5 sm:p-6">
                    <!-- Active Status Toggle Box -->
                    <label
                        for="is_active"
                        class="flex cursor-pointer items-center justify-between gap-4 rounded-xl border border-slate-200/80 bg-slate-50/70 p-4 transition-colors hover:border-indigo-200 dark:border-slate-800 dark:bg-slate-950/50 dark:hover:border-slate-700"
                    >
                        <div class="space-y-0.5">
                            <span
                                class="block text-sm font-semibold text-slate-900 dark:text-white"
                            >
                                Aktifkan &amp; tampilkan destinasi ini
                            </span>
                            <span class="block text-xs text-muted-foreground">
                                Destinasi aktif akan terlihat di katalog publik.
                            </span>
                        </div>

                        <input
                            id="is_active"
                            v-model="form.is_active"
                            type="checkbox"
                            class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 dark:border-slate-700 dark:bg-slate-900"
                        />
                    </label>

                    <!-- Hero Image -->
                    <div class="space-y-2">
                        <label
                            class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300"
                        >
                            Foto Utama Destinasi
                        </label>

                        <div
                            v-if="heroPreview"
                            class="relative w-full max-w-xs overflow-hidden rounded-xl border border-slate-200/80 shadow-sm dark:border-slate-800"
                        >
                            <img
                                :src="heroPreview"
                                alt="Preview"
                                class="h-44 w-full object-cover"
                            />
                            <button
                                type="button"
                                class="absolute top-2.5 right-2.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-rose-600 text-white shadow-md transition-colors hover:bg-rose-500"
                                @click="removeHero"
                            >
                                <X class="h-4 w-4" />
                            </button>
                        </div>

                        <div
                            v-else
                            class="flex w-full items-center justify-center"
                        >
                            <label
                                for="destination-image"
                                class="flex h-40 w-full cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-300 bg-slate-50/50 transition-colors hover:border-indigo-400 hover:bg-indigo-50/40 dark:border-slate-800 dark:bg-slate-950/40 dark:hover:border-indigo-500/60"
                                :class="{
                                    'border-rose-500': form.errors.image,
                                }"
                            >
                                <div
                                    class="flex flex-col items-center justify-center px-4 py-5 text-center"
                                >
                                    <div
                                        class="mb-2.5 flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-400"
                                    >
                                        <Upload class="h-5 w-5" />
                                    </div>
                                    <p
                                        class="mb-1 text-sm text-slate-700 dark:text-slate-300"
                                    >
                                        <span
                                            class="font-semibold text-indigo-600 dark:text-indigo-400"
                                        >
                                            Klik untuk upload
                                        </span>
                                        atau drag &amp; drop
                                    </p>
                                    <p class="text-xs text-muted-foreground">
                                        PNG, JPG, WEBP (Maks. 4MB)
                                    </p>
                                </div>
                                <input
                                    id="destination-image"
                                    type="file"
                                    accept="image/*"
                                    class="hidden"
                                    @change="onHeroChange"
                                />
                            </label>
                        </div>
                        <span
                            v-if="form.errors.image"
                            class="text-xs font-medium text-rose-600 dark:text-rose-400"
                        >
                            {{ form.errors.image }}
                        </span>
                    </div>

                    <!-- Title & Location -->
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="space-y-2">
                            <label
                                for="name"
                                class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300"
                            >
                                Judul Destinasi
                            </label>
                            <input
                                id="name"
                                v-model="form.name"
                                type="text"
                                placeholder="Contoh: Kawah Ijen"
                                class="flex h-10 w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3 py-2 text-sm text-slate-900 transition-colors placeholder:text-muted-foreground focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:outline-none dark:border-slate-800 dark:bg-slate-950/60 dark:text-white dark:focus:bg-slate-950"
                                :class="{
                                    'border-rose-500': form.errors.name,
                                }"
                            />
                            <span
                                v-if="form.errors.name"
                                class="text-xs font-medium text-rose-600 dark:text-rose-400"
                            >
                                {{ form.errors.name }}
                            </span>
                        </div>

                        <div class="space-y-2">
                            <label
                                for="location"
                                class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300"
                            >
                                Lokasi
                            </label>
                            <input
                                id="location"
                                v-model="form.location"
                                type="text"
                                placeholder="Contoh: Banyuwangi"
                                class="flex h-10 w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3 py-2 text-sm text-slate-900 transition-colors placeholder:text-muted-foreground focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:outline-none dark:border-slate-800 dark:bg-slate-950/60 dark:text-white dark:focus:bg-slate-950"
                                :class="{
                                    'border-rose-500': form.errors.location,
                                }"
                            />
                            <span
                                v-if="form.errors.location"
                                class="text-xs font-medium text-rose-600 dark:text-rose-400"
                            >
                                {{ form.errors.location }}
                            </span>
                        </div>
                    </div>

                    <!-- Short Description -->
                    <div class="space-y-2">
                        <label
                            for="short_description"
                            class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300"
                        >
                            Deskripsi Singkat
                        </label>
                        <textarea
                            id="short_description"
                            v-model="form.short_description"
                            rows="2"
                            placeholder="Ringkasan singkat yang tampil pada banner destinasi."
                            class="flex min-h-[70px] w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3 py-2 text-sm text-slate-900 transition-colors placeholder:text-muted-foreground focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:outline-none dark:border-slate-800 dark:bg-slate-950/60 dark:text-white dark:focus:bg-slate-950"
                            :class="{
                                'border-rose-500': form.errors.short_description,
                            }"
                        ></textarea>
                        <span
                            v-if="form.errors.short_description"
                            class="text-xs font-medium text-rose-600 dark:text-rose-400"
                        >
                            {{ form.errors.short_description }}
                        </span>
                    </div>

                    <!-- Full Description -->
                    <div class="space-y-2">
                        <label
                            for="description"
                            class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300"
                        >
                            Deskripsi Destinasi
                        </label>
                        <textarea
                            id="description"
                            v-model="form.description"
                            rows="5"
                            placeholder="Ceritakan gambaran umum destinasi ini."
                            class="flex min-h-[128px] w-full rounded-xl border border-slate-200 bg-slate-50/50 px-3 py-2.5 text-sm text-slate-900 transition-colors placeholder:text-muted-foreground focus:border-indigo-500 focus:bg-white focus:ring-2 focus:ring-indigo-500/20 focus:outline-none dark:border-slate-800 dark:bg-slate-950/60 dark:text-white dark:focus:bg-slate-950"
                            :class="{
                                'border-rose-500': form.errors.description,
                            }"
                        ></textarea>
                        <span
                            v-if="form.errors.description"
                            class="text-xs font-medium text-rose-600 dark:text-rose-400"
                        >
                            {{ form.errors.description }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Sections Card -->
            <div
                class="space-y-5 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-6"
            >
                <div
                    class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start"
                >
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-violet-50 text-violet-600 dark:bg-violet-500/15 dark:text-violet-400"
                            >
                                <Layers class="h-4 w-4" />
                            </span>
                            <h3
                                class="text-base font-bold text-slate-900 dark:text-white"
                            >
                                Sub Bab Destinasi
                            </h3>
                            <span
                                class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-300"
                            >
                                {{ form.sections.length }} sub bab
                            </span>
                        </div>
                        <p class="text-sm text-muted-foreground">
                            Tambahkan bagian informasi secara bebas, lengkap
                            dengan foto pendukung.
                        </p>
                    </div>

                    <button
                        type="button"
                        class="inline-flex shrink-0 items-center gap-1.5 rounded-xl border border-indigo-200 bg-indigo-50/80 px-3.5 py-2 text-sm font-semibold text-indigo-700 transition-colors hover:bg-indigo-100 dark:border-indigo-500/30 dark:bg-indigo-500/15 dark:text-indigo-300 dark:hover:bg-indigo-500/25"
                        @click="addSection"
                    >
                        <Plus class="h-4 w-4" />
                        Tambah Sub Bab
                    </button>
                </div>

                <!-- Empty Sections State -->
                <div
                    v-if="form.sections.length === 0"
                    class="flex flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-200 bg-slate-50/50 px-4 py-10 text-center dark:border-slate-800 dark:bg-slate-950/40"
                >
                    <div
                        class="mb-2.5 flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-400"
                    >
                        <ImagePlus class="h-5 w-5" />
                    </div>
                    <p class="text-sm text-muted-foreground">
                        Belum ada sub bab. Klik "Tambah Sub Bab" untuk mulai.
                    </p>
                </div>

                <!-- Sections List -->
                <div class="space-y-4">
                    <div
                        v-for="(section, index) in form.sections"
                        :key="index"
                        class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-4 dark:border-slate-800 dark:bg-slate-950/50 sm:p-5"
                    >
                        <div
                            class="mb-4 flex items-center justify-between border-b border-slate-200/70 pb-3 dark:border-slate-800"
                        >
                            <span
                                class="inline-flex items-center gap-2 text-sm font-bold text-slate-900 dark:text-white"
                            >
                                <span
                                    class="flex h-6 w-6 items-center justify-center rounded-lg bg-indigo-600 text-xs font-bold text-white"
                                >
                                    {{ Number(index) + 1 }}
                                </span>
                                Sub Bab {{ Number(index) + 1 }}
                            </span>
                            <button
                                type="button"
                                class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1 text-xs font-semibold text-rose-600 transition-colors hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-500/15"
                                @click="removeSection(index)"
                            >
                                <Trash2 class="h-3.5 w-3.5" />
                                Hapus
                            </button>
                        </div>

                        <div
                            class="grid grid-cols-1 gap-4 md:grid-cols-[190px_1fr]"
                        >
                            <!-- Section Image -->
                            <div class="space-y-2">
                                <label
                                    class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300"
                                >
                                    Foto Sub Bab
                                </label>

                                <div
                                    v-if="section.preview"
                                    class="relative w-full overflow-hidden rounded-xl border border-slate-200/80 dark:border-slate-800"
                                >
                                    <img
                                        :src="section.preview"
                                        alt="Preview sub bab"
                                        class="h-32 w-full object-cover"
                                    />
                                    <button
                                        type="button"
                                        class="absolute top-1.5 right-1.5 inline-flex h-6 w-6 items-center justify-center rounded-full bg-rose-600 text-white shadow transition-colors hover:bg-rose-500"
                                        @click="removeSectionImage(index)"
                                    >
                                        <X class="h-3.5 w-3.5" />
                                    </button>
                                </div>

                                <label
                                    v-else
                                    :for="`section-image-${index}`"
                                    class="flex h-32 w-full cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-300 bg-white/70 transition-colors hover:border-indigo-400 hover:bg-indigo-50/40 dark:border-slate-800 dark:bg-slate-900/60 dark:hover:border-indigo-500/60"
                                >
                                    <Upload
                                        class="mb-1.5 h-5 w-5 text-indigo-500"
                                    />
                                    <span
                                        class="text-xs font-medium text-muted-foreground"
                                    >
                                        Upload foto
                                    </span>
                                    <input
                                        :id="`section-image-${index}`"
                                        type="file"
                                        accept="image/*"
                                        class="hidden"
                                        @change="
                                            onSectionImageChange($event, index)
                                        "
                                    />
                                </label>
                                <span
                                    v-if="errorFor(`sections.${index}.image`)"
                                    class="text-xs font-medium text-rose-600 dark:text-rose-400"
                                >
                                    {{ errorFor(`sections.${index}.image`) }}
                                </span>
                            </div>

                            <!-- Section Fields -->
                            <div class="space-y-3">
                                <div class="space-y-1.5">
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300"
                                    >
                                        Judul Sub Bab
                                    </label>
                                    <input
                                        v-model="section.title"
                                        type="text"
                                        placeholder="Contoh: Sejarah Singkat"
                                        class="flex h-10 w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 transition-colors placeholder:text-muted-foreground focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none dark:border-slate-800 dark:bg-slate-900 dark:text-white"
                                        :class="{
                                            'border-rose-500': errorFor(
                                                `sections.${index}.title`,
                                            ),
                                        }"
                                    />
                                    <span
                                        v-if="
                                            errorFor(`sections.${index}.title`)
                                        "
                                        class="text-xs font-medium text-rose-600 dark:text-rose-400"
                                    >
                                        {{
                                            errorFor(`sections.${index}.title`)
                                        }}
                                    </span>
                                </div>

                                <div class="space-y-1.5">
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-wider text-slate-600 dark:text-slate-300"
                                    >
                                        Deskripsi Sub Bab
                                    </label>
                                    <textarea
                                        v-model="section.description"
                                        rows="4"
                                        placeholder="Tuliskan penjelasan untuk sub bab ini."
                                        class="flex min-h-[100px] w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm text-slate-900 transition-colors placeholder:text-muted-foreground focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none dark:border-slate-800 dark:bg-slate-900 dark:text-white"
                                    ></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <span
                    v-if="form.errors.sections"
                    class="text-xs font-medium text-rose-600 dark:text-rose-400"
                >
                    {{ form.errors.sections }}
                </span>
            </div>

            <!-- Form Actions -->
            <div
                class="flex items-center justify-end gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:px-6"
            >
                <Link
                    :href="cancelHref"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-50 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800"
                >
                    Batal
                </Link>
                <button
                    type="submit"
                    :disabled="form.processing"
                    class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-indigo-500/20 transition-all hover:from-indigo-500 hover:to-violet-500 disabled:opacity-50"
                >
                    {{ form.processing ? 'Menyimpan...' : submitLabel }}
                </button>
            </div>
        </form>
    </div>
</template>
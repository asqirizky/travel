<script setup lang="ts">
import {
    ArrowRight,
    CalendarDays,
    MapPin,
    MessageCircle,
    Sparkles,
    Users,
} from '@lucide/vue';
import { computed, reactive } from 'vue';

const props = defineProps<{
    whatsappNumber: string;
}>();

const form = reactive({
    name: '',
    dates: '',
    destination: '',
    travelers: '',
    notes: '',
});

const directWhatsappUrl = computed(
    () =>
        `https://wa.me/${props.whatsappNumber}?text=${encodeURIComponent('Halo Ijen Bromo Travel, saya ingin mulai merencanakan perjalanan.')}`,
);

const whatsappUrl = computed(() => {
    const message = [
        'Halo Ijen Bromo Travel, saya ingin mulai merencanakan perjalanan.',
        '',
        `Nama: ${form.name}`,
        `Tanggal rencana: ${form.dates || '-'}`,
        `Destinasi: ${form.destination || '-'}`,
        `Jumlah traveler: ${form.travelers || '-'}`,
        `Catatan: ${form.notes || '-'}`,
    ].join('\n');

    return `https://wa.me/${props.whatsappNumber}?text=${encodeURIComponent(message)}`;
});

function submitForm(): void {
    window.open(whatsappUrl.value, '_blank', 'noopener,noreferrer');
}
</script>

<template>
    <section class="relative overflow-hidden bg-slate-50">
        <!-- Hero -->
        <div
            class="relative flex min-h-[62vh] items-center justify-center overflow-hidden px-5 pt-32 pb-24 md:min-h-[70vh] md:pt-[150px] md:pb-[120px]"
        >
            <div class="bg-[url('/public/destinations/the-charm-of-bromo-from-the-land-above-k32VszSw.jpg')] absolute inset-0 z-0 bg-cover bg-center bg-no-repeat"
            ></div>
            <div
                class="bg-[linear-gradient(to_bottom,rgba(2,6,23,0.42)_0%,rgba(2,6,23,0.5)_50%,rgba(15,23,42,0.86)_82%,#202020_100%)] absolute inset-0 z-[1]"
            ></div>

            <div class="relative z-[2] max-w-[640px] text-center">
                <span
                    class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-[18px] py-[7px] text-[11.5px] font-semibold tracking-[3px] text-green-200 uppercase backdrop-blur-md"
                >
                    <Sparkles :size="14" :stroke-width="2" />
                    Start Planning
                </span>
                <h1
                    class="mb-5 text-[32px] leading-[1.14] font-bold tracking-[-1px] text-white drop-shadow-[0_6px_40px_rgba(2,6,23,0.6)] sm:text-[40px] md:text-[51px] md:tracking-[-1.6px]"
                >
                    Let's plan your trip.
                </h1>
                <p
                    class="m-0 text-base leading-[1.85] text-slate-200 drop-shadow-[0_2px_18px_rgba(2,6,23,0.6)]"
                >
                    Tell us a little about the journey you have in mind. We'll
                    continue the conversation on WhatsApp and shape the details
                    together.
                </p>
            </div>
        </div>

        <!-- Body -->
        <div
            class="relative z-[2] mx-auto max-w-[1080px] px-4 pt-6 pb-[70px] md:px-5 md:pt-10 md:pb-[100px]"
        >
            <div
                class="grid grid-cols-1 items-start gap-7 lg:grid-cols-[minmax(0,0.85fr)_minmax(0,1.15fr)]"
            >
                <!-- Sidebar -->
                <aside class="flex flex-col gap-[18px]">
                    <div
                        class="rounded-[20px] border border-slate-900/[0.07] bg-white px-5 py-6 shadow-[0_18px_45px_rgba(15,23,42,0.07)] sm:p-[30px]"
                    >
                        <span
                            class="mb-[22px] inline-flex h-[50px] w-[50px] items-center justify-center rounded-[14px] border border-green-600/15 bg-green-50 text-green-600"
                        >
                            <MessageCircle :size="24" :stroke-width="1.8" />
                        </span>
                        <h2
                            class="m-0 mb-2.5 text-[19px] font-semibold tracking-[-0.3px] text-slate-900"
                        >
                            Chat with us directly
                        </h2>
                        <p class="m-0 text-[14px] leading-[1.8] text-slate-500">
                            Prefer to just talk? Send us a message and our local
                            team will reply with ideas, availability, and a
                            price estimate.
                        </p>
                        <div
                            class="mt-[26px] mb-[18px] text-[18.5px] font-semibold tracking-[0.2px] text-slate-900"
                        >
                            +62 812-1690-4379
                        </div>
                        <a
                            :href="directWhatsappUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-transparent bg-green-600 px-[22px] py-[13px] text-[14px] font-semibold text-white no-underline shadow-[0_12px_28px_rgba(22,163,74,0.24)] transition duration-300 ease-out hover:-translate-y-0.5 hover:bg-green-700 sm:w-auto"
                        >
                            Open WhatsApp
                            <ArrowRight :size="16" :stroke-width="2" />
                        </a>
                    </div>

                    <div class="flex flex-col gap-3.5 px-2 py-1.5">
                        <div
                            class="flex items-center gap-3 text-[13.5px] text-slate-600"
                        >
                            <CalendarDays
                                :size="18"
                                :stroke-width="1.8"
                                class="shrink-0 text-green-600"
                            />
                            <span>Share your travel dates</span>
                        </div>
                        <div
                            class="flex items-center gap-3 text-[13.5px] text-slate-600"
                        >
                            <MapPin
                                :size="18"
                                :stroke-width="1.8"
                                class="shrink-0 text-green-600"
                            />
                            <span>Tell us where you want to go</span>
                        </div>
                        <div
                            class="flex items-center gap-3 text-[13.5px] text-slate-600"
                        >
                            <Users
                                :size="18"
                                :stroke-width="1.8"
                                class="shrink-0 text-green-600"
                            />
                            <span>We plan around your group</span>
                        </div>
                    </div>
                </aside>

                <!-- Form -->
                <form
                    class="flex flex-col gap-5 rounded-[20px] border border-slate-900/[0.07] bg-white px-5 py-6 shadow-[0_18px_45px_rgba(15,23,42,0.07)] sm:p-8"
                    @submit.prevent="submitForm"
                >
                    <div class="mb-1">
                        <h2
                            class="m-0 mb-2.5 text-[19px] font-semibold tracking-[-0.3px] text-slate-900"
                        >
                            Trip details
                        </h2>
                        <p class="m-0 text-[14px] leading-[1.8] text-slate-500">
                            Fill this in and we'll send it straight to WhatsApp.
                        </p>
                    </div>

                    <label class="flex flex-col gap-[9px]">
                        <span class="text-[12.5px] font-medium text-slate-600"
                            >Your name</span
                        >
                        <input
                            v-model="form.name"
                            type="text"
                            placeholder="e.g. Rina"
                            required
                            class="w-full rounded-[12px] border border-slate-200 bg-slate-50 px-4 py-[13px] text-[14.5px] text-slate-900 transition duration-300 placeholder:text-slate-400 focus:border-green-600 focus:shadow-[0_0_0_3px_rgba(22,163,74,0.12)] focus:outline-none"
                        />
                    </label>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <label class="flex flex-col gap-[9px]">
                            <span
                                class="text-[12.5px] font-medium text-slate-600"
                                >Travel dates</span
                            >
                            <input
                                v-model="form.dates"
                                type="text"
                                placeholder="e.g. 12-15 June"
                                class="w-full rounded-[12px] border border-slate-200 bg-slate-50 px-4 py-[13px] text-[14.5px] text-slate-900 transition duration-300 placeholder:text-slate-400 focus:border-green-600 focus:shadow-[0_0_0_3px_rgba(22,163,74,0.12)] focus:outline-none"
                            />
                        </label>
                        <label class="flex flex-col gap-[9px]">
                            <span
                                class="text-[12.5px] font-medium text-slate-600"
                                >Travelers</span
                            >
                            <input
                                v-model="form.travelers"
                                type="text"
                                inputmode="numeric"
                                placeholder="e.g. 2 people"
                                class="w-full rounded-[12px] border border-slate-200 bg-slate-50 px-4 py-[13px] text-[14.5px] text-slate-900 transition duration-300 placeholder:text-slate-400 focus:border-green-600 focus:shadow-[0_0_0_3px_rgba(22,163,74,0.12)] focus:outline-none"
                            />
                        </label>
                    </div>

                    <label class="flex flex-col gap-[9px]">
                        <span class="text-[12.5px] font-medium text-slate-600"
                            >Destination</span
                        >
                        <input
                            v-model="form.destination"
                            type="text"
                            placeholder="e.g. Bromo, Ijen, Bali"
                            class="w-full rounded-[12px] border border-slate-200 bg-slate-50 px-4 py-[13px] text-[14.5px] text-slate-900 transition duration-300 placeholder:text-slate-400 focus:border-green-600 focus:shadow-[0_0_0_3px_rgba(22,163,74,0.12)] focus:outline-none"
                        />
                    </label>

                    <label class="flex flex-col gap-[9px]">
                        <span class="text-[12.5px] font-medium text-slate-600"
                            >Anything else?</span
                        >
                        <textarea
                            v-model="form.notes"
                            rows="4"
                            placeholder="Budget, interests, or questions for us"
                            class="w-full resize-y rounded-[12px] border border-slate-200 bg-slate-50 px-4 py-[13px] text-[14.5px] text-slate-900 transition duration-300 placeholder:text-slate-400 focus:border-green-600 focus:shadow-[0_0_0_3px_rgba(22,163,74,0.12)] focus:outline-none"
                        ></textarea>
                    </label>

                    <button
                        type="submit"
                        class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-full border border-transparent bg-green-600 px-[22px] py-[13px] text-[14px] font-semibold text-white shadow-[0_12px_28px_rgba(22,163,74,0.24)] transition duration-300 ease-out hover:-translate-y-0.5 hover:bg-green-700 sm:w-auto sm:self-start"
                    >
                        Continue on WhatsApp
                        <ArrowRight :size="16" :stroke-width="2" />
                    </button>
                </form>
            </div>
        </div>
    </section>
</template>
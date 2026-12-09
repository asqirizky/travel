<script setup lang="ts">
import {
    ArrowRight,
    CalendarCheck,
    ChevronDown,
    Compass,
    MapPin,
    MessageCircle,
    Send,
    Sparkles,
    Users,
} from '@lucide/vue';
import { computed, ref } from 'vue';

const props = defineProps<{
    whatsappNumber: string;
}>();

function buildWaLink(text: string): string {
    return `https://wa.me/${props.whatsappNumber}?text=${encodeURIComponent(text)}`;
}

const directWhatsappUrl = computed(() =>
    buildWaLink(
        'Halo Ijen Bromo Travel, saya ingin mulai merencanakan perjalanan.',
    ),
);

const quickTopics = [
    {
        title: 'Custom Private Trip',
        desc: 'Atur sendiri tanggal, rute Bromo–Ijen, dan titik penjemputan sesuai kebutuhanmu.',
        tag: 'Paling Populer',
        message:
            'Halo Ijen Bromo Travel, saya tertarik membuat Custom Private Trip. Boleh bantu diskusikan rute dan estimasi biayanya?',
    },
    {
        title: 'Tanya Estimasi Harga & Rute',
        desc: 'Sudah punya gambaran destinasi, tinggal cek ketersediaan jadwal dan rincian biaya.',
        tag: null,
        message:
            'Halo Ijen Bromo Travel, boleh minta info estimasi harga dan pilihan rute untuk perjalanan ke Bromo / Ijen?',
    },
    {
        title: 'Trip Rombongan / Keluarga',
        desc: 'Perjalanan nyaman untuk keluarga besar, komunitas, atau outing kantor.',
        tag: null,
        message:
            'Halo Ijen Bromo Travel, kami berencana berangkat rombongan/keluarga. Boleh info paket dan armada yang tersedia?',
    },
    {
        title: 'Konsultasi Rute dari Nol',
        desc: 'Baru pertama kali ke Jawa Timur dan butuh saran urutan destinasi terbaik.',
        tag: null,
        message:
            'Halo Ijen Bromo Travel, saya masih belum punya rencana pasti dan butuh saran rute wisata terbaik. Boleh dibantu?',
    },
];

const steps = [
    {
        number: '01',
        title: 'Pilih Topik & Mulai Chat',
        desc: 'Sampaikan perkiraan tanggal dan jumlah peserta—belum pasti pun tidak masalah.',
    },
    {
        number: '02',
        title: 'Terima Draft Rute & Harga',
        desc: 'Tim lokal kami menyusun rekomendasi itinerary lengkap dengan rincian biayanya.',
    },
    {
        number: '03',
        title: 'Sesuaikan Sampai Cocok',
        desc: 'Ubah titik jemput, hotel, atau durasi trip sebelum mengunci jadwal keberangkatan.',
    },
];

const faqs = [
    {
        question: 'Bisa berangkat berapa orang saja?',
        answer: 'Untuk private trip, kami bisa melayani mulai dari 2 orang hingga rombongan keluarga atau grup besar. Semakin banyak peserta, biaya per orang biasanya semakin hemat.',
    },
    {
        question: 'Di mana saja area penjemputan dan pengantaran?',
        answer: 'Penjemputan fleksibel dari Surabaya, Malang, Probolinggo, Banyuwangi, hingga pelabuhan/area transit menuju Bali—bisa disesuaikan dengan rute dan durasi perjalananmu.',
    },
    {
        question: 'Apakah paket sudah termasuk tiket masuk, jeep, dan hotel?',
        answer: 'Tergantung paket atau custom itinerary yang disepakati. Saat konsultasi di WhatsApp, tim kami akan merinci dengan jelas bagian mana saja yang sudah termasuk (all-in) dan mana yang opsional.',
    },
    {
        question: 'Apakah itinerary dan jam keberangkatan bisa di-custom?',
        answer: 'Bisa. Kamu bisa menyesuaikan waktu mulai, durasi hari, pilihan penginapan, maupun tambahan destinasi seperti Tumpak Sewu atau Kawah Ijen sesuai kondisi fisik dan jadwal kedatanganmu.',
    },
];

const openFaqIndex = ref<number | null>(0);

function toggleFaq(index: number): void {
    openFaqIndex.value = openFaqIndex.value === index ? null : index;
}
</script>

<template>
    <section class="relative overflow-hidden bg-slate-50">
        <!-- Hero -->
        <div
            class="relative flex min-h-[58vh] items-center justify-center overflow-hidden px-5 pt-32 pb-24 md:min-h-[64vh] md:pt-[140px] md:pb-[110px]"
        >
            <div
                class="bg-[url('/public/destinations/the-charm-of-bromo-from-the-land-above-k32VszSw.jpg')] absolute inset-0 z-0 bg-cover bg-center bg-no-repeat"
            ></div>
            <div
                class="bg-[linear-gradient(to_bottom,rgba(2,6,23,0.42)_0%,rgba(2,6,23,0.5)_50%,rgba(15,23,42,0.86)_82%,#202020_100%)] absolute inset-0 z-[1]"
            ></div>

            <div class="relative z-[2] max-w-[640px] text-center">
                <span
                    class="mb-5 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-[18px] py-[7px] text-[11.5px] font-semibold tracking-[3px] text-blue-200 uppercase backdrop-blur-md"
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
                    No long forms required. Pick what you need below and chat
                    directly with our local team on WhatsApp to shape your
                    itinerary.
                </p>
            </div>
        </div>

        <!-- Body -->
        <div
            class="relative z-[2] mx-auto max-w-[1080px] px-4 pt-6 pb-[80px] md:px-5 md:pt-10 md:pb-[110px]"
        >
            <div
                class="grid grid-cols-1 items-start gap-7 lg:grid-cols-[minmax(0,0.85fr)_minmax(0,1.15fr)]"
            >
                <!-- Kolom Kiri: Kontak & Info Praktis -->
                <aside class="flex flex-col gap-[18px]">
                    <div
                        class="rounded-[20px] border border-slate-900/[0.07] bg-white px-5 py-6 shadow-[0_18px_45px_rgba(15,23,42,0.07)] sm:p-[30px]"
                    >
                        <span
                            class="mb-[22px] inline-flex h-[50px] w-[50px] items-center justify-center rounded-[14px] border border-[#2563eb]/15 bg-blue-50 text-[#2563eb]"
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
                            class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-transparent bg-[#2563eb] px-[22px] py-[13px] text-[14px] font-semibold text-white no-underline shadow-[0_12px_28px_rgba(37,99,235,0.24)] transition duration-300 ease-out hover:-translate-y-0.5 hover:bg-blue-700 sm:w-auto"
                        >
                            Open WhatsApp
                            <ArrowRight :size="16" :stroke-width="2" />
                        </a>
                    </div>

                    <!-- Info Penjemputan & Highlight -->
                    <div
                        class="flex flex-col gap-3.5 rounded-[20px] border border-slate-900/[0.07] bg-white px-5 py-5 text-[13.5px] text-slate-600 shadow-[0_10px_30px_rgba(15,23,42,0.04)]"
                    >
                        <div class="flex items-start gap-3">
                            <MapPin
                                :size="18"
                                :stroke-width="1.8"
                                class="mt-0.5 shrink-0 text-[#2563eb]"
                            />
                            <span>
                                <strong class="font-semibold text-slate-800"
                                    >Flexible Pick-up:</strong
                                >
                                Surabaya, Malang, Probolinggo, Banyuwangi, atau
                                Bali.
                            </span>
                        </div>
                        <div class="flex items-start gap-3">
                            <Users
                                :size="18"
                                :stroke-width="1.8"
                                class="mt-0.5 shrink-0 text-[#2563eb]"
                            />
                            <span>
                                <strong class="font-semibold text-slate-800"
                                    >Private & Flexible:</strong
                                >
                                Bisa berangkat mulai dari 2 orang hingga
                                rombongan.
                            </span>
                        </div>
                        <div class="flex items-start gap-3">
                            <CalendarCheck
                                :size="18"
                                :stroke-width="1.8"
                                class="mt-0.5 shrink-0 text-[#2563eb]"
                            />
                            <span>
                                <strong class="font-semibold text-slate-800"
                                    >Free Itinerary Draft:</strong
                                >
                                Konsultasi rute dan estimasi biaya tanpa
                                komitmen.
                            </span>
                        </div>
                    </div>
                </aside>

                <!-- Kolom Kanan: Quick Topic Cards -->
                <div
                    class="flex flex-col gap-5 rounded-[20px] border border-slate-900/[0.07] bg-white px-5 py-6 shadow-[0_18px_45px_rgba(15,23,42,0.07)] sm:p-8"
                >
                    <div>
                        <div
                            class="mb-1.5 inline-flex items-center gap-1.5 text-[12px] font-semibold tracking-wider text-[#2563eb] uppercase"
                        >
                            <Compass :size="14" :stroke-width="2" />
                            Quick Start
                        </div>
                        <h2
                            class="m-0 mb-2 text-[20px] font-semibold tracking-[-0.3px] text-slate-900"
                        >
                            What would you like to discuss?
                        </h2>
                        <p class="m-0 text-[14px] leading-[1.75] text-slate-500">
                            Pilih salah satu topik di bawah—kami sudah siapkan
                            pesan pembuka di WhatsApp supaya kamu tidak perlu
                            mengetik dari awal.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-3.5 sm:grid-cols-2">
                        <a
                            v-for="topic in quickTopics"
                            :key="topic.title"
                            :href="buildWaLink(topic.message)"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="group flex flex-col justify-between rounded-2xl border border-slate-200/80 bg-slate-50/70 p-4 text-left no-underline transition duration-200 hover:-translate-y-0.5 hover:border-[#2563eb]/40 hover:bg-blue-50/40 hover:shadow-md"
                        >
                            <div>
                                <div
                                    class="mb-2 flex items-center justify-between gap-2"
                                >
                                    <span
                                        class="text-[15px] font-semibold text-slate-900 group-hover:text-blue-700"
                                    >
                                        {{ topic.title }}
                                    </span>
                                    <span
                                        v-if="topic.tag"
                                        class="shrink-0 rounded-full bg-blue-100 px-2.5 py-0.5 text-[10.5px] font-semibold text-blue-700"
                                    >
                                        {{ topic.tag }}
                                    </span>
                                </div>
                                <p
                                    class="m-0 text-[13px] leading-[1.65] text-slate-500"
                                >
                                    {{ topic.desc }}
                                </p>
                            </div>

                            <div
                                class="mt-4 inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-[#2563eb]"
                            >
                                <Send :size="13" :stroke-width="2" />
                                Chat topik ini
                                <ArrowRight
                                    :size="13"
                                    :stroke-width="2"
                                    class="transition-transform duration-200 group-hover:translate-x-0.5"
                                />
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Bagian Bawah 1: Alur 3 Langkah (How It Works) -->
            <div class="mt-14">
                <div class="mb-7 text-center">
                    <h3
                        class="m-0 mb-2 text-[22px] font-bold tracking-[-0.4px] text-slate-900"
                    >
                        How planning works
                    </h3>
                    <p class="m-0 text-[14px] text-slate-500">
                        Tiga langkah sederhana dari ide sampai berangkat.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                    <div
                        v-for="step in steps"
                        :key="step.number"
                        class="rounded-[18px] border border-slate-900/[0.06] bg-white p-6 shadow-[0_10px_30px_rgba(15,23,42,0.04)]"
                    >
                        <span
                            class="mb-3 inline-block rounded-lg bg-blue-50 px-2.5 py-1 text-[12px] font-bold text-[#2563eb]"
                        >
                            STEP {{ step.number }}
                        </span>
                        <h4
                            class="m-0 mb-2 text-[16px] font-semibold text-slate-900"
                        >
                            {{ step.title }}
                        </h4>
                        <p class="m-0 text-[13.5px] leading-[1.7] text-slate-500">
                            {{ step.desc }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Bagian Bawah 2: FAQ (Paling Bawah Sebelum Penutup) -->
            <div class="mx-auto mt-16 max-w-[820px]">
                <div class="mb-7 text-center">
                    <h3
                        class="m-0 mb-2 text-[22px] font-bold tracking-[-0.4px] text-slate-900"
                    >
                        Frequently asked questions
                    </h3>
                    <p class="m-0 text-[14px] text-slate-500">
                        Jawaban singkat untuk pertanyaan yang paling sering
                        ditanyakan sebelum mulai chat.
                    </p>
                </div>

                <div class="flex flex-col gap-3">
                    <div
                        v-for="(item, index) in faqs"
                        :key="item.question"
                        class="overflow-hidden rounded-[16px] border border-slate-900/[0.07] bg-white shadow-[0_8px_24px_rgba(15,23,42,0.04)]"
                    >
                        <button
                            type="button"
                            :aria-expanded="openFaqIndex === index"
                            class="flex w-full cursor-pointer items-center justify-between gap-4 px-5 py-4 text-left transition hover:bg-slate-50/80 sm:px-6 sm:py-5"
                            @click="toggleFaq(index)"
                        >
                            <span
                                class="text-[15px] font-semibold text-slate-900"
                            >
                                {{ item.question }}
                            </span>
                            <ChevronDown
                                :size="18"
                                :stroke-width="2"
                                class="shrink-0 text-slate-400 transition-transform duration-200"
                                :class="{
                                    'rotate-180 text-[#2563eb]':
                                        openFaqIndex === index,
                                }"
                            />
                        </button>

                        <div
                            v-show="openFaqIndex === index"
                            class="border-t border-slate-100 px-5 pt-3.5 pb-5 text-[14px] leading-[1.75] text-slate-600 sm:px-6"
                        >
                            {{ item.answer }}
                        </div>
                    </div>
                </div>

                <div class="mt-7 text-center">
                    <a
                        :href="directWhatsappUrl"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 text-[14px] font-semibold text-[#2563eb] no-underline hover:text-blue-700 hover:underline"
                    >
                        Masih punya pertanyaan lain? Tanya langsung di WhatsApp
                        <ArrowRight :size="15" :stroke-width="2" />
                    </a>
                </div>
            </div>
        </div>
    </section>
</template>
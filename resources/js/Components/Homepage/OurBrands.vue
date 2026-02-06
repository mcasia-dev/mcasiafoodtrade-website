<script setup lang="ts">
import { computed, ref } from "vue";
import Galleria from "primevue/galleria";

const brands = ref([
    { name: "ABC", logo: "/images/brands/ABC/banner.png", url: "#" },
    { name: "DAISHO", logo: "/images/brands/DAISHO/banner.png", url: "#" },
    { name: "HENG", logo: "/images/brands/HENG/banner.png", url: "#" },
    { name: "KING CHEF", logo: "/images/brands/KING CHEF/banner.png", url: "#" },
    { name: "MEETU", logo: "/images/brands/MEETU/banner.png", url: "#" },
    { name: "MILCASA", logo: "/images/brands/MILCASA/banner.png", url: "#" },
    { name: "OTAFUKU", logo: "/images/brands/OTAFUKU/banner.png", url: "#" },
    { name: "OXFORD", logo: "/images/brands/OXFORD/banner.png", url: "#" },
    { name: "OZAKI", logo: "/images/brands/OZAKI/banner.png", url: "#" },
    { name: "SEA CHEF", logo: "/images/brands/SEA CHEF/banner.png", url: "#" },
    { name: "UM-MAMI", logo: "/images/brands/UM-MAMI/banner.png", url: "#" },
]);

const responsiveOptions = [
    {
        breakpoint: "1024px",
        numVisible: 2,
        numScroll: 1,
    },
    {
        breakpoint: "640px",
        numVisible: 1,
        numScroll: 1,
    },
];

const chunk = (items: typeof brands.value, size: number) => {
    const chunks: typeof brands.value[] = [];
    for (let i = 0; i < items.length; i += size) {
        chunks.push(items.slice(i, i + size));
    }
    return chunks;
};

const brandSlides = computed(() => chunk(brands.value, 6));
</script>
<template>
    <section class="relative overflow-hidden bg-[#F8F3E9] py-24 text-slate-900">
        <div
            class="pointer-events-none absolute -left-24 top-10 h-72 w-72 rounded-full bg-amber-200/60 blur-3xl"
            aria-hidden="true"
        ></div>
        <div
            class="pointer-events-none absolute -right-32 bottom-0 h-80 w-80 rounded-full bg-emerald-200/60 blur-3xl"
            aria-hidden="true"
        ></div>

        <div class="container mx-auto px-6 md:px-16 relative z-10">
            <div class="grid lg:grid-cols-[1.05fr_1fr] gap-12 items-center">
                <div class="order-1 lg:order-1">
                    <div
                        class="inline-flex items-center gap-2 rounded-full border border-slate-300/70 bg-white/70 px-4 py-1 text-xs uppercase tracking-[0.3em] text-slate-600"
                        data-aos="fade-up"
                        data-aos-delay="0"
                        data-aos-duration="800"
                    >
                        Our Brands
                    </div>
                    <h2
                        class="mt-4 text-4xl md:text-5xl font-semibold leading-tight"
                        data-aos="fade-up"
                        data-aos-delay="100"
                        data-aos-duration="800"
                    >
                        Crafted partners, curated flavors.
                    </h2>
                    <p
                        class="mt-4 max-w-xl text-base md:text-lg text-slate-700"
                        data-aos="fade-up"
                        data-aos-delay="200"
                        data-aos-duration="800"
                    >
                        From heritage pantry staples to modern culinary innovators, our
                        collection spans trusted names across Asia and beyond.
                    </p>
                    <div
                        class="mt-8 flex flex-wrap items-center gap-6 text-sm text-slate-700"
                        data-aos="fade-up"
                        data-aos-delay="300"
                        data-aos-duration="800"
                    >
                        <div class="flex items-baseline gap-2">
                            <span class="text-2xl font-semibold text-slate-900">{{
                                brands.length
                            }}</span>
                            <span class="uppercase tracking-[0.2em] text-xs text-slate-600"
                                >brands</span
                            >
                        </div>
                        <div class="h-6 w-px bg-slate-300"></div>
                        <div class="uppercase tracking-[0.2em] text-xs text-slate-600">
                            premium imports
                        </div>
                    </div>
                </div>

                <div class="order-2 lg:order-2">
                    <div
                        class="rounded-[2rem] bg-gradient-to-br from-amber-300/70 via-orange-200/60 to-emerald-200/70 p-1 shadow-[0_30px_80px_-40px_rgba(15,23,42,0.45)]"
                        data-aos="fade-up"
                        data-aos-delay="0"
                        data-aos-duration="800"
                    >
                        <div
                            class="rounded-[1.9rem] border border-white/60 bg-white/90 p-5 backdrop-blur"
                        >
                            <div class="mb-4 flex items-center justify-between">
                                <div class="text-sm font-semibold text-slate-900">
                                    Featured Brand Lineup
                                </div>
                                <div class="text-xs uppercase tracking-[0.2em] text-slate-500">
                                    rotating
                                </div>
                            </div>
                            <Galleria
                                :value="brandSlides"
                                :numVisible="1"
                                :responsiveOptions="responsiveOptions"
                                :circular="true"
                                :autoPlay="true"
                                :transitionInterval="6500"
                                :showItemNavigators="false"
                                :showIndicators="true"
                                :showThumbnails="false"
                                containerStyle="max-width: 100%;"
                            >
                                <template #item="{ item }">
                                    <div
                                        class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white"
                                    >
                                        <div
                                            class="grid grid-cols-3 divide-x divide-y divide-slate-100"
                                        >
                                            <div
                                                v-for="brand in item"
                                                :key="brand.name"
                                                class="group flex flex-col items-center justify-center gap-3 p-6 sm:p-8"
                                            >
                                                <a
                                                    :href="brand.url"
                                                    class="flex items-center justify-center"
                                                >
                                                    <img
                                                        :src="brand.logo"
                                                        :alt="brand.name"
                                                        class="h-14 w-auto object-contain transition-transform duration-200 group-hover:scale-105 sm:h-16 md:h-20"
                                                    />
                                                </a>
                                                <span
                                                    class="text-xs uppercase tracking-[0.25em] text-slate-500"
                                                >
                                                    {{ brand.name }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </Galleria>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

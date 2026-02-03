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
    <section class="relative overflow-hidden py-24 bg-white text-slate-900">
        <div class="container mx-auto px-6 md:px-16 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="order-2 lg:order-1">
                    <div
                        class="relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-4 shadow-lg"
                        data-aos="fade-up"
                        data-aos-delay="0"
                        data-aos-duration="800"
                    >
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
                                <div class="overflow-hidden bg-white">
                                    <div class="grid grid-cols-3 divide-x divide-y divide-slate-100">
                                        <div
                                            v-for="brand in item"
                                            :key="brand.name"
                                            class="flex items-center justify-center p-6 sm:p-8"
                                        >
                                            <a
                                                :href="brand.url"
                                                class="group flex items-center justify-center"
                                            >
                                                <img
                                                    :src="brand.logo"
                                                    :alt="brand.name"
                                                    class="h-14 w-auto object-contain transition-transform duration-200 group-hover:scale-105 sm:h-16 md:h-20"
                                                />
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </Galleria>
                    </div>
                </div>

                <div class="order-1 lg:order-2">
                    <div
                        class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-3 py-1 text-xs uppercase tracking-[0.2em] text-slate-600"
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
                        Meet Our Brands
                    </h2>
                </div>
            </div>
        </div>
    </section>
</template>

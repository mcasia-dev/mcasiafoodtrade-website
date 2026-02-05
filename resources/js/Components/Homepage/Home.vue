<script setup lang="ts">
import { computed, onBeforeUnmount, ref, watch } from "vue";

const props = defineProps<{
    homepageBanners: any;
}>();

const fallbackHeroImages = [
    "/images/home/homepage-banner-1.png",
    "/images/home/homepage-banner-2.png",
    "/images/home/homepage-banner-3.png",
];

const heroImages = computed<string[]>(() => {
    const fromProps =
        props.homepageBanners
            ?.map((banner: any) => banner?.media?.[0]?.original_url)
            .filter(Boolean) ?? [];

    return fromProps.length > 0 ? fromProps : fallbackHeroImages;
});

const currentHeroImage = ref("");
let heroTimer: number | undefined;
let heroIndex = 0;

const startHeroRotation = () => {
    if (heroTimer) {
        window.clearInterval(heroTimer);
        heroTimer = undefined;
    }

    if (heroImages.value.length === 0) {
        currentHeroImage.value = "";
        return;
    }

    heroIndex = 0;
    currentHeroImage.value = heroImages.value[0];

    if (heroImages.value.length > 1) {
        heroTimer = window.setInterval(() => {
            heroIndex = (heroIndex + 1) % heroImages.value.length;
            currentHeroImage.value = heroImages.value[heroIndex];
        }, 5000);
    }
};

watch(heroImages, startHeroRotation, { immediate: true });

onBeforeUnmount(() => {
    if (heroTimer) {
        window.clearInterval(heroTimer);
    }
});
</script>

<template>
    <section class="relative text-white overflow-hidden h-screen">
        <img
            :src="currentHeroImage"
            alt=""
            class="absolute inset-0 w-full h-full object-cover z-0 hero-fade"
            :key="currentHeroImage"
        />

        <div
            class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/45 to-black/30 z-10"
        ></div>

        <div class="relative z-20 h-full">
            <div class="h-full">
                <div class="max-w-6xl mx-auto h-full px-6 md:px-10">
                    <div class="h-full flex items-center">
                        <div class="max-w-2xl text-left">
                            <div
                                class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/30 px-3 py-1 text-xs uppercase tracking-[0.2em] text-white/80 shine-pill"
                                data-aos="fade-up"
                                data-aos-delay="0"
                                data-aos-duration="800"
                            >
                                Premium Asian Goods
                            </div>
                            <h1
                                class="text-header mb-6 leading-tight shine-text py-2"
                                data-aos="fade-up"
                                data-aos-delay="0"
                                data-aos-duration="800"
                            >
                                Home To Your Asian Cravings
                            </h1>
                            <p
                                class="text-content mb-10 text-white/80"
                                data-aos="fade-up"
                                data-aos-delay="200"
                                data-aos-duration="800"
                            >
                                Lorem ipsum dolor sit amet consectetur
                                adipisicing elit. Perspiciatis, magnam
                                perferendis suscipit libero reprehenderit enim
                                incidunt omnis saepe voluptatem quod dolores
                                error, placeat aliquid animi at nemo excepturi
                                sed aperiam?
                            </p>

                            <div
                                class="flex flex-col sm:flex-row items-start gap-4"
                                data-aos="fade-up"
                                data-aos-delay="400"
                                data-aos-duration="800"
                            >
                                <button
                                    class="bg-white text-gray-900 text-regular px-8 py-3 rounded-full font-semibold hover:bg-white/90 transition-colors"
                                >
                                    Explore more
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
@keyframes heroFadeIn {
    from {
        opacity: 0.1;
        transform: scale(1.01);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

.hero-fade {
    animation: heroFadeIn 1600ms ease-in-out;
    will-change: opacity, transform;
}
</style>

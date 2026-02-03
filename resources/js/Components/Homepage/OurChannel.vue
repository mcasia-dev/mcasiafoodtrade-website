<script setup lang="ts">
import { Link } from "@inertiajs/vue3";
</script>
<template>
    <section class="relative overflow-hidden py-24 bg-white text-slate-900">
        <div class="container mx-auto px-6 md:px-16 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="order-2 lg:order-1">
                    <div
                        class="inline-flex items-center gap-2 rounded-full border border-slate-200 px-3 py-1 text-xs uppercase tracking-[0.2em] text-slate-600"
                        data-aos="fade-up"
                        data-aos-delay="0"
                        data-aos-duration="800"
                    >
                        Building Strong Partnerships
                    </div>
                    <h2
                        class="mt-4 text-4xl md:text-5xl font-semibold leading-tight"
                        data-aos="fade-up"
                        data-aos-delay="100"
                        data-aos-duration="800"
                    >
                        Our Channel
                    </h2>
                    <p
                        class="mt-5 text-base md:text-lg text-slate-600"
                        data-aos="fade-up"
                        data-aos-delay="200"
                        data-aos-duration="800"
                    >
                        We take pride in building strong and lasting
                        partnerships that bring high-quality food products
                        closer to consumers. Our distribution channels are
                        strategically developed to ensure efficiency,
                        consistency, and excellence from sourcing premium goods
                        to delivering them to retail shelves, foodservice
                        establishments, and institutional clients nationwide.
                    </p>

                    <div
                        class="mt-10 grid grid-cols-1 sm:grid-cols-3 gap-6"
                        data-aos="fade-up"
                        data-aos-delay="400"
                        data-aos-duration="800"
                    >
                        <Link
                            href="/"
                            class="custom-border text-center border border-red-500 px-8 py-3 text-sm font-medium text-red-600 transition-colors duration-200 hover:border-red-700 hover:bg-red-500 hover:text-white"
                        >
                            Learn More
                        </Link>
                    </div>
                </div>

                <div class="order-1 lg:order-2">
                    <div
                        class="relative overflow-hidden rounded-3xl border border-slate-200 bg-white p-3 shadow-lg"
                        data-aos="fade-up"
                        data-aos-delay="0"
                        data-aos-duration="800"
                    >
                        <img
                            src="/images/home/our-channel-banner.png"
                            alt="Our Impact"
                            class="h-[360px] w-full rounded-2xl object-cover"
                        />
                        <div
                            class="absolute bottom-4 left-4 rounded-full bg-white px-4 py-2 text-xs font-semibold text-slate-900 shadow-sm"
                        >
                            Quality you can taste
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

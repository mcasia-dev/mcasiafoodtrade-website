<script setup lang="ts">
import Home from "@/Components/Homepage/Home.vue";
import GuestLayout from "@/Layouts/GuestLayout.vue";
import OurImpact from "@/Components/Homepage/OurImpact.vue";
import OurBrands from "@/Components/Homepage/OurBrands.vue";
import OurChannel from "@/Components/Homepage/OurChannel.vue";
</script>
<template>
    <GuestLayout>
        <main>
            <Home />
            <OurImpact />
            <OurBrands />
            <OurChannel />
            <!-- <MaximizeYourKitchenProfit :is-desktop="isDesktop" />
            <Profit :is-desktop="isDesktop" />
            <Precision :is-desktop="isDesktop" />
            <Feature />
            <Testimony :testimonials="props.testimonials" />
            <TransformYourKitchen />
            <NewsLetter /> -->
        </main>
    </GuestLayout>
</template>

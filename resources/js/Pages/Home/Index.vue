<script setup lang="ts">
import Home from "@/Components/Homepage/Home.vue";
import GuestLayout from "@/Layouts/GuestLayout.vue";
import OurImpact from "@/Components/Homepage/OurImpact.vue";
import OurBrands from "@/Components/Homepage/OurBrands.vue";
import OurChannel from "@/Components/Homepage/OurChannel.vue";

const props = defineProps<{
    homepageBanners: any;
}>();
</script>
<template>
    <GuestLayout>
        <main>
            <Home :homepage-banners="props.homepageBanners" />
            <OurImpact />
            <OurChannel />
            <OurBrands />
        </main>
    </GuestLayout>
</template>

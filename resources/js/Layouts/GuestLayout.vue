<script setup lang="ts">
import Footer from "@/Components/Footer.vue";
import Nav from "@/Components/Nav.vue";
import { Head } from "@inertiajs/vue3";
import { Toast } from "primevue";

const props = defineProps<{
    title?: string;
}>();
</script>

<template>
    <Head :title="props.title"/>

    <Nav />
    <div class="mx-auto">
        <slot />
    </div>

    <Toast />

    <Footer />
</template>

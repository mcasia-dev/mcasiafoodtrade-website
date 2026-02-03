<script setup lang="ts">
import { Link } from "@inertiajs/vue3";

defineProps<{
    type?: any;
    href?: string;
}>();
</script>

<template>
    <Link
        v-if="href"
        :href="href"
        class="bg-black border border-black text-white text-regular px-6 py-2 rounded-md hover:bg-transparent hover:text-black transition-all duration-300 ease-in-out"
    >
        <slot />
    </Link>
    <button
        v-else
        :type="type"
        class="bg-black border border-black text-white text-regular px-6 py-2 rounded-md hover:bg-transparent hover:text-black transition-all duration-300 ease-in-out"
    >
        <slot />
    </button>
</template>

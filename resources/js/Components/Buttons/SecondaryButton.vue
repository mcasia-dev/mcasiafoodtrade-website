<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
defineProps<{
    type?: string;
    href?: string;
}>();
</script>

<template>
    <Link
        v-if="href"
        :href="href"
        class="border border-gray-900 text-gray-900 text-regular px-6 py-2 rounded-md hover:bg-gray-900 hover:text-white transition-colors"
    >
        <slot />
    </Link>
    <button
        v-else
        :type="type"
        class="border border-gray-900 text-gray-900 text-regular px-6 py-2 rounded-md hover:bg-gray-900 hover:text-white transition-colors"
    >
        <slot />
    </button>
</template>

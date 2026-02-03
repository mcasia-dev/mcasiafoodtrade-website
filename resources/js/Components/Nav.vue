<script setup lang="ts">
import { Link } from "@inertiajs/vue3";
import PrimaryButton from "./Buttons/PrimaryButton.vue";
import SecondaryButton from "./Buttons/SecondaryButton.vue";
import { ref } from "vue";
import OpenMenuIcon from "./Icons/OpenMenuIcon.vue";
import CloseMenuIcon from "./Icons/CloseMenuIcon.vue";
import MobileNav from "./MobileNav.vue";
import ShoppingCartIcon from "@Components/Icons/ShoppingCartIcon.vue";
import MagnifyingGlassIcon from "@Components/Icons/MagnifyingGlassIcon.vue";

const show = ref(false);

const closeMenu = () => {
    show.value = false;
};
</script>

<template>
    <nav class="w-full border px-8 md:px-16">
        <div class="flex justify-between items-center py-2 gap-4">
            <div class="flex justify-between items-center gap-2 w-full">
                <Link href="/" class="flex items-center px-0 md:px-8">
                    <img
                        src="/images/logo.png"
                        alt="McAsia Foodtrade Logo"
                        class="w-8 md:w-auto h-auto md:h-16"
                    />
                </Link>

                <!-- <div
                    v-for="(link, linkKey) in navLinks"
                    :key="linkKey"
                    class="hidden md:flex gap-5 px-4 items-center"
                >
                    <Link :href="link.url" class="hover:text-primary-base">{{
                        link.title
                    }}</Link>
                </div> -->
                <div class="flex flex-col gap-5">
                    <div class="hidden md:flex gap-5 items-center">
                        <div
                            class="flex flex-row justify-end items-center w-full gap-5 font-medium"
                        >
                            <div>info@mcasiafoodtrade.ph</div>

                            <div class="border border-r border-black h-4" />
                            <span>+1 234 567 890</span>

                            <button type="button">
                                <MagnifyingGlassIcon />
                            </button>

                            <Link
                                href="https://mcasiamart.ph/"
                                class="flex gap-2 items-center"
                            >
                                <ShoppingCartIcon class="w-6 h-6" />

                                <span>Shop Online</span>
                            </Link>
                        </div>
                    </div>

                    <div class="hidden md:flex gap-5 justify-end items-center">
                        <SecondaryButton href="/login">
                            Get In Touch
                        </SecondaryButton>
                    </div>
                </div>
            </div>

            <div class="flex md:hidden">
                <button
                    type="button"
                    class="inline-flex items-center justify-center p-2 w-10 h-10 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-gray-200"
                    @click="show = !show"
                >
                    <span class="sr-only">Open main menu</span>
                    <OpenMenuIcon v-if="!show" class="w-6 h-6" />
                    <CloseMenuIcon v-else class="w-6 h-6" />
                </button>
            </div>
        </div>
    </nav>

    <MobileNav :show="show" @close-menu="closeMenu" />
</template>

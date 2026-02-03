<script setup lang="ts">
// import FacebookIcon from "./Icons/FacebookIcon.vue";
// import InstagramIcon from "./Icons/InstagramIcon.vue";
// import LinkedinIcon from "./Icons/LinkedinIcon.vue";
// import TiktokIcon from "./Icons/TiktokIcon.vue";
// import helpfulLinks from "@/Data/helpful-links.json";
// import resources from "@/Data/resources.json";
// import foodCostings from "@/Data/food-costings.json";
// import { Link } from "@inertiajs/vue3";
// import SnackIcon from "@Components/Icons/Snack.vue";

// const socials = [
//     {
//         icon: FacebookIcon,
//         url: "#",
//     },
//     {
//         icon: InstagramIcon,
//         url: "#",
//     },
//     {
//         icon: TiktokIcon,
//         url: "#",
//     },
//     {
//         icon: LinkedinIcon,
//         url: "#",
//     },
// ];

// const year = new Date().getFullYear();
</script>

<template>
    <!-- <footer
        class="bg-white border-t border-gray-200 py-16 font-inter-tight px-10"
    >
        <div class="container mx-auto px-6">
            <div
                class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-5 mb-8"
            >
                <div>
                    <Link href="/" class="flex items-center px-8">
                        <SnackIcon class="w-12 h-12" />
                    </Link>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">
                        FoodCosting
                    </h3>
                    <p class="text-gray-600 text-small">
                        Transform your kitchen operations with our comprehensive
                        cost management platform.
                    </p>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-4">
                        Helpful Links
                    </h4>
                    <ul class="space-y-2">
                        <li
                            v-for="(
                                helpfulLink, helpfulLinkKey
                            ) in helpfulLinks"
                            :key="helpfulLinkKey"
                        >
                            <a
                                :href="helpfulLink.url"
                                class="text-gray-600 hover:text-gray-900"
                            >
                                {{ helpfulLink.title }}
                            </a>
                        </li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-4">Resources</h4>
                    <ul class="space-y-2">
                        <li
                            v-for="(resource, resourceKey) in resources"
                            :key="resourceKey"
                        >
                            <Link
                                :href="resource.url"
                                class="text-gray-600 hover:text-gray-900"
                            >
                                {{ resource.title }}
                            </Link>
                        </li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 mb-4">
                        Why FoodCosting
                    </h4>
                    <ul class="space-y-2">
                        <li
                            v-for="(
                                foodCosting, foodCostingKey
                            ) in foodCostings"
                            :key="foodCostingKey"
                        >
                            <a
                                :href="foodCosting.url"
                                class="text-gray-600 hover:text-gray-900"
                            >
                                {{ foodCosting.title }}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <div
                class="border-t border-gray-200 pt-8 flex flex-col md:flex-row justify-between items-center"
            >
                <p class="text-gray-600 text-small">
                    © {{ year }} FoodCosting. All rights reserved.
                </p>
                <div class="flex gap-4 mt-4 md:mt-0">
                    <a
                        v-for="(social, socialKey) in socials"
                        :key="socialKey"
                        :href="social.url"
                        class="text-gray-400 hover:text-gray-600"
                    >
                        <component
                            :is="social.icon"
                            class="w-6 h-6 hover:fill-primary-base"
                        />
                    </a>
                </div>
            </div>
        </div>
    </footer> -->
</template>

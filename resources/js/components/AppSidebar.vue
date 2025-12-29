<script setup lang="ts">
import NavFooter from '@/components/NavFooter.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarGroup,
    SidebarGroupLabel,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import {
    addStaff,
    addStock,
    allProducts,
    breedingAndProduction,
    cropList,
    cropSchedule,
    dashboard,
    farmMap,
    fertilizerAndWatering,
    harvestRecords,
    healthRecords,
    incomeVsCost,
    livestockList,
    livestockSchedule,
    reports,
    sellProducts,
    staffOverview,
    stockList,
} from '@/routes';
import { type NavItem } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import {
    BarChart3,
    Beef,
    BookOpen,
    Boxes,
    Folder,
    LayoutGrid,
    LucideShoppingBasket,
    Map,
    Sprout,
    Users,
} from 'lucide-vue-next';
import AppLogo from './AppLogo.vue';

import { onMounted, reactive, watch } from 'vue';

const page = usePage();

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'Livestock',
        icon: Beef,
        children: [
            { title: 'Livestock List', href: livestockList() },
            { title: 'Livestock Schedule', href: livestockSchedule() },
            { title: 'Health Records', href: healthRecords() },
            { title: 'Breeding & Production', href: breedingAndProduction() },
        ],
    },

    {
        title: 'Crop',
        icon: Sprout,
        children: [
            { title: 'Crop List', href: cropList() },
            { title: 'Crop Schedule', href: cropSchedule() },
            { title: 'Fertilizer & Watering', href: fertilizerAndWatering() },
            { title: 'Harvest Records', href: harvestRecords() },
        ],
    },

    {
        title: 'Market',
        icon: LucideShoppingBasket,
        children: [
            { title: 'All Products', href: allProducts() },
            { title: 'Sell Products', href: sellProducts() },
        ],
    },

    {
        title: 'Inventory',
        icon: Boxes,
        children: [
            { title: 'Stock List', href: stockList() },
            { title: 'Add Stock', href: addStock() },
        ],
    },

    {
        title: 'Staff',
        icon: Users,
        children: [
            { title: 'Staff Overview', href: staffOverview() },
            { title: 'Add Staff', href: addStaff() },
        ],
    },

    {
        title: 'Analytic',
        icon: BarChart3,
        children: [
            { title: 'Income VS Cost', href: incomeVsCost() },
            { title: 'Reports', href: reports() },
        ],
    },
    {
        title: 'Farm Map',
        href: farmMap(),
        icon: Map,
    },
];

const footerNavItems: NavItem[] = [
    {
        title: 'Github Repo',
        href: 'https://github.com/laravel/vue-starter-kit',
        icon: Folder,
    },
    {
        title: 'Documentation',
        href: 'https://laravel.com/docs/starter-kits#vue',
        icon: BookOpen,
    },
];

// --- NEW: track open/closed state per dropdown (keyed by item.title) ---
const openMap = reactive<Record<string, boolean>>({});

const initOpenMap = () => {
    mainNavItems.forEach((item) => {
        if (item.children) {
            // open the dropdown if any child matches current page URL
            openMap[item.title] =
                item.children.some((child) => child.href === page.url) ?? false;
        }
    });
};

onMounted(() => {
    initOpenMap();
});

// keep dropdowns in sync with navigation: ensure the dropdown containing the active route stays open
watch(
    () => page.url,
    () => {
        initOpenMap();
    },
);

const toggleOpen = (title: string) => {
    openMap[title] = !openMap[title];
};
</script>

<template>
    <!-- Wrap everything in the Sidebar component and fix its width so it doesn't expand to fill the page -->
    <Sidebar class="w-64 flex-shrink-0">
        <SidebarHeader class="px-4 py-3">
            <AppLogo />
        </SidebarHeader>

        <SidebarContent class="px-0">
            <SidebarGroup class="px-2 py-0">
                <SidebarGroupLabel>Platform</SidebarGroupLabel>

                <SidebarMenu>
                    <SidebarMenuItem
                        v-for="item in mainNavItems"
                        :key="item.title"
                    >
                        <!-- Inline dropdown implementation for items with children -->
                        <template v-if="item.children">
                            <!-- Parent button toggles the dropdown; don't auto-close on child click -->
                            <SidebarMenuButton
                                @click.prevent="toggleOpen(item.title)"
                                :is-active="
                                    item.children.some(
                                        (c) => c.href === page.url,
                                    )
                                "
                                class="flex w-full items-center justify-between"
                            >
                                <span class="flex items-center gap-2">
                                    <component
                                        :is="item.icon"
                                        class="h-5 w-5"
                                    />
                                    <span>{{ item.title }}</span>
                                </span>
                                <!-- caret/indicator -->
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    :class="{
                                        'rotate-90': openMap[item.title],
                                    }"
                                    class="h-4 w-4 transform transition-transform"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 5l7 7-7 7"
                                    />
                                </svg>
                            </SidebarMenuButton>

                            <!-- Children: render as real Inertia Links; don't change openMap on click -->
                            <SidebarMenu
                                class="pl-6"
                                v-show="openMap[item.title]"
                            >
                                <SidebarMenuItem
                                    v-for="child in item.children"
                                    :key="child.title"
                                >
                                    <SidebarMenuButton
                                        as-child
                                        :is-active="child.href === page.url"
                                    >
                                        <Link
                                            :href="child.href"
                                            class="flex items-center gap-2"
                                        >
                                            <span class="h-5 w-5" />
                                            <!-- placeholder to align with parent icons -->
                                            <span class="whitespace-nowrap">{{
                                                child.title
                                            }}</span>
                                        </Link>
                                    </SidebarMenuButton>
                                </SidebarMenuItem>
                            </SidebarMenu>
                        </template>

                        <!-- Normal single link -->
                        <template v-else>
                            <SidebarMenuButton
                                as-child
                                :is-active="item.href === page.url"
                            >
                                <Link
                                    :href="item.href"
                                    class="flex items-center gap-2"
                                >
                                    <component
                                        :is="item.icon"
                                        class="h-5 w-5"
                                    />
                                    <span>{{ item.title }}</span>
                                </Link>
                            </SidebarMenuButton>
                        </template>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarGroup>
        </SidebarContent>

        <SidebarFooter class="px-4 py-3">
            <NavFooter :items="footerNavItems" />
        </SidebarFooter>
    </Sidebar>
</template>

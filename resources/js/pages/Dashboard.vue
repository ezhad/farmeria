<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';

interface Stats {
    crops: number;
    livestock: number;
    income: string | number;
    inventory: number;
}
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
    },
];

defineProps<{
    stats: Stats;
    recentActivities: string[];
}>();
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="space-y-6 p-6">
            <!-- Page Title -->
            <div>
                <h1 class="text-2xl font-bold">🌾 Farmeria Dashboard</h1>
                <p class="text-gray-500">Farm overview & management</p>
            </div>

            <!-- KPI CARDS -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl bg-white p-4 shadow">
                    <h3 class="text-sm text-gray-500">Total Crops</h3>
                    <p class="text-2xl font-bold">{{ stats.crops }}</p>
                </div>

                <div class="rounded-xl bg-white p-4 shadow">
                    <h3 class="text-sm text-gray-500">Livestock</h3>
                    <p class="text-2xl font-bold">{{ stats.livestock }}</p>
                </div>

                <div class="rounded-xl bg-white p-4 shadow">
                    <h3 class="text-sm text-gray-500">Monthly Income</h3>
                    <p class="text-2xl font-bold">RM {{ stats.income }}</p>
                </div>

                <div class="rounded-xl bg-white p-4 shadow">
                    <h3 class="text-sm text-gray-500">Inventory Items</h3>
                    <p class="text-2xl font-bold">{{ stats.inventory }}</p>
                </div>
            </div>

            <!-- QUICK ACTIONS -->
            <div>
                <h2 class="mb-3 text-lg font-semibold">Quick Actions</h2>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <a
                        href="/resources/js/pages/crop/CropList.vue"
                        class="rounded-xl border bg-green-50 p-4 hover:bg-green-100"
                    >
                        🌱 Crop Management
                    </a>

                    <a
                        href="/resources/js/pages/livestock/LivestockList.vue"
                        class="rounded-xl border bg-blue-50 p-4 hover:bg-blue-100"
                    >
                        🐄 Livestock Management
                    </a>

                    <a
                        href="/resources/js/pages/inventory/StockList.vue"
                        class="rounded-xl border bg-yellow-50 p-4 hover:bg-yellow-100"
                    >
                        📦 Inventory
                    </a>

                    <a
                        href="/resources/js/pages/sales/SalesProducts.vue"
                        class="rounded-xl border bg-purple-50 p-4 hover:bg-purple-100"
                    >
                        🧾 Sales & Market
                    </a>

                    <a
                        href="/resources/js/pages/staff/StaffOverview.vue"
                        class="rounded-xl border bg-pink-50 p-4 hover:bg-pink-100"
                    >
                        👨‍🌾 Staff & Workers
                    </a>

                    <a
                        href="/resources/js/pages/FarmMap.vue"
                        class="rounded-xl border bg-teal-50 p-4 hover:bg-teal-100"
                    >
                        📍 Farm Map
                    </a>
                </div>
            </div>

            <!-- FARM OVERVIEW -->
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                <!-- Recent Activity -->
                <div class="rounded-xl bg-white p-4 shadow lg:col-span-2">
                    <h2 class="mb-3 font-semibold">Recent Activity</h2>

                    <ul class="space-y-2 text-sm">
                        <li
                            v-for="(activity, index) in recentActivities"
                            :key="index"
                        >
                            • {{ activity }}
                        </li>
                    </ul>
                </div>

                <!-- Summary -->
                <div class="rounded-xl bg-white p-4 shadow">
                    <h2 class="mb-3 font-semibold">Farm Summary</h2>
                    <p class="text-sm text-gray-600">
                        This dashboard provides real-time insights into farm
                        operations, livestock health, crop productivity, and
                        financial performance.
                    </p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

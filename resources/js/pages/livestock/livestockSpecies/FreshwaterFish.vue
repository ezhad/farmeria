<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { livestockList, livestockSpecies } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';

const props = defineProps<{
    species: string;
}>();

const speciesTitle = 'Freshwater Fish';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Livestock List',
        href: livestockList(),
    },
    {
        title: speciesTitle,
        href: livestockSpecies('freshwater-fish'),
    },
];
</script>

<template>
    <Head :title="speciesTitle" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="m-4">
            <div class="rounded-xl bg-white p-6 shadow-md">
                <div class="mb-6 flex items-center gap-6">
                    <img
                        src="/images/livestock/freshwater-fish.png"
                        alt="Freshwater Fish"
                        class="h-24 w-24 object-contain"
                    />
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">
                            {{ speciesTitle }}
                        </h1>
                        <p class="text-gray-600">
                            Manage your freshwater fish livestock
                        </p>
                    </div>
                </div>

                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-lg bg-blue-50 p-4 text-center">
                        <div class="text-3xl font-bold text-blue-600">20</div>
                        <div class="text-sm text-gray-600">Total</div>
                    </div>
                    <div class="rounded-lg bg-green-50 p-4 text-center">
                        <div class="text-3xl font-bold text-green-600">8</div>
                        <div class="text-sm text-gray-600">Males</div>
                    </div>
                    <div class="rounded-lg bg-pink-50 p-4 text-center">
                        <div class="text-3xl font-bold text-pink-600">7</div>
                        <div class="text-sm text-gray-600">Females</div>
                    </div>
                    <div class="rounded-lg bg-yellow-50 p-4 text-center">
                        <div class="text-3xl font-bold text-yellow-600">5</div>
                        <div class="text-sm text-gray-600">Juvenile</div>
                    </div>
                </div>

                <div class="mt-8">
                    <h2 class="mb-4 text-xl font-semibold text-gray-900">
                        Individual Animals
                    </h2>
                    <p class="text-gray-500">
                        Animal list will be displayed here...
                    </p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

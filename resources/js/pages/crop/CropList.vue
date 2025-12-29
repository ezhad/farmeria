<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { cropList } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import PlaceholderPattern from '../../components/PlaceholderPattern.vue';
import ListOfCards from '@/components/ListOfCards.vue';


const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Crop List',
        href: cropList(),
    },
];
</script>

<template>
    <Head title="Crop" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="flex h-full flex-1 flex-row gap-4 overflow-x-auto rounded-xl p-4"
        >
            <div class="flex-none w-1/3 min-w-[320px] relative overflow-hidden rounded-xl border border-sidebar-border/50 dark:border-sidebar-border">
                <PlaceholderPattern />
            </div>
            <div class=" flex-1 flex item-start">
                <ListOfCards class="w-full"/>
            </div>

        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import ListOfCards from '@/components/ListOfCards.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { livestockList } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import type { DateValue } from '@internationalized/date';
import { fromDate, getLocalTimeZone } from '@internationalized/date';
import { ref } from 'vue';
import PlaceholderPattern from '../../components/PlaceholderPattern.vue';

const date = ref(fromDate(new Date(), getLocalTimeZone())) as Ref<DateValue>;
const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Livestock List',
        href: livestockList(),
    },
];
</script>

<template>
    <Head title="Livestock List" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="flex h-full flex-1 flex-row gap-4 overflow-x-auto rounded-xl p-4"
        >
            <div
                class="relative w-1/3 min-w-[320px] flex-none overflow-hidden rounded-xl border border-sidebar-border/50 dark:border-sidebar-border"
            >
                <PlaceholderPattern />
            </div>
            <div class="item-start flex flex-1">
                <ListOfCards class="w-full" />
            </div>
        </div>
    </AppLayout>
</template>

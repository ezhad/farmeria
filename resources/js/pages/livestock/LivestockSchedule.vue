<script setup lang="ts">
import { CalendarDate } from '@internationalized/date';
import ListOfCards from '@/components/ListOfCards.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Calendar } from '@/components/ui/calendar';
import PlaceholderPattern from '@/components/PlaceholderPattern.vue';
import { Head } from '@inertiajs/vue3';
import type { BreadcrumbItem } from '@/types';
import { livestockSchedule } from '@/routes';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Livestock Schedule',
        href: livestockSchedule(),
    },
];
</script>

<template>
    <Head title="Livestock Schedule" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
        >
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                <div
                    class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
                >
                    <PlaceholderPattern />
                </div>
                <div
                    class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
                >
                    <PlaceholderPattern />
                </div>
                <div
                    class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
                >
                    <PlaceholderPattern />
                </div>
            </div>
            <div
                class="relative min-h-[100vh] flex-1 rounded-xl border border-sidebar-border/70 p-4 md:min-h-min dark:border-sidebar-border"
            >
                Feeding Schedule
                <Calendar
                    v-model="date"
                    class="rounded-md border shadow-sm"
                    layout="month-and-year"
                    :min-value="new CalendarDate(1925, 1, 1)"
                    :max-value="new CalendarDate(2035, 1, 1)"
                />
            </div>
        </div>
    </AppLayout>
</template>

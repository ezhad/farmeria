<script setup lang="ts">
import Calendar from '@/components/Calendar.vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AppLayout from '@/layouts/AppLayout.vue';
import { livestockList, livestockSpecies } from '@/routes';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import { Plus } from 'lucide-vue-next';

const props = defineProps<{
    species: string;
}>();

const speciesTitle = 'Cattle';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Livestock List',
        href: livestockList(),
    },
    {
        title: speciesTitle,
        href: livestockSpecies('cattle'),
    },
];
</script>

<template>
    <Head :title="speciesTitle" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
        >
            <Dialog>
                <form>
                    <!-- Toggle Button for Form -->
                    <DialogTrigger as-child>
                        <Button>
                            <Plus class="mr-2 h-5 w-5" />
                        </Button>
                    </DialogTrigger>
                    <DialogContent>
                        <DialogHeader>
                            <DialogTitle>Add New Livestock</DialogTitle>
                            <DialogDescription>
                                Fill out the form below to add a new livestock
                                entry.
                            </DialogDescription>
                            <div class="grid gap-4">
                                <div class="grid gap-3">
                                    <Label for="name-1">Name</Label>
                                    <Input
                                        id="name-1"
                                        name="name"
                                        default-value="Pedro Duarte"
                                    />
                                </div>
                                <div class="grid gap-3">
                                    <Label for="username-1">Username</Label>
                                    <Input
                                        id="username-1"
                                        name="username"
                                        default-value="@peduarte"
                                    />
                                </div>
                            </div>
                            <DialogFooter>
                                <DialogClose as-child>
                                    <Button variant="outline"> Cancel </Button>
                                </DialogClose>
                                <Button type="submit"> Save changes </Button>
                            </DialogFooter>
                        </DialogHeader>
                    </DialogContent>
                </form>
            </Dialog>
            <div class="grid grid-cols-2 gap-4">
                <!-- Left column: one long placeholder -->
                <div
                    class="relative min-h-[400px] overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
                >
                    <PlaceholderPattern />
                </div>
                <!-- Right column: 3 rows -->
                <div class="grid grid-rows-3 gap-4">
                    <div
                        class="relative overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
                    >
                        <PlaceholderPattern />
                    </div>
                    <div
                        class="relative overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
                    >
                        <Calendar />
                    </div>
                    <div
                        class="relative overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
                    >
                        <PlaceholderPattern />
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import ListOfCards from '@/components/ListOfCards.vue';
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
import { Head, router } from '@inertiajs/vue3';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Livestock List',
        href: livestockList(),
    },
];

const livestockItems = [
    {
        id: 1,
        image: 'images/livestock/cattle.png',
        title: 'Cattle',
        slug: 'cattle',
        total: '20',
        males: '8',
        females: '7',
        juvenile: '5',
        adult: '10',
    },
    {
        id: 2,
        image: 'images/livestock/sheep.png',
        title: 'Sheep',
        slug: 'sheep',
        total: '15',
        males: '8',
        females: '7',
        juvenile: '5',
        adult: '10',
    },
    {
        id: 3,
        image: 'images/livestock/goat.png',
        title: 'Goat',
        slug: 'goat',
        total: '10',
        males: '8',
        females: '7',
        juvenile: '5',
        adult: '10',
    },
    {
        id: 4,
        image: 'images/livestock/buffalo.png',
        title: 'Buffalo',
        slug: 'buffalo',
        total: '5',
        males: '8',
        females: '7',
        juvenile: '5',
        adult: '10',
    },
    {
        id: 5,
        image: 'images/livestock/poultry.png',
        title: 'Poultry',
        slug: 'poultry',
        total: '43',
        males: '8',
        females: '7',
        juvenile: '5',
        adult: '10',
    },
    {
        id: 6,
        image: 'images/livestock/saltwater-fish.png',
        title: 'Saltwater Fish',
        slug: 'saltwater-fish',
        total: '57',
        males: '8',
        females: '7',
        juvenile: '5',
        adult: '10',
    },
    {
        id: 7,
        image: 'images/livestock/freshwater-fish.png',
        title: 'Freshwater Fish',
        slug: 'freshwater-fish',
        total: '48',
        males: '8',
        females: '7',
        juvenile: '5',
        adult: '10',
    },
];

const navigateToSpecies = (slug: string) => {
    router.visit(livestockSpecies(slug));
};

// // Create reactive state for form visibility
// const isFormVisible = ref(false);

// // Toggle function
// const toggleForm = () => {
//     isFormVisible.value = !isFormVisible.value;
// };
</script>

<template>
    <Head title="Livestock List" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div
            class="m-4 grid gap-4 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-3"
        >
            <ListOfCards
                v-for="item in livestockItems"
                :key="item.id"
                :image="item.image"
                :title="item.title"
                :total="item.total"
                :males="item.males"
                :females="item.females"
                :juvenile="item.juvenile"
                :adult="item.adult"
                @click="navigateToSpecies(item.slug)"
            />
        </div>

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
    </AppLayout>
</template>

<script setup lang="ts">
import { ref } from 'vue';

interface Item {
    id: number;
    title: string;
    description: string;
}

// Example Data
const items = ref<Item[]>([
    { id: 1, title: 'Sample Crop', description: 'This is a test crop item.' },
    {
        id: 2,
        title: 'Sample Livestock',
        description: 'This is a livestock sample.',
    },
    {
        id: 3,
        title: 'Sample Fertilizer',
        description: 'This is a fertilizer item.',
    },
    { id: 4, title: 'Sample Machine', description: 'This is a machine.' },
    { id: 5, title: 'Sample Product', description: 'This is a product.' },
]);

function createItem() {
    alert('Create new item modal');
}

function editItem(id: number) {
    alert('Edit item: ' + id);
}

function deleteItem(id: number) {
    items.value = items.value.filter((item) => item.id !== id);
}
</script>

<template>
    <div class="flex h-full flex-col p-4">
        <!-- Header -->
        <div class="mb-4 flex items-center justify-between">
            <h1 class="text-2xl font-bold">Items</h1>

            <button
                @click="createItem"
                class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
            >
                + Add New
            </button>
        </div>

        <!-- Scrollable Content -->
        <div class="flex-1 overflow-y-auto pr-2">
            <!-- Vertical Card List (1 Column Only) -->
            <div class="flex flex-col gap-4">
                <div
                    v-for="item in items"
                    :key="item.id"
                    class="rounded-xl border bg-white p-4 shadow-sm transition duration-300 ease-in-out"
                >
                    <h2 class="text-lg font-semibold">{{ item.title }}</h2>
                    <p class="mt-1 text-sm text-gray-600">
                        {{ item.description }}
                    </p>

                    <div class="mt-4 flex justify-end gap-2">
                        <button
                            @click="editItem(item.id)"
                            class="rounded bg-yellow-500 px-3 py-1 text-sm text-white hover:bg-yellow-600"
                        >
                            Edit
                        </button>

                        <button
                            @click="deleteItem(item.id)"
                            class="rounded bg-red-600 px-3 py-1 text-sm text-white hover:bg-red-700"
                        >
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

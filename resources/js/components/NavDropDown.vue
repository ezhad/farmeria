<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ChevronDown, ChevronRight } from 'lucide-vue-next';
import { ref } from 'vue';

import { type NavItem } from '@/types';

defineProps<{
    item: NavItem;
}>();

const open = ref(false);
</script>

<template>
    <div class="w-full">
        <!-- Parent item -->
        <button
            @click="open = !open"
            class="flex w-full items-center justify-between rounded-lg px-3 py-2 hover:bg-gray-100"
        >
            <div class="flex items-center gap-2">
                <component :is="item.icon" class="h-5 w-5" />
                <span>{{ item.title }}</span>
            </div>

            <component
                :is="open ? ChevronDown : ChevronRight"
                class="h-4 w-4"
            />
        </button>

        <!-- Dropdown menu -->
        <div v-if="open" class="mt-1 ml-6 space-y-1">
            <Link
                v-for="child in item.children"
                :key="child.title"
                :href="child.href"
                class="block rounded px-3 py-1.5 text-sm hover:bg-gray-100"
            >
                {{ child.title }}
            </Link>
        </div>
    </div>
</template>

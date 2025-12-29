<script setup lang="ts">
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { ChevronDown, ChevronRight } from 'lucide-vue-next';

import { type NavItem } from '@/types';

const props = defineProps<{
    item: NavItem;
}>();

const open = ref(false);
</script>

<template>
    <div class="w-full">

        <!-- Parent item -->
        <button
            @click="open = !open"
            class="flex w-full items-center justify-between px-3 py-2 hover:bg-gray-100 rounded-lg"
        >
            <div class="flex items-center gap-2">
                <component :is="item.icon" class="w-5 h-5" />
                <span>{{ item.title }}</span>
            </div>

            <component
                :is="open ? ChevronDown : ChevronRight"
                class="w-4 h-4"
            />
        </button>

        <!-- Dropdown menu -->
        <div v-if="open" class="mt-1 ml-6 space-y-1">
            <Link
                v-for="child in item.children"
                :key="child.title"
                :href="child.href"
                class="block px-3 py-1.5 text-sm rounded hover:bg-gray-100"
            >
                {{ child.title }}
            </Link>
        </div>

    </div>
</template>


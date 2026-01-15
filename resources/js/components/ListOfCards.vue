<script setup lang="ts">
interface Props {
    image?: string;
    title: string;
    total: string;
    males?: string;
    females?: string;
    juvenile?: string;
    adult?: string;
}

defineProps<Props>();

const emit = defineEmits(['click']);
</script>

<template>
    <button
        raised
        @click="emit('click')"
        class="group w-full overflow-hidden rounded-xl bg-white text-left shadow-md transition-all duration-300 hover:shadow-xl"
    >
        <!-- Top Section - Image and Title -->
        <div
            class="relative flex items-center gap-6 border-b border-gray-300 bg-gradient-to-br from-gray-100 to-gray-200 p-6"
        >
            <!-- Image -->
            <div class="flex-shrink-0">
                <img
                    v-if="image"
                    :src="image"
                    :alt="title"
                    class="h-24 w-24 object-contain"
                />
                <div v-else class="text-6xl">🐾</div>
            </div>

            <!-- Title and Total -->
            <div class="flex-1">
                <h3 class="mb-1 text-3xl font-bold text-gray-900">
                    {{ title }}
                </h3>
                <div class="flex items-baseline gap-2">
                    <span class="text-5xl font-bold text-gray-900">{{
                        total
                    }}</span>
                    <span class="text-lg text-gray-600">Total Animals</span>
                </div>
            </div>

            <!-- Arrow -->
            <div class="flex-shrink-0">
                <svg
                    class="h-8 w-8 text-gray-400 transition-all group-hover:translate-x-2 group-hover:text-blue-600"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M9 5l7 7-7 7"
                    />
                </svg>
            </div>
        </div>

        <!-- Bottom Section - Details/Stats -->
        <div class="p-6">
            <div class="flex items-center justify-around">
                <!-- Males -->
                <div v-if="males" class="text-center">
                    <div class="mb-1 text-2xl font-bold text-gray-900">
                        {{ males }}
                    </div>
                    <div class="text-sm tracking-wide text-gray-500 uppercase">
                        Males
                    </div>
                </div>

                <!-- Females -->
                <div v-if="females" class="text-center">
                    <div class="mb-1 text-2xl font-bold text-gray-900">
                        {{ females }}
                    </div>
                    <div class="text-sm tracking-wide text-gray-500 uppercase">
                        Females
                    </div>
                </div>

                <!-- Juvenile -->
                <div v-if="juvenile" class="text-center">
                    <div class="mb-1 text-2xl font-bold text-gray-900">
                        {{ juvenile }}
                    </div>
                    <div class="text-sm tracking-wide text-gray-500 uppercase">
                        Juvenile
                    </div>
                </div>

                <!-- Adult -->
                <div v-if="adult" class="text-center">
                    <div class="mb-1 text-2xl font-bold text-gray-900">
                        {{ adult }}
                    </div>
                    <div class="text-sm tracking-wide text-gray-500 uppercase">
                        Adult
                    </div>
                </div>
            </div>
        </div>
    </button>
</template>

<script setup lang="ts">
import { computed } from 'vue'
const props = withDefaults(defineProps<{ title?: string; svg?: boolean }>(), { title: 'University of Perpetual Help System Laguna', svg: false })

const src = computed(() => (props.svg ? '/uphsl.svg' : '/Logo2025.png'))
</script>

<template>
    <div class="flex items-center gap-3">
        <div :class="[ 'flex aspect-square items-center justify-center rounded-md', props.svg ? 'bg-transparent' : 'bg-sidebar-primary text-sidebar-primary-foreground' ]" style="width:32px; height:32px;">
            <img :src="src" :alt="props.title" class="h-8 w-8 object-contain" />
        </div>
        <div class="ml-1 grid flex-1 text-left text-sm">
            <span class="mb-0.5 truncate leading-tight font-semibold">{{ props.title }}</span>
        </div>
    </div>
</template>

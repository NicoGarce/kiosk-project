<script setup lang="ts">
import { useId, defineProps } from 'vue';

const props = defineProps({
    visible: { type: Boolean, default: true },
});

const patternId = `pattern-${useId()}`;
</script>

<template>
    <svg
        v-if="visible"
        class="absolute inset-0 size-full stroke-neutral-900/20 dark:stroke-neutral-100/20 pointer-events-none"
        fill="none"
        aria-hidden="true"
        focusable="false"
    >
        <defs>
            <pattern
                :id="patternId"
                x="0"
                y="0"
                width="8"
                height="8"
                patternUnits="userSpaceOnUse"
            >
                <path d="M-1 5L5 -1M3 9L8.5 3.5" stroke-width="0.5"></path>
            </pattern>
        </defs>
        <rect
            stroke="none"
            :fill="`url(#${patternId})`"
            width="100%"
            height="100%"
        ></rect>
    </svg>
</template>

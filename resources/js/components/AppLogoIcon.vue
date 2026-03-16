<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

type Props = {
    className?: HTMLAttributes['class'];
};

defineProps<Props>();
</script>

<template>
    <img
        src="/Logo2025.png"
        alt="Logo"
        :class="[className, 'object-contain']"
        v-bind="$attrs"
    />
</template>

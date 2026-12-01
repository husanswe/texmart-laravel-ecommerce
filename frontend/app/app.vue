<script setup lang="ts">
const locale = useLocaleStore()

useHead({
  htmlAttrs: { lang: () => locale.current },
  titleTemplate: (title?: string) => (title ? `${title} — Texmart` : 'Texmart'),
})
</script>

<template>
  <NuxtLayout>
    <NuxtPage />
  </NuxtLayout>
</template>

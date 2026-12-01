<script setup lang="ts">
  const route = useRoute()

  // Computed category slug to enforce reactivity
  const categorySlug = computed(() => route.params.slug as string)

  // Fetch products dynamically with route parameter watching enabled
  const { data: rawData, pending, error } = await useAsyncData(
    `category-products-${categorySlug.value}`,
    () => useApi('/products', { query: { category: categorySlug.value } }),
    { watch: [categorySlug] }
  )

  const t = useT()

  const { data: rawCategory } = await useAsyncData(
    `category-${categorySlug.value}`,
    () => useApi<{ data: { name: string } }>(`/categories/${categorySlug.value}`),
    { watch: [categorySlug] }
  )
  const title = computed(() => rawCategory.value?.data?.name ?? categorySlug.value)
  useSeoMeta({ title })

  const products = computed(() => {
    const val = unref(rawData)
    return Array.isArray(val) ? val : (val as any)?.data ?? []
  })
</script>

<template>
  <div class="container-page py-6 md:py-8">
    <h1 class="text-h2 mb-6">{{ title }}</h1>

    <div v-if="pending" class="py-10 text-center text-ink-500">
      {{ t('category.loading') }}
    </div>

    <div v-else-if="error" class="py-10 text-center text-red-500">
      {{ t('common.errorWith', { message: error.message }) }}
    </div>

    <div v-else-if="products.length === 0" class="py-10 text-center text-ink-500">
      {{ t('category.empty') }}
    </div>

    <div v-else class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:gap-4 lg:grid-cols-4 xl:grid-cols-5">
      <ProductCard v-for="product in products" :key="product.id" :product="product" />
    </div>
  </div>
</template>
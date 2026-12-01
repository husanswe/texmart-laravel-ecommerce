<script setup lang="ts">
  import { CreditCard, ShieldCheck, Store, Truck } from '@lucide/vue'
  import { listCategories } from '~/repositories/categoryRepo'

  const t = useT()

  useSeoMeta({
    title: () => t('home.title'),
    description: () => t('home.description'),
  })

  const { data: rawCategories} = await useAsyncData('homepage-categories', () => useApi('/categories'), {
    default: () => [],
  })

  const categories = computed(() => {
    const val = unref(rawCategories)
    return Array.isArray(val) ? val : (val as any)?.data ?? []
  })


  const TRUST = computed(() => [
    { icon: ShieldCheck, title: t('trust.warranty'), body: t('trust.warrantyBody') },
    { icon: Truck, title: t('trust.delivery'), body: t('trust.deliveryBody') },
    { icon: CreditCard, title: t('trust.installment'), body: t('trust.installmentBody') },
    { icon: Store, title: t('trust.stores'), body: t('trust.storesBody') },
  ])
</script>

<template>
  <div class="container-page py-6 md:py-8">
    <!-- The page needs a first-level heading for search engines and screen
         readers. It is visually hidden rather than rendered as a hero, because
         the home page leads with the category grid by design. -->
    <h1 class="sr-only">{{ t('home.h1') }}</h1>

    <!-- ── Category grid ────────────────────────────────────────────────── -->
    <section>
      <div class="mb-4 flex items-baseline justify-between gap-4">
        <h2 class="text-h2-m md:text-h2">{{ t('common.categories') }}</h2>
        <NuxtLink
          to="/catalog"
          class="shrink-0 text-small font-semibold text-brand-700 transition-colors hover:text-brand-500"
        >
          {{ t('home.seeAll') }}
        </NuxtLink>
      </div>

      <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
        <CategoryTile v-for="category in categories" :key="category.id" :category="category" />
      </div>
    </section>

    <!-- ── Trust row ────────────────────────────────────────────────────── -->
    <section class="mt-10 md:mt-14">
      <ul
        class="grid gap-px overflow-hidden rounded-lg border border-line bg-line sm:grid-cols-2 lg:grid-cols-4"
      >
        <li v-for="(item, i) in TRUST" :key="i" class="flex gap-3 bg-surface p-5">
          <component :is="item.icon" class="size-6 shrink-0 text-brand-500" aria-hidden="true" />
          <div class="min-w-0">
            <h3 class="text-h3-m md:text-h3">{{ item.title }}</h3>
            <p class="mt-0.5 text-small text-ink-500">{{ item.body }}</p>
          </div>
        </li>
      </ul>
    </section>
  </div>
</template>

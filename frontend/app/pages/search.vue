<script setup lang="ts">
import { ChevronLeft, ChevronRight } from '@lucide/vue'

const t = useT()
const route = useRoute()
const router = useRouter()

// The term and page live in the URL (?q=xiaomi&page=2), so a link or a refresh keeps them.
const q = computed(() => (typeof route.query.q === 'string' ? route.query.q.trim() : ''))
const page = computed(() => Math.max(1, Number(route.query.page) || 1))

useSeoMeta({
  title: () => (q.value ? t('search.resultsFor', { q: q.value }) : t('search.placeholder')),
  // Result pages are endless near-duplicates; keep them out of the index but
  // let crawlers follow through to the products.
  robots: 'noindex, follow',
})

// GET /search?q=...&page=... — a Laravel paginated resource { data, meta }.
// With no term there is nothing to ask the API.
const { data: rawProducts, pending, error } = await useAsyncData(
  'search-results',
  () => (q.value ? useApi<any>('/search', { query: { q: q.value, page: page.value } }) : Promise.resolve(null)),
  { watch: [q, page] },
)
const products = computed<any[]>(() => (rawProducts.value as any)?.data ?? [])
const meta = computed(() => (rawProducts.value as any)?.meta ?? { current_page: 1, last_page: 1, total: 0 })

function setQuery(next: Record<string, string | number | undefined>) {
  router.push({ query: { ...route.query, ...next } })
  if (import.meta.client) window.scrollTo({ top: 0, behavior: 'smooth' })
}
</script>

<template>
  <div class="container-page py-6 md:py-8">
    <div v-if="!q" class="py-10 text-center text-ink-500">{{ t('search.enterTerm') }}</div>

    <section v-else>
      <h1 class="mb-4 text-h2-m break-words md:text-h2">
        {{ t('search.resultsFor', { q }) }}
        <span class="text-small font-normal text-ink-500 tnum">({{ meta.total }})</span>
      </h1>

      <div v-if="pending && !rawProducts" class="py-10 text-center text-ink-500">{{ t('common.loading') }}</div>
      <div v-else-if="error" class="py-10 text-center text-out">{{ t('common.error') }}</div>
      <div v-else-if="products.length === 0" class="py-10 text-center text-ink-500">
        <p class="break-words">{{ t('search.noResults', { q }) }}</p>
        <NuxtLink to="/catalog" class="mt-3 inline-block font-semibold text-brand-700 hover:text-brand-500">
          {{ t('common.toCatalogArrow') }}
        </NuxtLink>
      </div>

      <template v-else>
        <div
          class="grid grid-cols-2 gap-3 transition-opacity sm:grid-cols-3 md:gap-4 lg:grid-cols-4 xl:grid-cols-5"
          :class="pending && 'opacity-60'"
        >
          <ProductCard v-for="product in products" :key="product.id" :product="product" />
        </div>

        <!-- Pagination -->
        <nav v-if="meta.last_page > 1" class="mt-8 flex items-center justify-center gap-2" :aria-label="t('common.pages')">
          <button
            type="button"
            class="grid size-10 place-items-center rounded-md border border-line bg-white text-ink-700 hover:border-brand-300 disabled:opacity-40"
            :disabled="page <= 1"
            :aria-label="t('common.prevPage')"
            @click="setQuery({ page: page - 1 })"
          >
            <ChevronLeft class="size-5" />
          </button>

          <button
            v-for="n in meta.last_page"
            :key="n"
            type="button"
            class="grid size-10 place-items-center rounded-md border text-small font-semibold tnum"
            :class="n === page ? 'border-brand-600 bg-brand-600 text-white' : 'border-line bg-white text-ink-700 hover:border-brand-300'"
            :aria-current="n === page ? 'page' : undefined"
            @click="setQuery({ page: n })"
          >
            {{ n }}
          </button>

          <button
            type="button"
            class="grid size-10 place-items-center rounded-md border border-line bg-white text-ink-700 hover:border-brand-300 disabled:opacity-40"
            :disabled="page >= meta.last_page"
            :aria-label="t('common.nextPage')"
            @click="setQuery({ page: page + 1 })"
          >
            <ChevronRight class="size-5" />
          </button>
        </nav>
      </template>
    </section>
  </div>
</template>

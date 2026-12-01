<script setup lang="ts">
import { Search } from '@lucide/vue'

withDefaults(defineProps<{ size?: 'md' | 'lg' }>(), { size: 'lg' })

const router = useRouter()
const route = useRoute()
const t = useT()

const query = ref(typeof route.query.q === 'string' ? route.query.q : '')

function submit() {
  const q = query.value.trim()
  if (!q) return
  router.push({ path: '/search', query: { q } })
}
</script>

<template>
  <form class="relative w-full" role="search" @submit.prevent="submit">
    <label for="site-search" class="sr-only">{{ t('search.label') }}</label>
    <input
      id="site-search"
      v-model="query"
      type="search"
      name="q"
      :placeholder="t('search.placeholder')"
      autocomplete="off"
      class="w-full rounded-md border border-line bg-surface pl-4 text-body text-ink-900 transition-colors outline-none placeholder:text-ink-300 hover:border-brand-300 focus:border-brand-500"
      :class="size === 'lg' ? 'h-12 pr-12' : 'h-11 pr-11'"
    />
    <button
      type="submit"
      class="absolute inset-y-0 right-0 grid place-items-center rounded-r-md text-ink-500 transition-colors hover:text-brand-600"
      :class="size === 'lg' ? 'w-12' : 'w-11'"
      :aria-label="t('search.submit')"
    >
      <Search class="size-5" aria-hidden="true" />
    </button>
  </form>
</template>

<script setup lang="ts">
import { Search } from '@lucide/vue'

withDefaults(defineProps<{ size?: 'md' | 'lg' }>(), { size: 'lg' })

const router = useRouter()
const route = useRoute()
const t = useT()

const query = ref(typeof route.query.q === 'string' ? route.query.q : '')

/* ── Autocomplete ───────────────────────────────────────────────────────── */
interface Suggestion {
  id: number
  name: string
  slug: string
}

const MIN_LENGTH = 2
const DEBOUNCE_MS = 250

const suggestions = ref<Suggestion[]>([])
const open = ref(false)
const listId = useId()

// Nothing here touches window or document at setup time; the timer only ever
// starts from an input event, which happens on the client.
let timer: ReturnType<typeof setTimeout> | undefined
// Every request takes a number; a response is used only if it still carries
// the latest one, so a slow earlier answer can't overwrite a newer one.
let latestRequest = 0

function close() {
  clearTimeout(timer)
  latestRequest++ // a response still in flight must not reopen the list
  open.value = false
}

function onInput() {
  clearTimeout(timer)
  const term = query.value.trim()
  if (term.length < MIN_LENGTH) {
    suggestions.value = []
    close()
    return
  }
  timer = setTimeout(() => fetchSuggestions(term), DEBOUNCE_MS)
}

async function fetchSuggestions(term: string) {
  const id = ++latestRequest
  try {
    const res = await useApi<Suggestion[]>('/search', { query: { q: term, autocomplete: 1 } })
    if (id !== latestRequest) return
    suggestions.value = Array.isArray(res) ? res : []
    open.value = true
  } catch {
    if (id !== latestRequest) return
    suggestions.value = []
    open.value = false
  }
}

/** Focus moving to the submit button or into the list keeps it open; anywhere else closes it. */
function onFocusOut(event: FocusEvent) {
  const next = event.relatedTarget as Node | null
  if (next && (event.currentTarget as HTMLElement).contains(next)) return
  close()
}

function onFocus() {
  if (suggestions.value.length && query.value.trim().length >= MIN_LENGTH) open.value = true
}

/** With the list open, Escape only closes it (a search input would otherwise also clear the text). */
function onEscape(event: KeyboardEvent) {
  if (!open.value) return
  event.preventDefault()
  close()
}

function goTo(slug: string) {
  close()
  router.push(`/p/${slug}`)
}

function submit() {
  const q = query.value.trim()
  if (!q) return
  close()
  router.push({ path: '/search', query: { q } })
}

// Keep the box in step with the URL: the back button, a new search, or
// leaving the results page.
watch(
  () => route.query.q,
  (q) => {
    query.value = typeof q === 'string' ? q : ''
  },
)

// Any navigation (a suggestion, a link elsewhere) closes the list.
watch(() => route.fullPath, close)

onBeforeUnmount(() => clearTimeout(timer))
</script>

<template>
  <form
    class="relative w-full"
    role="search"
    @submit.prevent="submit"
    @focusout="onFocusOut"
    @keydown.esc="onEscape"
  >
    <label for="site-search" class="sr-only">{{ t('search.label') }}</label>
    <input
      id="site-search"
      v-model="query"
      type="search"
      name="q"
      :placeholder="t('search.placeholder')"
      autocomplete="off"
      :aria-controls="open ? listId : undefined"
      :aria-expanded="open"
      class="w-full rounded-md border border-line bg-surface pl-4 text-body text-ink-900 transition-colors outline-none placeholder:text-ink-300 hover:border-brand-300 focus:border-brand-500"
      :class="size === 'lg' ? 'h-12 pr-12' : 'h-11 pr-11'"
      @input="onInput"
      @focus="onFocus"
    />
    <button
      type="submit"
      class="absolute inset-y-0 right-0 grid place-items-center rounded-r-md text-ink-500 transition-colors hover:text-brand-600"
      :class="size === 'lg' ? 'w-12' : 'w-11'"
      :aria-label="t('search.submit')"
    >
      <Search class="size-5" aria-hidden="true" />
    </button>

    <!-- Suggestions. mousedown.prevent on every button keeps focus in the
         input, so its blur can't close the list before the click lands. -->
    <div
      v-if="open"
      :id="listId"
      class="absolute inset-x-0 top-full z-50 mt-1 overflow-hidden rounded-md border border-line bg-surface shadow-float"
      :aria-label="t('search.suggestions')"
      role="region"
    >
      <ul v-if="suggestions.length" class="py-1">
        <li v-for="item in suggestions" :key="item.id">
          <button
            type="button"
            class="flex w-full items-center gap-3 px-4 py-2.5 text-left text-body text-ink-900 transition-colors hover:bg-canvas"
            @mousedown.prevent
            @click="goTo(item.slug)"
          >
            <Search class="size-4 shrink-0 text-ink-300" aria-hidden="true" />
            <span class="min-w-0 flex-1 truncate">{{ item.name }}</span>
          </button>
        </li>
      </ul>
      <button
        type="button"
        class="block w-full truncate px-4 py-2.5 text-left text-small font-semibold text-brand-700 transition-colors hover:bg-canvas"
        :class="{ 'border-t border-line': suggestions.length > 0 }"
        @mousedown.prevent
        @click="submit"
      >
        {{ t('search.allResults', { q: query.trim() }) }}
      </button>
    </div>
  </form>
</template>

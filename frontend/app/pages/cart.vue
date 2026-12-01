<script setup lang="ts">
import { Minus, Plus, Trash2 } from '@lucide/vue'

const cart = useCartStore()
const t = useT()
useSeoMeta({ title: () => t('common.cart') })
const headers = () => ({ 'X-Cart-Token': localStorage.getItem('cart_token') ?? '' })

const { data, pending, error, refresh } = await useAsyncData(
  'cart-page',
  async () => {
    const res: any = await useApi('/cart', { headers: headers() })
    if (res?.cart_token) localStorage.setItem('cart_token', res.cart_token)
    return res
  },
  { server: false },
)

const items = computed<any[]>(() => (unref(data) as any)?.items ?? [])
const total = computed<number>(() => (unref(data) as any)?.total ?? 0)

// keep the header badge in sync with the server cart
watch(data, (val: any) => {
  if (!val) return
  cart.hydrate(
    (val.items ?? []).map((i: any) => ({ productId: i.product_id, variantId: i.variant_id, qty: i.quantity })),
  )
})

const qtyError = ref('')

async function changeQty(item: any, qty: number) {
  qtyError.value = ''
  if (qty < 1) return
  // Block only increases past stock; decreasing is always allowed.
  if (qty > item.quantity && qty > item.stock) return
  try {
    await useApi(`/cart/items/${item.id}`, { method: 'PUT', headers: headers(), body: { quantity: qty } })
  } catch (e) {
    qtyError.value = apiErrorMessage(e)
  }
  await refresh()
}

async function remove(item: any) {
  await useApi(`/cart/items/${item.id}`, { method: 'DELETE', headers: headers() })
  await refresh()
}
</script>


<template>
  <div class="container-page py-6 md:py-8">
    <h1 class="text-h2 mb-6">{{ t('common.cart') }}</h1>

    <div v-if="pending && !data" class="py-10 text-center text-ink-500">{{ t('common.loading') }}</div>
    <div v-else-if="error" class="py-10 text-center text-red-500">{{ t('common.error') }}</div>

    <div v-else-if="items.length === 0" class="py-10 text-center text-ink-500">
      {{ t('cart.empty') }}
      <NuxtLink to="/catalog" class="mt-3 block font-semibold text-brand-700">{{ t('cart.startShopping') }}</NuxtLink>
    </div>

    <p v-if="qtyError" class="mb-4 rounded-md bg-red-50 px-3 py-2 text-small text-red-600" role="alert">
      {{ qtyError }}
    </p>

    <div v-else class="grid gap-6 lg:grid-cols-[1fr_360px]">
      <!-- Items -->
      <ul class="divide-y divide-line rounded-lg border border-line bg-surface">
        <!-- Phones: stacked — photo, then the text at full width, then the
             actions row. Side by side, the text was squeezed between the photo
             and the controls into a one-word-per-line column.
             sm and up: a single row. -->
        <li
          v-for="item in items"
          :key="item.id"
          class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:gap-4 sm:p-5"
        >
          <NuxtLink
            :to="`/p/${item.slug}`"
            class="mx-auto flex size-36 shrink-0 items-center justify-center overflow-hidden rounded-md bg-white sm:mx-0 sm:size-24"
          >
            <img v-if="item.image" :src="item.image" :alt="item.name" class="h-full w-full object-contain" />
          </NuxtLink>

          <div class="min-w-0 sm:flex-1">
            <p class="text-h3 tabular-nums">{{ formatSum(item.price) }}</p>
            <NuxtLink
              :to="`/p/${item.slug}`"
              class="mt-1 block font-medium break-words text-ink-900 hover:text-brand-600"
            >
              {{ item.name }} {{ item.variant_name }}
            </NuxtLink>
            <p class="mt-1 text-small break-all text-ink-500">{{ t('cart.sku', { sku: item.sku }) }}</p>
          </div>

          <div class="flex items-center justify-between gap-4 sm:justify-end">
            <button class="p-2 text-ink-500 hover:text-red-500" :aria-label="t('cart.remove')" @click="remove(item)">
              <Trash2 class="size-5" />
            </button>

            <div class="flex items-center gap-3">
              <button
                class="flex size-8 items-center justify-center rounded-md bg-canvas disabled:opacity-40"
                :disabled="item.quantity <= 1"
                :aria-label="t('cart.decrease')"
                @click="changeQty(item, item.quantity - 1)"
              >
                <Minus class="size-4" />
              </button>
              <span class="w-6 text-center tabular-nums">{{ item.quantity }}</span>
              <button
                class="flex size-8 items-center justify-center rounded-md bg-canvas disabled:opacity-40"
                :disabled="item.quantity >= item.stock"
                :aria-label="t('cart.increase')"
                @click="changeQty(item, item.quantity + 1)"
              >
                <Plus class="size-4" />
              </button>
            </div>
          </div>
        </li>
      </ul>

      <!-- Summary -->
      <aside class="h-fit rounded-lg border border-line bg-surface p-5">
        <h2 class="text-h3 mb-4">{{ t('cart.summary') }}</h2>
        <div v-for="item in items" :key="item.id" class="mb-4 border-b border-line pb-4 text-small">
          <p class="font-medium">{{ item.name }} {{ item.variant_name }} ({{ t('cart.pieces', { n: item.quantity }) }})</p>
          <p class="mt-1 flex justify-between text-ink-500">
            <span>{{ t('common.price') }}</span><span class="tabular-nums">{{ formatSum(item.line_total) }}</span>
          </p>
        </div>
        <p class="mb-4 flex justify-between font-semibold">
          <span>{{ t('cart.totalColon') }}</span><span class="tabular-nums">{{ formatSum(total) }}</span>
        </p>
        <NuxtLink to="/checkout"
          class="btn-press block w-full rounded-lg bg-brand-600 py-3 text-center font-medium text-white hover:bg-brand-700">
          {{ t('cart.checkout') }}
        </NuxtLink>
      </aside>
    </div>
  </div>
</template>
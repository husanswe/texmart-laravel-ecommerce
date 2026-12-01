<script setup lang="ts">
import { Info } from '@lucide/vue'

const t = useT()

useSeoMeta({
  title: () => t('footer.about'),
  description: () => t('about.description'),
})

const STACK = computed(() => [
  { area: 'Backend', items: 'Laravel 13, MySQL, Sanctum, Filament, Pest' },
  { area: 'Frontend', items: 'Nuxt 4 SSR, Pinia, Tailwind CSS' },
  { area: t('about.server'), items: "Ubuntu, Nginx, PHP-FPM, PM2, Let's Encrypt" },
])
</script>

<template>
  <div class="container-page py-6 md:py-8">
    <h1 class="text-h2 mb-6">{{ t('footer.about') }}</h1>

    <div class="max-w-3xl space-y-6">
      <div
        class="flex gap-3 rounded-lg border border-brand-300 bg-brand-50 p-4 text-body text-ink-900"
        role="note"
      >
        <Info class="mt-0.5 size-5 shrink-0 text-brand-700" aria-hidden="true" />
        <p>
          <strong>{{ t('about.noteStrong') }}</strong> {{ t('about.note') }}
        </p>
      </div>

      <section class="rounded-lg border border-line bg-surface p-6">
        <p class="text-body text-ink-700">
          {{ t('about.body') }}
        </p>
      </section>

      <section class="rounded-lg border border-line bg-surface p-6">
        <h2 class="text-h3 mb-4 text-ink-900">{{ t('about.stack') }}</h2>
        <dl class="space-y-3">
          <div v-for="row in STACK" :key="row.items" class="sm:flex sm:gap-4">
            <dt class="w-24 shrink-0 font-medium text-ink-900">{{ row.area }}</dt>
            <dd class="text-body text-ink-700">{{ row.items }}</dd>
          </div>
        </dl>
      </section>

      <p class="text-body text-ink-700">
        {{ t('about.author') }}
        <a
          href="https://github.com/husanswe/texmart-laravel-ecommerce"
          target="_blank"
          rel="noopener noreferrer"
          class="font-medium text-brand-700 hover:text-brand-600"
        >
          Husan Sulaymon
        </a>
      </p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { Clock, Mail, Phone, Send } from '@lucide/vue'

const t = useT()

useSeoMeta({
  title: () => t('footer.contact'),
  description: () => t('contact.description'),
})
</script>

<template>
  <div class="container-page py-6 md:py-8">
    <h1 class="text-h2 mb-6">{{ t('footer.contact') }}</h1>

    <div class="max-w-xl rounded-lg border border-line bg-surface p-6">
      <p class="mb-6 text-body text-ink-700">
        {{ t('contact.intro') }}
      </p>

      <ul class="space-y-5">
        <li class="flex items-start gap-3">
          <Phone class="mt-0.5 size-5 shrink-0 text-brand-500" aria-hidden="true" />
          <div>
            <p class="text-small text-ink-500">{{ t('common.phone') }}</p>
            <a :href="PHONE_TEL" class="font-medium text-ink-900 tnum hover:text-brand-700">
              {{ PHONE_DISPLAY }}
            </a>
          </div>
        </li>

        <li class="flex items-start gap-3">
          <Mail class="mt-0.5 size-5 shrink-0 text-brand-500" aria-hidden="true" />
          <div>
            <p class="text-small text-ink-500">{{ t('common.email') }}</p>
            <a :href="`mailto:${EMAIL}`" class="font-medium text-ink-900 hover:text-brand-700">
              {{ EMAIL }}
            </a>
          </div>
        </li>

        <li class="flex items-start gap-3">
          <Send class="mt-0.5 size-5 shrink-0 text-brand-500" aria-hidden="true" />
          <div>
            <p class="text-small text-ink-500">Telegram</p>
            <a
              href="https://t.me/husanswe"
              target="_blank"
              rel="noopener noreferrer"
              class="font-medium text-ink-900 hover:text-brand-700"
            >
              @husanswe
            </a>
          </div>
        </li>

        <li class="flex items-start gap-3">
          <Clock class="mt-0.5 size-5 shrink-0 text-brand-500" aria-hidden="true" />
          <div>
            <p class="text-small text-ink-500">{{ t('contact.hours') }}</p>
            <p class="font-medium text-ink-900">{{ t('common.workingHours') }}</p>
          </div>
        </li>
      </ul>
    </div>
  </div>
</template>

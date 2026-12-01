<script setup lang="ts">
const t = useT()

useSeoMeta({
  title: () => t('help.title'),
  description: () => t('help.description'),
})

const FAQ = computed(() => [
  { q: t('help.q1'), a: t('help.a1') },
  { q: t('help.q2'), a: t('help.a2') },
  { q: t('help.q3'), a: t('help.a3') },
])

const STEPS = computed(() =>
  (['help.step1', 'help.step2', 'help.step3', 'help.step4', 'help.step5'] as const).map((key) => t(key)),
)
</script>

<template>
  <div class="container-page py-6 md:py-8">
    <h1 class="text-h2 mb-6">{{ t('help.title') }}</h1>

    <div class="max-w-3xl space-y-6">
      <section id="faq" class="scroll-mt-24 rounded-lg border border-line bg-surface p-6">
        <h2 class="text-h3 mb-4 text-ink-900">{{ t('footer.faq') }}</h2>
        <dl class="space-y-4">
          <div v-for="item in FAQ" :key="item.q">
            <dt class="font-medium text-ink-900">{{ item.q }}</dt>
            <dd class="mt-1 text-body text-ink-700">{{ item.a }}</dd>
          </div>
        </dl>
      </section>

      <section id="order" class="scroll-mt-24 rounded-lg border border-line bg-surface p-6">
        <h2 class="text-h3 mb-4 text-ink-900">{{ t('footer.howToOrder') }}</h2>
        <ol class="list-decimal space-y-2 pl-5 text-body text-ink-700 marker:text-ink-500">
          <li v-for="step in STEPS" :key="step">{{ step }}</li>
        </ol>
      </section>

      <section id="returns" class="scroll-mt-24 rounded-lg border border-line bg-surface p-6">
        <h2 class="text-h3 mb-4 text-ink-900">{{ t('footer.returns') }}</h2>
        <p class="text-body text-ink-700">
          {{ t('help.returnsBody') }}
          <NuxtLink to="/contact" class="font-medium text-brand-700 hover:text-brand-600">{{
            t('help.returnsLink')
          }}</NuxtLink>.
        </p>
      </section>
    </div>
  </div>
</template>

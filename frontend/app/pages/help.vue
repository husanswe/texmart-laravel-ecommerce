<script setup lang="ts">
useSeoMeta({
  title: 'Yordam',
  description:
    "Texmart bo'yicha savol-javoblar, saytda buyurtma berish tartibi va qaytarish haqida ma'lumot.",
})

const FAQ = [
  {
    q: "Ro'yxatdan o'tmasdan savatchaga mahsulot qo'sha olamanmi?",
    a: "Ha. Savatcha hisobsiz ham ishlaydi. Keyin ro'yxatdan o'tsangiz yoki kirsangiz, savatchadagi mahsulotlar hisobingizga o'tkaziladi.",
  },
  {
    q: 'Mahsulotlarni qanday taqqoslash mumkin?',
    a: "Mahsulot kartochkasidagi taqqoslash belgisini bosing va 4 tagacha mahsulot tanlang. Ularning xususiyatlari Taqqoslash sahifasida yonma-yon ko'rsatiladi.",
  },
  {
    q: "Buyurtmamni qayerda ko'raman?",
    a: "Buyurtma bergach, tasdiqlash sahifasida uning raqami, holati, manzili va tarkibi ko'rsatiladi. Buyurtma hisobingizga bog'lanadi, shuning uchun uni ko'rish uchun hisobga kirgan bo'lishingiz kerak.",
  },
]

const STEPS = [
  "Katalogdan mahsulotni tanlab, savatchaga qo'shing.",
  'Savatchani ochib, mahsulotlar va miqdorni tekshiring.',
  "«Rasmiylashtirish» tugmasini bosing. Hisobga kirmagan bo'lsangiz, kirish yoki ro'yxatdan o'tish so'raladi.",
  'Telefon raqamingiz va yetkazib berish manzilini kiriting.',
  "«Buyurtma berish» tugmasini bosing — buyurtma raqami ekranda ko'rsatiladi.",
]
</script>

<template>
  <div class="container-page py-6 md:py-8">
    <h1 class="text-h2 mb-6">Yordam</h1>

    <div class="max-w-3xl space-y-6">
      <section id="faq" class="scroll-mt-24 rounded-lg border border-line bg-surface p-6">
        <h2 class="text-h3 mb-4 text-ink-900">Savol-javob</h2>
        <dl class="space-y-4">
          <div v-for="item in FAQ" :key="item.q">
            <dt class="font-medium text-ink-900">{{ item.q }}</dt>
            <dd class="mt-1 text-body text-ink-700">{{ item.a }}</dd>
          </div>
        </dl>
      </section>

      <section id="order" class="scroll-mt-24 rounded-lg border border-line bg-surface p-6">
        <h2 class="text-h3 mb-4 text-ink-900">Saytda buyurtma berish</h2>
        <ol class="list-decimal space-y-2 pl-5 text-body text-ink-700 marker:text-ink-500">
          <li v-for="step in STEPS" :key="step">{{ step }}</li>
        </ol>
      </section>

      <section id="returns" class="scroll-mt-24 rounded-lg border border-line bg-surface p-6">
        <h2 class="text-h3 mb-4 text-ink-900">Qaytarish va almashtirish</h2>
        <p class="text-body text-ink-700">
          Texmart — portfolio loyihasi. Saytda haqiqiy to'lov va yetkazib berish yo'q, shuning
          uchun qaytarish yoki almashtirish ham amalga oshirilmaydi: berilgan buyurtmalar faqat
          namoyish uchun. Savollaringiz bo'lsa,
          <NuxtLink to="/contact" class="font-medium text-brand-700 hover:text-brand-600">
            biz bilan bog'laning
          </NuxtLink>.
        </p>
      </section>
    </div>
  </div>
</template>

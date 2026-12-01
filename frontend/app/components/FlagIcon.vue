<script setup lang="ts">
import type { Locale } from '~/stores/locale'

/**
 * One flag per interface language, drawn inline. Lucide has no flag set and
 * emoji are not used as UI icons, so these are hand-drawn at a 3:2 ratio (the
 * 2:1 Union Jack is cropped to fit). They are decorative — the adjacent text
 * names the language — hence aria-hidden.
 */
defineProps<{ locale: Locale }>()

// The Union Jack clips its red diagonals. The id must be unique per instance,
// since the language panel shows several flags at once.
const clipId = useId()
</script>

<template>
  <span
    class="inline-block shrink-0 overflow-hidden rounded-[2px] border border-line"
    aria-hidden="true"
  >
    <!-- Uzbekistan: blue / white / green with red fimbriations -->
    <svg
      v-if="locale === 'uz'"
      viewBox="0 0 30 20"
      class="block size-full"
      role="presentation"
      focusable="false"
    >
      <rect width="30" height="20" fill="#fff" />
      <rect width="30" height="6.2" fill="#0099B5" />
      <rect y="13.8" width="30" height="6.2" fill="#1EB53A" />
      <rect y="6.2" width="30" height="0.9" fill="#CE1126" />
      <rect y="12.9" width="30" height="0.9" fill="#CE1126" />
      <circle cx="6" cy="3.1" r="2.1" fill="#fff" />
      <circle cx="6.9" cy="3.1" r="2.1" fill="#0099B5" />
    </svg>

    <!-- English: the Union Jack -->
    <svg
      v-else-if="locale === 'en'"
      viewBox="0 0 60 30"
      preserveAspectRatio="xMidYMid slice"
      class="block size-full"
      role="presentation"
      focusable="false"
    >
      <clipPath :id="clipId">
        <path d="M30,15 h30 v15 z v15 h-30 z h-30 v-15 z v-15 h30 z" />
      </clipPath>
      <rect width="60" height="30" fill="#012169" />
      <path d="M0,0 L60,30 M60,0 L0,30" stroke="#fff" stroke-width="6" />
      <path
        d="M0,0 L60,30 M60,0 L0,30"
        :clip-path="`url(#${clipId})`"
        stroke="#C8102E"
        stroke-width="4"
      />
      <path d="M30,0 v30 M0,15 h60" stroke="#fff" stroke-width="10" />
      <path d="M30,0 v30 M0,15 h60" stroke="#C8102E" stroke-width="6" />
    </svg>

    <!-- Russia: white / blue / red -->
    <svg v-else viewBox="0 0 30 20" class="block size-full" role="presentation" focusable="false">
      <rect width="30" height="20" fill="#fff" />
      <rect y="6.67" width="30" height="6.67" fill="#0039A6" />
      <rect y="13.34" width="30" height="6.66" fill="#D52B1E" />
    </svg>
  </span>
</template>

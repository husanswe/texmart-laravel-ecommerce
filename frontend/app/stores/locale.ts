import { defineStore } from 'pinia'

export type Locale = 'uz' | 'ru' | 'en'

export const LOCALES: readonly Locale[] = ['uz', 'ru', 'en']

export interface LocaleOption {
  value: Locale
  label: string
}

/** Order matches the switcher panel. Each language is named in itself. */
export const LOCALE_OPTIONS: LocaleOption[] = [
  { value: 'ru', label: 'Русский' },
  { value: 'uz', label: "O'zbekcha" },
  { value: 'en', label: 'English' },
]

export const isLocale = (value: unknown): value is Locale =>
  typeof value === 'string' && (LOCALES as readonly string[]).includes(value)

/**
 * The interface language.
 *
 * It lives in a cookie rather than localStorage because the server can read a
 * cookie: the page is rendered in the visitor's language from the first byte,
 * so there is no flash of Uzbek and no hydration mismatch. useApi forwards the
 * same value to Laravel, which returns product and category content in it.
 */
export const useLocaleStore = defineStore('locale', () => {
  const cookie = useCookie<string | null>('locale', {
    maxAge: 60 * 60 * 24 * 365,
    sameSite: 'lax',
    default: () => 'uz',
  })

  const current = computed<Locale>(() => (isLocale(cookie.value) ? cookie.value : 'uz'))

  const label = computed(
    () => LOCALE_OPTIONS.find((o) => o.value === current.value)?.label ?? "O'zbekcha",
  )

  function set(locale: Locale) {
    cookie.value = locale
  }

  return { current, label, set }
})

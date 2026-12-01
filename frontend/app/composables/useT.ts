import { messages, type MessageKey, type Params } from '~/i18n/messages'
import type { Locale } from '~/stores/locale'

/** Look up one message in a given language and fill its `{placeholders}`. */
export function translate(locale: Locale, key: MessageKey, params: Params = {}): string {
  const entry = messages[key] as Record<Locale, string | ((p: Params) => string)>
  const text = entry[locale] ?? entry.uz
  if (typeof text === 'function') return text(params)
  return text.replace(/\{(\w+)\}/g, (match, name: string) =>
    name in params ? String(params[name]) : match,
  )
}

/**
 * The visitor's language, for code that runs outside a component (error
 * helpers, formatters). Falls back to Uzbek where no Nuxt app is active.
 */
export function currentLocale(): Locale {
  try {
    return useLocaleStore().current
  } catch {
    return 'uz'
  }
}

/** Translate in the current language — for code outside components. */
export function tr(key: MessageKey, params?: Params): string {
  return translate(currentLocale(), key, params)
}

/**
 * `const t = useT()` in a component, then `t('cart.empty')` in its template.
 *
 * The returned function reads the locale store on every call, so anything that
 * renders through it re-renders when the language changes.
 */
export function useT() {
  const locale = useLocaleStore()
  return (key: MessageKey, params?: Params) => translate(locale.current, key, params)
}

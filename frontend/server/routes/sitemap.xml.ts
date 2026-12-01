/**
 * GET /sitemap.xml — built on request from the API.
 *
 * Static pages are always listed. Categories and products are fetched from the
 * Laravel API; each fetch is guarded separately, so if the API is down (or one
 * endpoint fails) the sitemap still returns 200 with whatever it could collect
 * rather than a 500.
 */

const SITE = 'https://texmartshop.uz'

const STATIC_PATHS = ['/', '/catalog', '/about', '/contact', '/help']

/** Safety cap so a malformed `last_page` can never turn into an endless loop. */
const MAX_PRODUCT_PAGES = 200

interface SlugItem {
  slug?: string | null
}

interface Paginated {
  data?: SlugItem[]
  meta?: { last_page?: number }
}

/** Slugs go into XML, so the five reserved characters must be escaped. */
function escapeXml(value: string): string {
  return value
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&apos;')
}

function slugsOf(items: SlugItem[] | undefined): string[] {
  return (items ?? []).map((item) => item.slug).filter((slug): slug is string => !!slug)
}

export default defineEventHandler(async (event) => {
  const apiBase = useRuntimeConfig(event).public.apiBase as string
  const api = <T>(path: string, query?: Record<string, unknown>) =>
    $fetch<T>(path, {
      baseURL: apiBase,
      query,
      headers: { Accept: 'application/json' },
      timeout: 10_000,
    })

  const paths = [...STATIC_PATHS]

  // Categories: { data: [{ slug }] }
  try {
    const res = await api<{ data?: SlugItem[] }>('/categories')
    for (const slug of slugsOf(res.data)) paths.push(`/c/${encodeURIComponent(slug)}`)
  } catch (error) {
    console.error('[sitemap] categories fetch failed:', error)
  }

  // Products: Laravel paginated resource { data: [{ slug }], meta: { last_page } }.
  // Pages fetched before a failure are kept.
  try {
    const first = await api<Paginated>('/products', { page: 1 })
    for (const slug of slugsOf(first.data)) paths.push(`/p/${encodeURIComponent(slug)}`)

    const lastPage = Math.min(Number(first.meta?.last_page) || 1, MAX_PRODUCT_PAGES)
    for (let page = 2; page <= lastPage; page++) {
      const res = await api<Paginated>('/products', { page })
      for (const slug of slugsOf(res.data)) paths.push(`/p/${encodeURIComponent(slug)}`)
    }
  } catch (error) {
    console.error('[sitemap] products fetch failed:', error)
  }

  const urls = [...new Set(paths)]
    .map((path) => `  <url><loc>${escapeXml(SITE + path)}</loc></url>`)
    .join('\n')

  setHeader(event, 'Content-Type', 'application/xml; charset=utf-8')
  // Crawlers re-fetch sitemaps often; an hour of caching spares the API.
  setHeader(event, 'Cache-Control', 'public, max-age=3600')

  return `<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
${urls}
</urlset>
`
})

import type { Locale } from '~/stores/locale'

/**
 * Every piece of interface text, in all three languages, in one place.
 *
 * Each entry must name uz, ru and en — the `satisfies` check below makes a
 * missing translation a type error rather than a blank on the page. Store
 * content (product names, categories, descriptions) is not here: the API
 * returns that already translated.
 *
 * Text may contain `{name}` placeholders, filled from the params passed to
 * `t()`. Where the wording depends on a number (Russian has three plural
 * forms), the entry is a function of the params instead.
 */

export type Params = Record<string, string | number>
type Text = string | ((params: Params) => string)
type Entry = Record<Locale, Text>

/** Russian plural: 1 товар, 2 товара, 5 товаров (and 21 товар, 11 товаров). */
function ruPlural(n: number, one: string, few: string, many: string): string {
  const mod10 = n % 10
  const mod100 = n % 100
  if (mod10 === 1 && mod100 !== 11) return one
  if (mod10 >= 2 && mod10 <= 4 && (mod100 < 12 || mod100 > 14)) return few
  return many
}

const num = (p: Params) => Number(p.n ?? 0)

export const messages = {
  /* ── Shared ─────────────────────────────────────────────────────────── */
  'common.loading': { uz: 'Yuklanmoqda...', ru: 'Загрузка...', en: 'Loading...' },
  'common.error': { uz: 'Xatolik yuz berdi.', ru: 'Произошла ошибка.', en: 'Something went wrong.' },
  'common.errorWith': {
    uz: 'Xatolik yuz berdi: {message}',
    ru: 'Произошла ошибка: {message}',
    en: 'Something went wrong: {message}',
  },
  'common.toCatalog': { uz: "Katalogga o'tish", ru: 'Перейти в каталог', en: 'Go to catalog' },
  'common.toCatalogArrow': { uz: "Katalogga o'tish →", ru: 'Перейти в каталог →', en: 'Go to catalog →' },
  'common.home': { uz: 'Bosh sahifa', ru: 'Главная', en: 'Home' },
  'common.catalog': { uz: 'Katalog', ru: 'Каталог', en: 'Catalog' },
  'common.cart': { uz: 'Savatcha', ru: 'Корзина', en: 'Cart' },
  'common.favorites': { uz: 'Tanlanganlar', ru: 'Избранное', en: 'Favorites' },
  'common.favoritesShort': { uz: 'Sevimlilar', ru: 'Избранное', en: 'Favorites' },
  'common.compare': { uz: 'Taqqoslash', ru: 'Сравнение', en: 'Compare' },
  'common.profile': { uz: 'Profil', ru: 'Профиль', en: 'Profile' },
  'common.myProfile': { uz: 'Mening profilim', ru: 'Мой профиль', en: 'My profile' },
  'common.login': { uz: 'Kirish', ru: 'Войти', en: 'Sign in' },
  'common.register': { uz: "Ro'yxatdan o'tish", ru: 'Регистрация', en: 'Sign up' },
  'common.categories': { uz: 'Kategoriyalar', ru: 'Категории', en: 'Categories' },
  'common.products': { uz: 'Mahsulotlar', ru: 'Товары', en: 'Products' },
  'common.productCount': {
    uz: (p) => `${num(p)} ta mahsulot`,
    ru: (p) => `${num(p)} ${ruPlural(num(p), 'товар', 'товара', 'товаров')}`,
    en: (p) => `${num(p)} ${num(p) === 1 ? 'product' : 'products'}`,
  },
  'common.brand': { uz: 'Brend', ru: 'Бренд', en: 'Brand' },
  'common.price': { uz: 'Narx', ru: 'Цена', en: 'Price' },
  'common.total': { uz: 'Jami', ru: 'Итого', en: 'Total' },
  'common.phone': { uz: 'Telefon', ru: 'Телефон', en: 'Phone' },
  'common.phoneNumber': { uz: 'Telefon raqami', ru: 'Номер телефона', en: 'Phone number' },
  'common.fullName': { uz: 'Ism va familiya', ru: 'Имя и фамилия', en: 'Full name' },
  'common.email': { uz: 'E-mail', ru: 'E-mail', en: 'Email' },
  'common.workingHours': {
    uz: 'Har kuni 9:00 dan 21:00 gacha',
    ru: 'Ежедневно с 9:00 до 21:00',
    en: 'Daily, 9:00 to 21:00',
  },
  'common.noImage': { uz: "Rasm yo'q", ru: 'Нет фото', en: 'No image' },
  'common.pages': { uz: 'Sahifalar', ru: 'Страницы', en: 'Pages' },
  'common.prevPage': { uz: 'Oldingi sahifa', ru: 'Предыдущая страница', en: 'Previous page' },
  'common.nextPage': { uz: 'Keyingi sahifa', ru: 'Следующая страница', en: 'Next page' },

  /* ── Errors from the API layer ──────────────────────────────────────── */
  'errors.tooManyAttempts': {
    uz: "Juda ko'p urinish. Birozdan so'ng qayta urinib ko'ring.",
    ru: 'Слишком много попыток. Попробуйте чуть позже.',
    en: 'Too many attempts. Please try again in a moment.',
  },
  'errors.generic': {
    uz: "Xatolik yuz berdi. Qayta urinib ko'ring.",
    ru: 'Произошла ошибка. Попробуйте ещё раз.',
    en: 'Something went wrong. Please try again.',
  },

  /* ── Generic UI pieces ──────────────────────────────────────────────── */
  'ui.close': { uz: 'Yopish', ru: 'Закрыть', en: 'Close' },
  'ui.breadcrumb': { uz: "Sahifa yo'li", ru: 'Навигационная цепочка', en: 'Breadcrumb' },
  'ui.remove': { uz: 'Olib tashlash', ru: 'Удалить', en: 'Remove' },
  'ui.quantity': { uz: 'Miqdor', ru: 'Количество', en: 'Quantity' },
  'ui.decrease': { uz: '{label}ni kamaytirish', ru: '{label}: уменьшить', en: '{label}: decrease' },
  'ui.increase': { uz: '{label}ni oshirish', ru: '{label}: увеличить', en: '{label}: increase' },
  'ui.rating': { uz: 'Reyting: {value} / 5', ru: 'Рейтинг: {value} из 5', en: 'Rating: {value} out of 5' },
  'locale.choose': { uz: 'Tilni tanlang', ru: 'Выберите язык', en: 'Choose language' },
  'locale.chooseCurrent': {
    uz: 'Tilni tanlang — {current}',
    ru: 'Выберите язык — {current}',
    en: 'Choose language — {current}',
  },

  /* ── Header, menus, search ──────────────────────────────────────────── */
  'header.openMenu': { uz: 'Menyuni ochish', ru: 'Открыть меню', en: 'Open menu' },
  'header.homeLink': { uz: 'Texmart — bosh sahifa', ru: 'Texmart — главная', en: 'Texmart — home' },
  'header.phoneLabel': { uz: 'Telefon: {phone}', ru: 'Телефон: {phone}', en: 'Phone: {phone}' },
  'header.userNav': { uz: 'Foydalanuvchi', ru: 'Пользователь', en: 'Account' },
  'header.catalogButton': { uz: 'Mahsulotlar katalogi', ru: 'Каталог товаров', en: 'Product catalog' },
  'mega.all': { uz: 'Barcha {name}', ru: 'Все {name}', en: 'All {name}' },
  'mega.noSubcategories': {
    uz: "Bu kategoriyada bo'limlar yo'q.",
    ru: 'В этой категории нет подразделов.',
    en: 'This category has no subcategories.',
  },
  'mega.brands': { uz: 'Brendlar', ru: 'Бренды', en: 'Brands' },
  'tabbar.label': { uz: 'Asosiy navigatsiya', ru: 'Основная навигация', en: 'Main navigation' },
  'search.label': { uz: "Mahsulotlar bo'yicha qidiruv", ru: 'Поиск по товарам', en: 'Search products' },
  'search.placeholder': { uz: 'Qidiruv', ru: 'Поиск', en: 'Search' },
  'search.submit': { uz: 'Qidirish', ru: 'Найти', en: 'Search' },
  'search.suggestions': { uz: 'Qidiruv takliflari', ru: 'Подсказки поиска', en: 'Search suggestions' },
  'search.allResults': {
    uz: "«{q}» bo'yicha barcha natijalar",
    ru: 'Все результаты по запросу «{q}»',
    en: 'All results for “{q}”',
  },
  'search.enterTerm': { uz: "Qidiruv so'zini kiriting.", ru: 'Введите поисковый запрос.', en: 'Enter a search term.' },
  'search.resultsFor': {
    uz: "«{q}» bo'yicha natijalar",
    ru: 'Результаты по запросу «{q}»',
    en: 'Results for “{q}”',
  },
  'search.noResults': {
    uz: "«{q}» bo'yicha hech narsa topilmadi.",
    ru: 'По запросу «{q}» ничего не найдено.',
    en: 'Nothing found for “{q}”.',
  },

  /* ── Footer ─────────────────────────────────────────────────────────── */
  'footer.customers': { uz: 'Xaridorlarga', ru: 'Покупателям', en: 'For customers' },
  'footer.faq': { uz: 'Savol-javob', ru: 'Вопросы и ответы', en: 'FAQ' },
  'footer.howToOrder': { uz: 'Saytda buyurtma berish', ru: 'Как оформить заказ', en: 'How to order' },
  'footer.returns': { uz: 'Qaytarish va almashtirish', ru: 'Возврат и обмен', en: 'Returns and exchanges' },
  'footer.about': { uz: 'Biz haqimizda', ru: 'О нас', en: 'About us' },
  'footer.contact': { uz: 'Aloqa', ru: 'Контакты', en: 'Contact' },
  'footer.tagline': {
    uz: "Maishiy texnika va elektronika. O'zbekiston bo'ylab yetkazib berish.",
    ru: 'Бытовая техника и электроника. Доставка по всему Узбекистану.',
    en: 'Home appliances and electronics. Delivery across Uzbekistan.',
  },
  'footer.feedback': { uz: 'Qayta aloqa', ru: 'Обратная связь', en: 'Feedback' },
  'footer.leaveMessage': { uz: 'Xabar qoldirish', ru: 'Оставить сообщение', en: 'Leave a message' },
  'footer.copyright': {
    uz: "{year} © Texmart — internet-do'kon",
    ru: '{year} © Texmart — интернет-магазин',
    en: '{year} © Texmart — online store',
  },
  'footer.disclaimer': {
    uz: "Portfolio loyihasi. Hech qanday real do'kon bilan bog'liq emas.",
    ru: 'Портфолио-проект. Не связан ни с одним реальным магазином.',
    en: 'A portfolio project. Not affiliated with any real store.',
  },

  /* ── Product card and actions ───────────────────────────────────────── */
  'product.brandLine': { uz: 'Brend: {name}', ru: 'Бренд: {name}', en: 'Brand: {name}' },
  'actions.addFavorite': { uz: "Tanlanganlarga qo'shish", ru: 'Добавить в избранное', en: 'Add to favorites' },
  'actions.removeFavorite': {
    uz: 'Tanlanganlardan olib tashlash',
    ru: 'Убрать из избранного',
    en: 'Remove from favorites',
  },
  'actions.addCompare': { uz: "Taqqoslashga qo'shish", ru: 'Добавить к сравнению', en: 'Add to compare' },
  'actions.removeCompare': {
    uz: 'Taqqoslashdan olib tashlash',
    ru: 'Убрать из сравнения',
    en: 'Remove from compare',
  },
  'actions.compareFull': {
    uz: "Eng ko'pi bilan 4 ta mahsulotni solishtirish mumkin",
    ru: 'Сравнивать можно не более 4 товаров',
    en: 'You can compare up to 4 products',
  },

  /* ── Home ───────────────────────────────────────────────────────────── */
  'home.title': {
    uz: 'Maishiy texnika va elektronika',
    ru: 'Бытовая техника и электроника',
    en: 'Home appliances and electronics',
  },
  'home.description': {
    uz: "Texmart — smartfonlar, noutbuklar, televizorlar, sovutgichlar va maishiy texnika. Muddatli to'lov 24 oygacha, O'zbekiston bo'ylab yetkazib berish.",
    ru: 'Texmart — смартфоны, ноутбуки, телевизоры, холодильники и бытовая техника. Рассрочка до 24 месяцев, доставка по всему Узбекистану.',
    en: 'Texmart — smartphones, laptops, TVs, refrigerators and home appliances. Installments up to 24 months, delivery across Uzbekistan.',
  },
  'home.h1': {
    uz: "Texmart — maishiy texnika va elektronika onlayn do'koni",
    ru: 'Texmart — онлайн-магазин бытовой техники и электроники',
    en: 'Texmart — online store for home appliances and electronics',
  },
  'home.seeAll': { uz: "Hammasini ko'rish →", ru: 'Смотреть все →', en: 'See all →' },
  'trust.warranty': { uz: 'Rasmiy kafolat', ru: 'Официальная гарантия', en: 'Official warranty' },
  'trust.warrantyBody': {
    uz: 'Barcha mahsulotlarga ishlab chiqaruvchi kafolati',
    ru: 'Гарантия производителя на все товары',
    en: "Manufacturer's warranty on every product",
  },
  'trust.delivery': { uz: 'Tez yetkazib berish', ru: 'Быстрая доставка', en: 'Fast delivery' },
  'trust.deliveryBody': {
    uz: "O'zbekiston bo'ylab 1–3 kun ichida",
    ru: 'По Узбекистану за 1–3 дня',
    en: 'Across Uzbekistan in 1–3 days',
  },
  'trust.installment': { uz: "Muddatli to'lov", ru: 'Рассрочка', en: 'Installments' },
  'trust.installmentBody': {
    uz: "24 oygacha, boshlang'ich to'lovsiz",
    ru: 'До 24 месяцев без первоначального взноса',
    en: 'Up to 24 months, no down payment',
  },
  'trust.stores': { uz: "30 ta do'kon", ru: '30 магазинов', en: '30 stores' },
  'trust.storesBody': {
    uz: "Buyurtmani do'kondan olib ketish mumkin",
    ru: 'Заказ можно забрать в магазине',
    en: 'Pick up your order in store',
  },

  /* ── Catalog and category ───────────────────────────────────────────── */
  'catalog.sortNewest': { uz: 'Yangilari', ru: 'Сначала новые', en: 'Newest' },
  'catalog.sortCheap': { uz: 'Avval arzonlari', ru: 'Сначала дешевле', en: 'Price: low to high' },
  'catalog.sortExpensive': { uz: 'Avval qimmatlari', ru: 'Сначала дороже', en: 'Price: high to low' },
  'catalog.allProducts': { uz: 'Barcha mahsulotlar', ru: 'Все товары', en: 'All products' },
  'catalog.sortBy': { uz: 'Saralash:', ru: 'Сортировка:', en: 'Sort by:' },
  'catalog.empty': { uz: 'Mahsulotlar topilmadi.', ru: 'Товары не найдены.', en: 'No products found.' },
  'category.loading': { uz: 'Mahsulotlar yuklanmoqda...', ru: 'Загрузка товаров...', en: 'Loading products...' },
  'category.empty': {
    uz: 'Ushbu kategoriyada mahsulotlar topilmadi.',
    ru: 'В этой категории пока нет товаров.',
    en: 'There are no products in this category yet.',
  },

  /* ── Product page ───────────────────────────────────────────────────── */
  'product.loading': {
    uz: "Mahsulot ma'lumotlari yuklanmoqda...",
    ru: 'Загрузка информации о товаре...',
    en: 'Loading product details...',
  },
  'product.prevImage': { uz: 'Oldingi rasm', ru: 'Предыдущее фото', en: 'Previous image' },
  'product.nextImage': { uz: 'Keyingi rasm', ru: 'Следующее фото', en: 'Next image' },
  'product.noImage': { uz: "Mahsulot rasmi yo'q", ru: 'Нет фото товара', en: 'No product photo' },
  'product.addToCart': { uz: "Savatga qo'shish", ru: 'В корзину', en: 'Add to cart' },

  /* ── Cart ───────────────────────────────────────────────────────────── */
  'cart.empty': { uz: "Savatchangiz bo'sh.", ru: 'Ваша корзина пуста.', en: 'Your cart is empty.' },
  'cart.startShopping': { uz: 'Xarid qilishni boshlash →', ru: 'Перейти к покупкам →', en: 'Start shopping →' },
  'cart.sku': { uz: 'Mahsulot kodi: {sku}', ru: 'Артикул: {sku}', en: 'SKU: {sku}' },
  'cart.remove': { uz: "O'chirish", ru: 'Удалить', en: 'Remove' },
  'cart.decrease': { uz: 'Kamaytirish', ru: 'Уменьшить', en: 'Decrease' },
  'cart.increase': { uz: "Ko'paytirish", ru: 'Увеличить', en: 'Increase' },
  'cart.summary': { uz: 'Sizning savatchangiz', ru: 'Ваша корзина', en: 'Your cart' },
  'cart.pieces': { uz: '{n} dona', ru: '{n} шт.', en: '{n} pcs' },
  'cart.totalColon': { uz: 'Jami:', ru: 'Итого:', en: 'Total:' },
  'cart.checkout': { uz: 'Rasmiylashtirish', ru: 'Перейти к оформлению', en: 'Checkout' },

  /* ── Compare and favorites ──────────────────────────────────────────── */
  'compare.clearAll': { uz: 'Hammasini tozalash', ru: 'Очистить всё', en: 'Clear all' },
  'compare.empty': {
    uz: "Taqqoslash ro'yxati bo'sh.",
    ru: 'Список сравнения пуст.',
    en: 'Your compare list is empty.',
  },
  'compare.addOneMore': {
    uz: "Yana bitta mahsulot qo'shing.",
    ru: 'Добавьте ещё один товар.',
    en: 'Add one more product.',
  },
  'compare.hint': {
    uz: 'Taqqoslash uchun 2 tadan 4 tagacha mahsulot tanlang.',
    ru: 'Выберите от 2 до 4 товаров для сравнения.',
    en: 'Choose 2 to 4 products to compare.',
  },
  'compare.loadError': {
    uz: "Mahsulotlarni yuklab bo'lmadi. Ba'zilari o'chirilgan bo'lishi mumkin.",
    ru: 'Не удалось загрузить товары. Возможно, некоторые из них удалены.',
    en: "Couldn't load the products. Some of them may have been removed.",
  },
  'compare.clearList': { uz: "Ro'yxatni tozalash", ru: 'Очистить список', en: 'Clear the list' },
  'compare.product': { uz: 'Mahsulot', ru: 'Товар', en: 'Product' },
  'favorites.empty': {
    uz: "Tanlangan mahsulotlar yo'q.",
    ru: 'В избранном пока ничего нет.',
    en: 'You have no favorites yet.',
  },
  'favorites.hint': {
    uz: 'Mahsulot kartasidagi yurakchani bosing.',
    ru: 'Нажмите на сердечко на карточке товара.',
    en: 'Tap the heart on a product card.',
  },

  /* ── Sign in, sign up, profile ──────────────────────────────────────── */
  'auth.loginHint': {
    uz: 'Telefon raqamingiz va parolingizni kiriting.',
    ru: 'Введите номер телефона и пароль.',
    en: 'Enter your phone number and password.',
  },
  'auth.password': { uz: 'Parol', ru: 'Пароль', en: 'Password' },
  'auth.passwordMin': {
    uz: 'Parol (kamida 8 belgi)',
    ru: 'Пароль (не менее 8 символов)',
    en: 'Password (at least 8 characters)',
  },
  'auth.confirmPassword': { uz: 'Parolni tasdiqlang', ru: 'Повторите пароль', en: 'Confirm password' },
  'auth.showPassword': { uz: "Parolni ko'rsatish", ru: 'Показать пароль', en: 'Show password' },
  'auth.hidePassword': { uz: 'Parolni yashirish', ru: 'Скрыть пароль', en: 'Hide password' },
  'auth.passwordsMismatch': { uz: 'Parollar mos kelmadi.', ru: 'Пароли не совпадают.', en: 'Passwords do not match.' },
  'auth.signingIn': { uz: 'Kirilmoqda...', ru: 'Вход...', en: 'Signing in...' },
  'auth.submitting': { uz: 'Yuborilmoqda...', ru: 'Отправка...', en: 'Submitting...' },
  'auth.noAccount': { uz: "Hisobingiz yo'qmi?", ru: 'Нет аккаунта?', en: "Don't have an account?" },
  'auth.haveAccount': { uz: 'Hisobingiz bormi?', ru: 'Уже есть аккаунт?', en: 'Already have an account?' },
  'auth.logout': { uz: 'Chiqish', ru: 'Выйти', en: 'Sign out' },

  /* ── Checkout ───────────────────────────────────────────────────────── */
  'checkout.crumb': { uz: 'Rasmiylashtirish', ru: 'Оформление заказа', en: 'Checkout' },
  'checkout.heading': { uz: 'Buyurtmani rasmiylashtirish', ru: 'Оформление заказа', en: 'Checkout' },
  'checkout.phoneRequired': {
    uz: 'Telefon raqamini kiriting',
    ru: 'Введите номер телефона',
    en: 'Enter your phone number',
  },
  'checkout.phoneInvalid': {
    uz: "Telefon raqami noto'g'ri. Masalan: +998 90 123 45 67",
    ru: 'Неверный номер телефона. Например: +998 90 123 45 67',
    en: 'That phone number is not valid. Example: +998 90 123 45 67',
  },
  'checkout.addressRequired': {
    uz: 'Yetkazib berish manzilini kiriting',
    ru: 'Введите адрес доставки',
    en: 'Enter a delivery address',
  },
  'checkout.addressShort': {
    uz: "Manzilni to'liqroq yozing: shahar, ko'cha, uy va xonadon",
    ru: 'Укажите адрес подробнее: город, улица, дом и квартира',
    en: 'Please give the full address: city, street, building and apartment',
  },
  'checkout.addressLong': {
    uz: 'Manzil 255 ta belgidan oshmasligi kerak',
    ru: 'Адрес должен быть не длиннее 255 символов',
    en: 'The address must be 255 characters or fewer',
  },
  'checkout.cartLoadError': {
    uz: "Savatchani yuklab bo'lmadi. Sahifani yangilab ko'ring.",
    ru: 'Не удалось загрузить корзину. Попробуйте обновить страницу.',
    en: "Couldn't load your cart. Try refreshing the page.",
  },
  'checkout.emptyTitle': { uz: "Savatchangiz bo'sh", ru: 'Ваша корзина пуста', en: 'Your cart is empty' },
  'checkout.emptyDescription': {
    uz: 'Rasmiylashtirish uchun avval mahsulot tanlang.',
    ru: 'Чтобы оформить заказ, сначала выберите товары.',
    en: 'Add some products before checking out.',
  },
  'checkout.contactSection': { uz: "1. Aloqa ma'lumotlari", ru: '1. Контактные данные', en: '1. Contact details' },
  'checkout.fromProfile': { uz: 'Profilingizdan olindi', ru: 'Из вашего профиля', en: 'Taken from your profile' },
  'checkout.phoneHint': {
    uz: "Buyurtmani tasdiqlash uchun qo'ng'iroq qilamiz",
    ru: 'Мы позвоним, чтобы подтвердить заказ',
    en: "We'll call to confirm your order",
  },
  'checkout.addressSection': {
    uz: '2. Yetkazib berish manzili',
    ru: '2. Адрес доставки',
    en: '2. Delivery address',
  },
  'checkout.address': { uz: 'Manzil', ru: 'Адрес', en: 'Address' },
  'checkout.addressPlaceholder': {
    uz: 'Toshkent, Chilonzor tumani, 5-kvartal, 12-uy, 34-xonadon',
    ru: 'Ташкент, Чиланзарский район, 5-й квартал, дом 12, кв. 34',
    en: 'Tashkent, Chilanzar district, block 5, building 12, apt 34',
  },
  'checkout.addressHint': {
    uz: "Shahar, tuman, ko'cha, uy va xonadon raqami",
    ru: 'Город, район, улица, дом и квартира',
    en: 'City, district, street, building and apartment',
  },
  'checkout.deliveryNote': {
    uz: "Yetkazib berish O'zbekiston bo'ylab 1–3 kun ichida. Narxi va to'lov usuli operator buyurtmani tasdiqlaganda kelishiladi.",
    ru: 'Доставка по Узбекистану за 1–3 дня. Стоимость и способ оплаты согласуются, когда оператор подтвердит заказ.',
    en: 'Delivery across Uzbekistan takes 1–3 days. The cost and payment method are agreed when an operator confirms the order.',
  },
  'checkout.yourOrder': { uz: 'Buyurtmangiz', ru: 'Ваш заказ', en: 'Your order' },
  'checkout.delivery': { uz: 'Yetkazib berish', ru: 'Доставка', en: 'Delivery' },
  'checkout.byAgreement': { uz: 'Kelishiladi', ru: 'По договорённости', en: 'To be agreed' },
  'checkout.placeOrder': { uz: 'Buyurtma berish', ru: 'Оформить заказ', en: 'Place order' },
  'checkout.termsBefore': {
    uz: 'Tugmani bosish orqali',
    ru: 'Нажимая кнопку, вы принимаете условия',
    en: 'By pressing the button you accept the',
  },
  'checkout.termsLink': { uz: 'ommaviy oferta', ru: 'публичной оферты', en: 'public offer' },
  'checkout.termsAfter': { uz: ' shartlariga rozilik bildirasiz.', ru: '.', en: ' terms.' },

  /* ── Order confirmation ─────────────────────────────────────────────── */
  'success.title': { uz: 'Buyurtma qabul qilindi', ru: 'Заказ принят', en: 'Order received' },
  'success.notFound': { uz: 'Buyurtma topilmadi', ru: 'Заказ не найден', en: 'Order not found' },
  'success.notFoundDescription': {
    uz: 'Bu buyurtma mavjud emas yoki sizga tegishli emas.',
    ru: 'Такого заказа нет, или он оформлен не вами.',
    en: "This order doesn't exist or doesn't belong to you.",
  },
  'success.heading': {
    uz: 'Buyurtmangiz qabul qilindi',
    ru: 'Ваш заказ принят',
    en: 'Your order has been received',
  },
  'success.callBefore': {
    uz: 'Operatorimiz tez orada',
    ru: 'Наш оператор скоро позвонит на номер',
    en: 'Our operator will shortly call',
  },
  'success.callAfter': {
    uz: "raqamiga qo'ng'iroq qilib, buyurtmani tasdiqlaydi.",
    ru: 'и подтвердит заказ.',
    en: 'to confirm the order.',
  },
  'success.orderNumber': { uz: 'Buyurtma raqami', ru: 'Номер заказа', en: 'Order number' },
  'success.status': { uz: 'Holati', ru: 'Статус', en: 'Status' },
  'success.date': { uz: 'Sana', ru: 'Дата', en: 'Date' },
  'success.shippingAddress': { uz: 'Yetkazib berish manzili', ru: 'Адрес доставки', en: 'Delivery address' },
  'success.continue': { uz: 'Xaridni davom ettirish', ru: 'Продолжить покупки', en: 'Continue shopping' },
  'status.pending': { uz: 'Kutilmoqda', ru: 'Ожидает', en: 'Pending' },
  'status.confirmed': { uz: 'Tasdiqlandi', ru: 'Подтверждён', en: 'Confirmed' },
  'status.shipped': { uz: "Yo'lda", ru: 'В пути', en: 'Shipped' },
  'status.delivered': { uz: 'Yetkazildi', ru: 'Доставлен', en: 'Delivered' },
  'status.cancelled': { uz: 'Bekor qilindi', ru: 'Отменён', en: 'Cancelled' },

  /* ── About ──────────────────────────────────────────────────────────── */
  'about.description': {
    uz: "Texmart — maishiy texnika va elektronika internet-do'koni. Laravel va Nuxt asosida yaratilgan portfolio loyihasi.",
    ru: 'Texmart — интернет-магазин бытовой техники и электроники. Портфолио-проект на Laravel и Nuxt.',
    en: 'Texmart — an online store for home appliances and electronics. A portfolio project built with Laravel and Nuxt.',
  },
  'about.noteStrong': { uz: 'Bu portfolio loyihasi.', ru: 'Это портфолио-проект.', en: 'This is a portfolio project.' },
  'about.note': {
    uz: 'Saytda haqiqiy savdo amalga oshirilmaydi — berilgan buyurtmalar faqat namoyish uchun.',
    ru: 'На сайте ничего не продаётся по-настоящему — оформленные заказы нужны только для демонстрации.',
    en: 'Nothing is actually sold here — orders placed on the site are for demonstration only.',
  },
  'about.body': {
    uz: "Texmart — maishiy texnika va elektronika internet-do'koni. Katalogda smartfonlar, noutbuklar, televizorlar, sovutgichlar, kir yuvish mashinalari, konditsionerlar va uy uchun kichik texnika bor. Mahsulotlarni brend, narx va xususiyatlar bo'yicha filtrlash, taqqoslash, savatchaga qo'shish va buyurtma berish mumkin.",
    ru: 'Texmart — интернет-магазин бытовой техники и электроники. В каталоге смартфоны, ноутбуки, телевизоры, холодильники, стиральные машины, кондиционеры и мелкая техника для дома. Товары можно фильтровать по бренду, цене и характеристикам, сравнивать, добавлять в корзину и заказывать.',
    en: 'Texmart is an online store for home appliances and electronics. The catalog has smartphones, laptops, TVs, refrigerators, washing machines, air conditioners and small appliances for the home. You can filter products by brand, price and specifications, compare them, add them to the cart and place an order.',
  },
  'about.stack': { uz: 'Texnologiyalar', ru: 'Технологии', en: 'Tech stack' },
  'about.server': { uz: 'Server', ru: 'Сервер', en: 'Server' },
  'about.author': { uz: 'Muallif:', ru: 'Автор:', en: 'Author:' },

  /* ── Contact ────────────────────────────────────────────────────────── */
  'contact.description': {
    uz: "Texmart bilan bog'lanish: telefon, e-mail va Telegram. Har kuni 9:00 dan 21:00 gacha.",
    ru: 'Связаться с Texmart: телефон, e-mail и Telegram. Ежедневно с 9:00 до 21:00.',
    en: 'Contact Texmart by phone, email or Telegram. Daily, 9:00 to 21:00.',
  },
  'contact.intro': {
    uz: "Savollaringiz bo'lsa, quyidagi usullardan biri orqali bog'laning.",
    ru: 'Если у вас есть вопросы, свяжитесь с нами любым из способов ниже.',
    en: 'If you have any questions, get in touch using one of the options below.',
  },
  'contact.hours': { uz: 'Ish vaqti', ru: 'Время работы', en: 'Working hours' },

  /* ── Help ───────────────────────────────────────────────────────────── */
  'help.title': { uz: 'Yordam', ru: 'Помощь', en: 'Help' },
  'help.description': {
    uz: "Texmart bo'yicha savol-javoblar, saytda buyurtma berish tartibi va qaytarish haqida ma'lumot.",
    ru: 'Вопросы и ответы о Texmart, порядок оформления заказа на сайте и информация о возврате.',
    en: 'Texmart FAQ, how to place an order on the site, and information about returns.',
  },
  'help.q1': {
    uz: "Ro'yxatdan o'tmasdan savatchaga mahsulot qo'sha olamanmi?",
    ru: 'Можно ли добавить товар в корзину без регистрации?',
    en: 'Can I add products to the cart without signing up?',
  },
  'help.a1': {
    uz: "Ha. Savatcha hisobsiz ham ishlaydi. Keyin ro'yxatdan o'tsangiz yoki kirsangiz, savatchadagi mahsulotlar hisobingizga o'tkaziladi.",
    ru: 'Да. Корзина работает и без аккаунта. Когда вы зарегистрируетесь или войдёте, товары из корзины перенесутся в ваш аккаунт.',
    en: 'Yes. The cart works without an account. When you later sign up or sign in, the items in your cart move to your account.',
  },
  'help.q2': {
    uz: 'Mahsulotlarni qanday taqqoslash mumkin?',
    ru: 'Как сравнить товары?',
    en: 'How do I compare products?',
  },
  'help.a2': {
    uz: "Mahsulot kartochkasidagi taqqoslash belgisini bosing va 4 tagacha mahsulot tanlang. Ularning xususiyatlari Taqqoslash sahifasida yonma-yon ko'rsatiladi.",
    ru: 'Нажмите значок сравнения на карточке товара и выберите до 4 товаров. Их характеристики будут показаны рядом на странице «Сравнение».',
    en: 'Press the compare icon on a product card and pick up to 4 products. Their specifications are shown side by side on the Compare page.',
  },
  'help.q3': {
    uz: "Buyurtmamni qayerda ko'raman?",
    ru: 'Где посмотреть мой заказ?',
    en: 'Where can I see my order?',
  },
  'help.a3': {
    uz: "Buyurtma bergach, tasdiqlash sahifasida uning raqami, holati, manzili va tarkibi ko'rsatiladi. Buyurtma hisobingizga bog'lanadi, shuning uchun uni ko'rish uchun hisobga kirgan bo'lishingiz kerak.",
    ru: 'После оформления на странице подтверждения показываются номер заказа, статус, адрес и состав. Заказ привязан к вашему аккаунту, поэтому, чтобы его увидеть, нужно войти.',
    en: 'Once you place an order, the confirmation page shows its number, status, address and contents. The order is linked to your account, so you need to be signed in to see it.',
  },
  'help.step1': {
    uz: "Katalogdan mahsulotni tanlab, savatchaga qo'shing.",
    ru: 'Выберите товар в каталоге и добавьте его в корзину.',
    en: 'Pick a product in the catalog and add it to the cart.',
  },
  'help.step2': {
    uz: 'Savatchani ochib, mahsulotlar va miqdorni tekshiring.',
    ru: 'Откройте корзину и проверьте товары и их количество.',
    en: 'Open the cart and check the products and quantities.',
  },
  'help.step3': {
    uz: "«Rasmiylashtirish» tugmasini bosing. Hisobga kirmagan bo'lsangiz, kirish yoki ro'yxatdan o'tish so'raladi.",
    ru: 'Нажмите «Перейти к оформлению». Если вы не вошли в аккаунт, вас попросят войти или зарегистрироваться.',
    en: 'Press “Checkout”. If you are not signed in, you will be asked to sign in or sign up.',
  },
  'help.step4': {
    uz: 'Telefon raqamingiz va yetkazib berish manzilini kiriting.',
    ru: 'Укажите номер телефона и адрес доставки.',
    en: 'Enter your phone number and delivery address.',
  },
  'help.step5': {
    uz: "«Buyurtma berish» tugmasini bosing — buyurtma raqami ekranda ko'rsatiladi.",
    ru: 'Нажмите «Оформить заказ» — на экране появится номер заказа.',
    en: 'Press “Place order” — the order number appears on screen.',
  },
  'help.returnsBody': {
    uz: "Texmart — portfolio loyihasi. Saytda haqiqiy to'lov va yetkazib berish yo'q, shuning uchun qaytarish yoki almashtirish ham amalga oshirilmaydi: berilgan buyurtmalar faqat namoyish uchun. Savollaringiz bo'lsa,",
    ru: 'Texmart — портфолио-проект. На сайте нет настоящей оплаты и доставки, поэтому возврат и обмен тоже не проводятся: оформленные заказы нужны только для демонстрации. Если у вас есть вопросы,',
    en: 'Texmart is a portfolio project. There is no real payment or delivery, so there are no returns or exchanges either: orders placed are for demonstration only. If you have any questions,',
  },
  'help.returnsLink': { uz: "biz bilan bog'laning", ru: 'свяжитесь с нами', en: 'get in touch' },
} satisfies Record<string, Entry>

export type MessageKey = keyof typeof messages

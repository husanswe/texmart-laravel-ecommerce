<?php

/**
 * Russian and English translations of the store's content, applied by
 * TranslationSeeder. Keyed by slug (categories, attributes, products) or SKU
 * (variants) so it matches existing rows on any database, including
 * production, without depending on ids.
 *
 * Where a `uz` entry is given it replaces the stored Uzbek text — used for
 * content that was originally stored in English (attribute names, colours,
 * variant names). Elsewhere the existing Uzbek is kept as is.
 *
 * Products whose names are pure brand/model strings (e.g. "Xiaomi Redmi 15C")
 * have no name entry: they read the same in every language, and the Uzbek
 * fallback covers them. Descriptions live in product_descriptions.php.
 */

return [

    'categories' => [
        'smartfonlar' => ['ru' => 'Смартфоны', 'en' => 'Smartphones'],
        'apple-iphone' => ['ru' => 'Apple iPhone', 'en' => 'Apple iPhone'],
        'samsung-smartfonlar' => ['ru' => 'Смартфоны Samsung', 'en' => 'Samsung smartphones'],
        'xiaomi-smartfonlar' => ['ru' => 'Смартфоны Xiaomi', 'en' => 'Xiaomi smartphones'],
        'noutbuklar' => ['ru' => 'Ноутбуки', 'en' => 'Laptops'],
        'macbook' => ['ru' => 'MacBook', 'en' => 'MacBook'],
        'noutbuk-hp' => ['ru' => 'Ноутбуки HP', 'en' => 'HP laptops'],
        'noutbuk-asus' => ['ru' => 'Ноутбуки Asus', 'en' => 'Asus laptops'],
        'televizorlar' => ['ru' => 'Телевизоры', 'en' => 'TVs'],
        'samsung-tv' => ['ru' => 'Телевизоры Samsung', 'en' => 'Samsung TVs'],
        'lg-tv' => ['ru' => 'Телевизоры LG', 'en' => 'LG TVs'],
        'sovutgichlar' => ['ru' => 'Холодильники', 'en' => 'Refrigerators'],
        'lg-fridge' => ['ru' => 'Холодильники LG', 'en' => 'LG refrigerators'],
        'kir-yuvish-mashinalari' => ['ru' => 'Стиральные машины', 'en' => 'Washing machines'],
        'lg-washing-machine' => ['ru' => 'Стиральные машины LG', 'en' => 'LG washing machines'],
        'air-conditioner' => ['ru' => 'Кондиционеры', 'en' => 'Air conditioners'],
        'lg-air-conditioner' => ['ru' => 'Кондиционеры LG', 'en' => 'LG air conditioners'],
        'artel-air-conditioner' => ['ru' => 'Кондиционеры Artel', 'en' => 'Artel air conditioners'],
        'uy-uchun-kichik-texnika' => ['ru' => 'Мелкая бытовая техника', 'en' => 'Small home appliances'],
        'polaris-soch-quritgich' => ['ru' => 'Фены Polaris', 'en' => 'Polaris hair dryers'],
    ],

    // Attribute names and units were stored in English; all three languages given.
    'attributes' => [
        'ram' => [
            'name' => ['uz' => 'Operativ xotira', 'ru' => 'Оперативная память', 'en' => 'RAM'],
            'unit' => ['uz' => 'GB', 'ru' => 'ГБ', 'en' => 'GB'],
        ],
        'storage' => [
            'name' => ['uz' => 'Ichki xotira', 'ru' => 'Встроенная память', 'en' => 'Storage'],
            'unit' => ['uz' => 'GB', 'ru' => 'ГБ', 'en' => 'GB'],
        ],
        'screen-size' => [
            'name' => ['uz' => 'Ekran diagonali', 'ru' => 'Диагональ экрана', 'en' => 'Screen size'],
            'unit' => ['uz' => 'dyuym', 'ru' => 'дюйм', 'en' => 'inch'],
        ],
        'resolution' => [
            'name' => ['uz' => 'Ekran ruxsati', 'ru' => 'Разрешение экрана', 'en' => 'Resolution'],
        ],
        'refresh-rate' => [
            'name' => ['uz' => 'Yangilanish chastotasi', 'ru' => 'Частота обновления', 'en' => 'Refresh rate'],
            'unit' => ['uz' => 'Gts', 'ru' => 'Гц', 'en' => 'Hz'],
        ],
        'screen-type' => [
            'name' => ['uz' => 'Ekran turi', 'ru' => 'Тип экрана', 'en' => 'Screen type'],
        ],
        'battery' => [
            'name' => ['uz' => 'Batareya sig\'imi', 'ru' => 'Ёмкость аккумулятора', 'en' => 'Battery'],
            'unit' => ['uz' => 'mA·soat', 'ru' => 'мА·ч', 'en' => 'mAh'],
        ],
        'color' => [
            'name' => ['uz' => 'Rang', 'ru' => 'Цвет', 'en' => 'Color'],
        ],
        'capacity' => [
            'name' => ['uz' => 'Hajm', 'ru' => 'Объём', 'en' => 'Capacity'],
            'unit' => ['uz' => 'L', 'ru' => 'л', 'en' => 'L'],
        ],
        'ac-capacity' => [
            'name' => ['uz' => 'Sovutish quvvati', 'ru' => 'Холодопроизводительность', 'en' => 'Cooling capacity'],
            'unit' => ['uz' => 'tonna', 'ru' => 'тонна', 'en' => 'ton'],
        ],
        'power' => [
            'name' => ['uz' => 'Quvvat', 'ru' => 'Мощность', 'en' => 'Power'],
            'unit' => ['uz' => 'Vt', 'ru' => 'Вт', 'en' => 'W'],
        ],
    ],

    // Attribute values, keyed by the English text they were stored as.
    'attribute_values' => [
        'Black' => ['uz' => 'Qora', 'ru' => 'Чёрный', 'en' => 'Black'],
        'White' => ['uz' => 'Oq', 'ru' => 'Белый', 'en' => 'White'],
        'Blue' => ['uz' => 'Ko\'k', 'ru' => 'Синий', 'en' => 'Blue'],
        'Silver' => ['uz' => 'Kumushrang', 'ru' => 'Серебристый', 'en' => 'Silver'],
        'Stainless Steel' => ['uz' => 'Zanglamas po\'lat', 'ru' => 'Нержавеющая сталь', 'en' => 'Stainless steel'],
        'Purple' => ['uz' => 'Binafsha', 'ru' => 'Фиолетовый', 'en' => 'Purple'],
        'Dark Blue' => ['uz' => 'To\'q ko\'k', 'ru' => 'Тёмно-синий', 'en' => 'Dark blue'],
        'Red' => ['uz' => 'Qizil', 'ru' => 'Красный', 'en' => 'Red'],
    ],

    // Units inside measured values such as "322 L" or "700 W".
    'value_units' => [
        'L' => ['uz' => 'L', 'ru' => 'л', 'en' => 'L'],
        'kg' => ['uz' => 'kg', 'ru' => 'кг', 'en' => 'kg'],
        'W' => ['uz' => 'Vt', 'ru' => 'Вт', 'en' => 'W'],
        'BTU' => ['uz' => 'BTU', 'ru' => 'BTU', 'en' => 'BTU'],
    ],

    'product_names' => [
        'chang-yutgich-samsung-vc20m255bwb-uz' => ['ru' => 'Пылесос Samsung VC20M255BWB/UZ', 'en' => 'Samsung VC20M255BWB/UZ Vacuum Cleaner'],
        'chang-yutgich-lg-vc73189nhts' => ['ru' => 'Пылесос LG VC73189NHTS', 'en' => 'LG VC73189NHTS Vacuum Cleaner'],
        'kir-yuvish-mashinasi-samsung-ww70ag4s21veld' => ['ru' => 'Стиральная машина Samsung WW70AG4S21VELD', 'en' => 'Samsung WW70AG4S21VELD Washing Machine'],
        'kir-yuvish-mashinasi-toshiba-tw-bl80a2uz-wk' => ['ru' => 'Стиральная машина Toshiba TW-BL80A2UZ(WK)', 'en' => 'Toshiba TW-BL80A2UZ(WK) Washing Machine'],
        'kir-yuvish-mashinasi-hisense-wfqp7012evm' => ['ru' => 'Стиральная машина Hisense WFQP7012EVM', 'en' => 'Hisense WFQP7012EVM Washing Machine'],
        'kir-yuvish-mashinasi-lg-f2v3ps6w' => ['ru' => 'Стиральная машина LG F2V3PS6W', 'en' => 'LG F2V3PS6W Washing Machine'],
        'lg-b18ts-konditsioneri' => ['ru' => 'Кондиционер LG B18TS', 'en' => 'LG B18TS Air Conditioner'],
        'samsung-ar09txhqasinua-konditsioneri' => ['ru' => 'Кондиционер Samsung AR09TXHQASINUA', 'en' => 'Samsung AR09TXHQASINUA Air Conditioner'],
        'artel-12hs-s-sir1w12be-konditsioneri' => ['ru' => 'Кондиционер Artel 12HS S SIR1W12BE', 'en' => 'Artel 12HS S SIR1W12BE Air Conditioner'],
        'dazmol-braun-fi3194bk' => ['ru' => 'Утюг Braun FI3194BK', 'en' => 'Braun FI3194BK Iron'],
        'dazmol-philips-dst8021-30' => ['ru' => 'Утюг Philips DST8021/30', 'en' => 'Philips DST8021/30 Iron'],
        'mikrotolqinli-pech-lg-ms2042db' => ['ru' => 'Микроволновая печь LG MS2042DB', 'en' => 'LG MS2042DB Microwave Oven'],
        'mikrotolqinli-pech-samsung-me83krw-1kbw' => ['ru' => 'Микроволновая печь Samsung ME83KRW-1KBW', 'en' => 'Samsung ME83KRW-1KBW Microwave Oven'],
        'elektr-choynak-tefal-ko693110' => ['ru' => 'Электрочайник Tefal KO693110', 'en' => 'Tefal KO693110 Electric Kettle'],
        'elektr-choynak-braun-wk5205bk' => ['ru' => 'Электрочайник Braun WK5205BK', 'en' => 'Braun WK5205BK Electric Kettle'],
        'soch-quritgich-polaris-phd-2289ac' => ['ru' => 'Фен Polaris PHD 2289AC', 'en' => 'Polaris PHD 2289AC Hair Dryer'],
        'soch-quritgich-philips-hps920-00' => ['ru' => 'Фен Philips HPS920/00', 'en' => 'Philips HPS920/00 Hair Dryer'],
        'sovutgich-artel-hd-430-rwene' => ['ru' => 'Холодильник Artel HD 430 RWENE', 'en' => 'Artel HD 430 RWENE Refrigerator'],
        'samsung-rt32fajbdsa-322l-sovutgichi' => ['ru' => 'Холодильник Samsung RT32FAJBDSA 322 л', 'en' => 'Samsung RT32FAJBDSA 322L Refrigerator'],
        'bosch-serie-6-french-door-fridge' => ['ru' => 'Холодильник Bosch Serie 6 French Door', 'en' => 'Bosch Serie 6 French Door Fridge'],
        'lg-tv-nano96-65-inch-8k' => ['ru' => 'Телевизор LG NANO96 65" 8K', 'en' => 'LG NANO96 65-inch 8K TV'],
        'artel-ua43h6502-smart-tv' => ['ru' => 'Смарт-телевизор Artel UA43H3502', 'en' => 'Artel UA43H3502 Smart TV'],
        'samsung-s95h-4k-55' => ['ru' => 'Телевизор Samsung S95H 4K 55"', 'en' => 'Samsung S95H 4K 55-inch TV'],
    ],

    // Variant names were stored in English; all three languages given where
    // there is something to translate. Marketing colour names ("Midnight
    // Black", "Deep Blue") are kept as the manufacturer names them.
    'variants' => [
        'SAMSUNG-VC20M255-VACUUM' => ['uz' => 'Chang yutgich Samsung VC20M255BWB/UZ', 'ru' => 'Пылесос Samsung VC20M255BWB/UZ', 'en' => 'Samsung VC20M255BWB/UZ vacuum cleaner'],
        'LG-VC73189NHTS-VACUUM' => ['uz' => 'Chang yutgich LG VC73189NHTS', 'ru' => 'Пылесос LG VC73189NHTS', 'en' => 'LG VC73189NHTS vacuum cleaner'],
        'WASHING-MACHINE-SAMSUNG-WW70AG4S21VELD' => ['uz' => 'Kir yuvish mashinasi Samsung WW70AG4S21VELD, oq', 'ru' => 'Стиральная машина Samsung WW70AG4S21VELD, белая', 'en' => 'Samsung WW70AG4S21VELD washing machine, white'],
        'WASHING-MACHINE-TOSHIBA-TW-BL80A2UZ(WK)' => ['uz' => 'Kir yuvish mashinasi Toshiba TW-BL80A2UZ(WK), oq', 'ru' => 'Стиральная машина Toshiba TW-BL80A2UZ(WK), белая', 'en' => 'Toshiba TW-BL80A2UZ(WK) washing machine, white'],
        'HIS-WFQP7012EVM-7KG-WHT' => ['uz' => 'Kir yuvish mashinasi Hisense WFQP7012EVM', 'ru' => 'Стиральная машина Hisense WFQP7012EVM', 'en' => 'Hisense WFQP7012EVM washing machine'],
        'WASHING-MACHINE-LG-F2V3PS6W' => ['uz' => 'Kir yuvish mashinasi LG F2V3PS6W, oq', 'ru' => 'Стиральная машина LG F2V3PS6W, белая', 'en' => 'LG F2V3PS6W washing machine, white'],
        'LG-AC-B18TS-WT' => ['uz' => 'Konditsioner LG B18TS, oq', 'ru' => 'Кондиционер LG B18TS, белый', 'en' => 'LG B18TS air conditioner, white'],
        'SMSNG-AC-AR09TXHQASINUA-WT' => ['uz' => 'Konditsioner Samsung AR09TXHQASINUA, oq', 'ru' => 'Кондиционер Samsung AR09TXHQASINUA, белый', 'en' => 'Samsung AR09TXHQASINUA air conditioner, white'],
        'ARTEL-AC-12HSSSIR1W12BE-WT' => ['uz' => 'Konditsioner Artel 12HS S SIR1W12BE, oq', 'ru' => 'Кондиционер Artel 12HS S SIR1W12BE, белый', 'en' => 'Artel 12HS S SIR1W12BE air conditioner, white'],
        'BRAUN-FI3194-IRON' => ['uz' => 'Dazmol Braun FI3194BK, ko\'k', 'ru' => 'Утюг Braun FI3194BK, синий', 'en' => 'Braun FI3194BK iron, blue'],
        'PHILIPS-DST8021-IRON' => ['uz' => 'Dazmol Philips DST8021/30, binafsha', 'ru' => 'Утюг Philips DST8021/30, фиолетовый', 'en' => 'Philips DST8021/30 iron, purple'],
        'LG-MS2042DB-MICROWAVE' => ['uz' => 'Mikroto\'lqinli pech LG MS2042DB', 'ru' => 'Микроволновая печь LG MS2042DB', 'en' => 'LG MS2042DB microwave oven'],
        'SAMSUNG-ME83KRW-MICROWAVE' => ['uz' => 'Mikroto\'lqinli pech Samsung ME83KRW-1KBW', 'ru' => 'Микроволновая печь Samsung ME83KRW-1KBW', 'en' => 'Samsung ME83KRW-1KBW microwave oven'],
        'TEFAL-KO693110-KETTLE' => ['uz' => 'Elektr choynak Tefal KO693110', 'ru' => 'Электрочайник Tefal KO693110', 'en' => 'Tefal KO693110 electric kettle'],
        'BRAUN-WK5205BK-KETTLE' => ['uz' => 'Elektr choynak Braun WK5205BK', 'ru' => 'Электрочайник Braun WK5205BK', 'en' => 'Braun WK5205BK electric kettle'],
        'POLARIS-PHD2289AC-HAIRDRYER' => ['uz' => 'Soch quritgich Polaris PHD 2289AC', 'ru' => 'Фен Polaris PHD 2289AC', 'en' => 'Polaris PHD 2289AC hair dryer'],
        'PHILIPS-HPS920-HAIRDRYER' => ['uz' => 'Soch quritgich Philips HPS920/00', 'ru' => 'Фен Philips HPS920/00', 'en' => 'Philips HPS920/00 hair dryer'],
        // Names as stored, capacities included, even where they disagree with the product.
        'FRIDGE-ARTEL-HD-430-RWENE' => ['uz' => '322 L, zanglamas po\'lat', 'ru' => '322 л, нержавеющая сталь', 'en' => '322 L, stainless steel'],
        'SAMSUNG-FRIDGE-322L' => ['uz' => '322 L, zanglamas po\'lat', 'ru' => '322 л, нержавеющая сталь', 'en' => '322 L, stainless steel'],
        'BOSCH-FRIDGE-574L-SS' => ['uz' => '505 L, zanglamas po\'lat', 'ru' => '505 л, нержавеющая сталь', 'en' => '505 L, stainless steel'],
        'LG-TV-NANO96-65-8K-BLK' => ['uz' => '65 dyuym, qora', 'ru' => '65 дюймов, чёрный', 'en' => '65 inch, black'],
        'ART-UA43H3502' => ['uz' => '32 dyuym, qora', 'ru' => '32 дюйма, чёрный', 'en' => '32 inch, black'],
        'SAM-TV-S95H-4K-55-BLK' => ['uz' => '55 dyuym, qora', 'ru' => '55 дюймов, чёрный', 'en' => '55 inch, black'],
        'APL-MBP14-M5-24-1024-BLK' => ['uz' => '24/1024, qora', 'ru' => '24/1024, чёрный', 'en' => '24/1024, black'],
        'APL-MBP14-M4-16-512-BLK' => ['uz' => '16/512, qora', 'ru' => '16/512, чёрный', 'en' => '16/512, black'],
        'HP-PAV15-16-512-SLV' => ['uz' => '16/512, kumushrang', 'ru' => '16/512, серебристый', 'en' => '16/512, silver'],
        'ASUS-VB15-16-512-SLV' => ['uz' => '16/512, kumushrang', 'ru' => '16/512, серебристый', 'en' => '16/512, silver'],
        'APL-IP18-12-512-BLK' => ['uz' => '12/512, qora', 'ru' => '12/512, чёрный', 'en' => '12/512, black'],
        'APL-IP18-12-256-BLK' => ['uz' => '12/256, qora', 'ru' => '12/256, чёрный', 'en' => '12/256, black'],
        'APL-IP16-8-128-WHT' => ['uz' => '8/128, oq', 'ru' => '8/128, белый', 'en' => '8/128, white'],
        'APL-IP16-8-256-BLK' => ['uz' => '8/256, qora', 'ru' => '8/256, чёрный', 'en' => '8/256, black'],
        'SAM-A56-8-256-BLK' => ['uz' => '8/256, qora', 'ru' => '8/256, чёрный', 'en' => '8/256, black'],
        'SAM-A56-8-256-BLU' => ['uz' => '8/256, ko\'k', 'ru' => '8/256, синий', 'en' => '8/256, blue'],
        // RDM15C-8-256-BLK "8/256 Midnight Black" and APL-IP17-12-256-DBL "12/256 Deep Blue" keep their names.
    ],
];

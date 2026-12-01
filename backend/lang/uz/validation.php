<?php

// Only the rules the API actually uses. Anything missing falls back to
// Laravel's built-in English text.
return [
    'array' => ':attribute ro\'yxat bo\'lishi kerak.',
    'confirmed' => ':attribute tasdig\'i mos kelmadi.',
    'distinct' => ':attribute takrorlanuvchi qiymatga ega.',
    'exists' => 'Tanlangan :attribute topilmadi.',
    'integer' => ':attribute butun son bo\'lishi kerak.',
    'max' => [
        'array' => ':attribute :max tadan ko\'p bo\'lmasligi kerak.',
        'numeric' => ':attribute :max dan katta bo\'lmasligi kerak.',
        'string' => ':attribute :max ta belgidan oshmasligi kerak.',
    ],
    'min' => [
        'array' => ':attribute kamida :min ta bo\'lishi kerak.',
        'numeric' => ':attribute kamida :min bo\'lishi kerak.',
        'string' => ':attribute kamida :min ta belgidan iborat bo\'lishi kerak.',
    ],
    'present' => ':attribute maydoni bo\'lishi kerak.',
    'required' => ':attribute kiritilishi shart.',
    'string' => ':attribute matn bo\'lishi kerak.',
    'unique' => 'Bu :attribute allaqachon ro\'yxatdan o\'tgan.',

    'attributes' => [
        'name' => 'Ism',
        'phone' => 'Telefon raqami',
        'password' => 'Parol',
        'shipping_address' => 'Yetkazib berish manzili',
        'quantity' => 'Miqdor',
    ],
];

<?php

// Only the rules the API actually uses. Anything missing falls back to
// Laravel's built-in English text.
return [
    'array' => 'Поле :attribute должно быть списком.',
    'confirmed' => 'Поле :attribute не совпадает с подтверждением.',
    'distinct' => 'Поле :attribute содержит повторяющееся значение.',
    'exists' => 'Выбранное значение поля :attribute не найдено.',
    'integer' => 'Поле :attribute должно быть целым числом.',
    'max' => [
        'array' => 'Поле :attribute должно содержать не более :max элементов.',
        'numeric' => 'Поле :attribute должно быть не больше :max.',
        'string' => 'Поле :attribute должно содержать не более :max символов.',
    ],
    'min' => [
        'array' => 'Поле :attribute должно содержать не менее :min элементов.',
        'numeric' => 'Поле :attribute должно быть не меньше :min.',
        'string' => 'Поле :attribute должно содержать не менее :min символов.',
    ],
    'present' => 'Поле :attribute должно присутствовать.',
    'required' => 'Поле :attribute обязательно для заполнения.',
    'string' => 'Поле :attribute должно быть строкой.',
    'unique' => 'Такое значение поля :attribute уже занято.',

    'attributes' => [
        'name' => 'имя',
        'phone' => 'телефон',
        'password' => 'пароль',
        'shipping_address' => 'адрес доставки',
        'quantity' => 'количество',
    ],
];

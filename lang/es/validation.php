<?php

// Only the rules this app uses; everything else falls back to English.
return [
    'required' => 'El campo :attribute es obligatorio.',
    'string' => 'El campo :attribute debe ser un texto.',
    'email' => 'El campo :attribute debe ser un correo válido.',
    'uuid' => 'El campo :attribute debe ser un UUID válido.',
    'in' => 'El valor de :attribute no es válido.',
    'date' => 'El campo :attribute debe ser una fecha válida.',
    'prohibited' => 'El campo :attribute no está permitido.',
    'max' => [
        'string' => 'El campo :attribute no puede tener más de :max caracteres.',
    ],
    'attributes' => [
        'email' => 'correo electrónico',
        'name' => 'nombre',
        'family_name' => 'nombre de la familia',
        'role' => 'rol',
        'since' => 'desde',
    ],
];

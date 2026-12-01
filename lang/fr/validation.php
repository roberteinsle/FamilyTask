<?php

// Only the rules this app uses; everything else falls back to English.
return [
    'required' => 'Le champ :attribute est obligatoire.',
    'string' => 'Le champ :attribute doit être un texte.',
    'email' => 'Le champ :attribute doit être une adresse e-mail valide.',
    'uuid' => 'Le champ :attribute doit être un UUID valide.',
    'in' => 'La valeur de :attribute est invalide.',
    'date' => 'Le champ :attribute doit être une date valide.',
    'prohibited' => 'Le champ :attribute n’est pas autorisé.',
    'max' => [
        'string' => 'Le champ :attribute ne doit pas dépasser :max caractères.',
    ],
    'attributes' => [
        'email' => 'e-mail',
        'name' => 'nom',
        'family_name' => 'nom de la famille',
        'role' => 'rôle',
        'since' => 'depuis',
    ],
];

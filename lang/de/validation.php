<?php

// Only the rules this app uses; everything else falls back to English.
return [
    'required' => 'Das Feld :attribute ist erforderlich.',
    'string' => ':attribute muss ein Text sein.',
    'email' => ':attribute muss eine gültige E-Mail-Adresse sein.',
    'uuid' => ':attribute muss eine gültige UUID sein.',
    'in' => 'Der gewählte Wert für :attribute ist ungültig.',
    'date' => ':attribute muss ein gültiges Datum sein.',
    'prohibited' => ':attribute ist nicht erlaubt.',
    'max' => [
        'string' => ':attribute darf höchstens :max Zeichen haben.',
    ],
    'attributes' => [
        'email' => 'E-Mail',
        'name' => 'Name',
        'family_name' => 'Familienname',
        'role' => 'Rolle',
        'since' => 'Seit',
    ],
];

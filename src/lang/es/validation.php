<?php

return [

    'required' => 'El campo :attribute es obligatorio.',

    'string' => 'El campo :attribute debe ser una cadena de texto.',

    'numeric' => 'El campo :attribute debe ser un número.',

    'integer' => 'El campo :attribute debe ser un número entero.',

    'min' => [
        'numeric' => 'El campo :attribute debe ser como mínimo :min.',
        'string' => 'El campo :attribute debe contener al menos :min caracteres.',
    ],

    'max' => [
        'numeric' => 'El campo :attribute no puede ser mayor que :max.',
        'string' => 'El campo :attribute no puede tener más de :max caracteres.',
    ],

    'attributes' => [
        'name' => 'nombre',
        'description' => 'descripción',
        'price' => 'precio',
        'stock' => 'stock',
    ],

];

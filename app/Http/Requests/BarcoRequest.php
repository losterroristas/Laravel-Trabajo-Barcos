<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BarcoRequest extends FormRequest
{
    public function authorize()
    {
        // Solo usuarios autenticados pueden crear/editar barcos
        return auth()->check();
    }

public function rules()
{
    return [
        'nombre' => [
            'required',
            'string',
            'max:50',
            'regex:/^[\p{L}\s\.\-]+$/u'
        ],

        'capacidad' => 'required|integer|min:1',

        'capitan' => [
            'required',
            'string',
            'max:50',
            'regex:/^[\p{L}\s\.\-]+$/u'
        ],

        'categoria' => [
            'required',
            'string',
            'max:50',
            'regex:/^[\p{L}\s\.\-]+$/u'
        ],
    ];
}

public function messages()
{
    return [
        'nombre.max' => 'El nombre no puede superar los 50 caracteres.',
        'nombre.regex' => 'El nombre solo permite letras y espacios.',
        
        'capitan.max' => 'El nombre del capitán no puede superar los 50 caracteres.',
        'capitan.regex' => 'El capitán solo permite letras y espacios.',

        'categoria.max' => 'La categoría no puede superar los 50 caracteres.',
        'categoria.regex' => 'La categoría solo permite letras y espacios.',
    ];
}


}

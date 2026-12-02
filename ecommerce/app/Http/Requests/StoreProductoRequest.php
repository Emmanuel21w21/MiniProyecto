<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => [
                'required',
                'string',
                'min:2',
                'max:255',
            ],

            'descripcion' => [
                'required',
                'string',
                'max:5000',
            ],

            'precio' => [
                'required',
                'numeric',
                'min:0.01',
                'max:99999999.99',
            ],

            'existencia' => [
                'required',
                'integer',
                'min:0',
                'max:1000000',
            ],

            // Imagen principal
            'imagen' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
                'dimensions:min_width=300,min_height=300',
            ],

            // Varias imágenes adicionales
            'imagenes' => [
                'nullable',
                'array',
                'max:10',
            ],

            'imagenes.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
                'dimensions:min_width=300,min_height=300',
            ],

            'categorias' => [
                'nullable',
                'array',
            ],

            'categorias.*' => [
                'integer',
                Rule::exists('categorias', 'id'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre del producto es obligatorio.',
            'nombre.string' => 'El nombre del producto debe ser texto.',
            'nombre.min' => 'El nombre debe tener al menos 2 caracteres.',
            'nombre.max' => 'El nombre no debe superar 255 caracteres.',
            'descripcion.required' => 'La descripción es obligatoria.',
            'descripcion.string' => 'La descripción debe ser texto.',
            'descripcion.max' => 'La descripción no debe superar 5000 caracteres.',
            'precio.required' => 'El precio es obligatorio.',
            'precio.numeric' => 'El precio debe ser un número.',
            'precio.min' => 'El precio debe ser mayor que cero.',
            'precio.max' => 'El precio excede el máximo permitido.',
            'existencia.required' => 'La existencia es obligatoria.',
            'existencia.integer' => 'La existencia debe ser un número entero.',
            'existencia.min' => 'La existencia no puede ser negativa.',
            'existencia.max' => 'La existencia excede el máximo permitido.',

            'imagen.image' => 'La imagen principal debe ser un archivo de imagen.',
            'imagen.mimes' => 'La imagen principal debe ser JPG, JPEG, PNG o WEBP.',
            'imagen.max' => 'La imagen principal no debe superar los 5 MB.',
            'imagen.dimensions' => 'La imagen principal debe medir al menos 300 x 300 píxeles.',

            'imagenes.array' => 'Las imágenes adicionales deben enviarse correctamente.',
            'imagenes.max' => 'Puedes subir como máximo 10 imágenes adicionales.',
            'imagenes.*.image' => 'Cada archivo adicional debe ser una imagen.',
            'imagenes.*.mimes' => 'Solo se permiten imágenes JPG, JPEG, PNG y WEBP.',
            'imagenes.*.max' => 'Cada imagen adicional debe pesar como máximo 5 MB.',
            'imagenes.*.dimensions' => 'Cada imagen debe medir al menos 300 x 300 píxeles.',

            'categorias.array' => 'Las categorías seleccionadas no son válidas.',
            'categorias.*.integer' => 'Cada categoría seleccionada debe ser válida.',
            'categorias.*.exists' => 'Una de las categorías seleccionadas no existe.',
        ];
    }
}


<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVentaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'producto_id' => [
                'required',
                'integer',
                Rule::exists('productos', 'id'),
            ],

            'fecha' => [
                'required',
                'date',
            ],

            'ticket' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'producto_id.required' => 'Debes seleccionar un producto.',
            'producto_id.exists' => 'El producto seleccionado no existe.',
            'fecha.required' => 'La fecha de venta es obligatoria.',
            'ticket.file' => 'El ticket debe ser un archivo válido.',
            'ticket.mimes' => 'El ticket debe ser PDF, JPG o PNG.',
            'ticket.max' => 'El ticket no puede superar los 5 MB.',
        ];
    }
}

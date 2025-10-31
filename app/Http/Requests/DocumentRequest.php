<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DocumentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'type_document_id' => 'required|int',
            'local' => 'required|max:100',
            'estado' => 'boolean',
            'numero' => 'required|max:30|alpha_num',
            'descricao' => 'max:100',
            'imagem' => 'required|image|mimes:jpeg,png,jpg',
        ];
    }
}

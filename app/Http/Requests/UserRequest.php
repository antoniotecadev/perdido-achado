<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
            'nome' => 'required|max:50|min:10', 
            'telefone' => ['required', 'min:9', 'regex:/(9)[0-9]{8}/', 'max:9'],
            'email' => 'required|email|unique:usuario,email', 
            'password' => 'required|min:8', 
            'password_confirmation' => 'required|same:password',
            'tipo' => 'required|boolean', 
        ];
    }
}

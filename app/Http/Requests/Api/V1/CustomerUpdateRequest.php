<?php
namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class CustomerUpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'user_id' => ['sometimes','required','exists:users,id'],
            'document_type' => ['sometimes','required','in:DNI,CE,PASSPORT'],
            'document_number' => ['sometimes','required','string','max:100'],
            'first_name' => ['sometimes','required','string','max:191'],
            'last_name' => ['sometimes','required','string','max:191'],
            'birthdate' => ['nullable','date'],
            'gender' => ['nullable','in:M,F,O'],
            'phone' => ['nullable','string','max:50'],
            'email' => ['nullable','email','max:191'],
            'address' => ['nullable','string'],
            'district_id' => ['sometimes','required','exists:districts,id'],
            'status' => ['sometimes','boolean'],
        ];
    }
}

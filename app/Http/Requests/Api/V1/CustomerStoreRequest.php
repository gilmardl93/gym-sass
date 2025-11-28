<?php
namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class CustomerStoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'user_id' => ['required','exists:users,id'],
            'document_type' => ['required','in:DNI,CE,PASSPORT'],
            'document_number' => ['required','string','max:100'],
            'first_name' => ['required','string','max:191'],
            'last_name' => ['required','string','max:191'],
            'birthdate' => ['nullable','date'],
            'gender' => ['nullable','in:M,F,O'],
            'phone' => ['nullable','string','max:50'],
            'email' => ['nullable','email','max:191'],
            'address' => ['nullable','string'],
            'district_id' => ['required','exists:districts,id'],
            'status' => ['sometimes','boolean'],
        ];
    }
}

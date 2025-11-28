<?php
namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class ClassStoreRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'class_type_id' => ['required','exists:class_types,id'],
            'instructor_id' => ['required','exists:users,id'],
            'name' => ['required','string','max:191'],
            'description' => ['nullable','string'],
            'capacity' => ['required','integer','min:0'],
            'status' => ['sometimes','boolean'],
        ];
    }
}

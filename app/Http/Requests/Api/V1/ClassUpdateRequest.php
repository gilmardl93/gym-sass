<?php
namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class ClassUpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'class_type_id' => ['sometimes','required','exists:class_types,id'],
            'instructor_id' => ['sometimes','required','exists:users,id'],
            'name' => ['sometimes','required','string','max:191'],
            'description' => ['nullable','string'],
            'capacity' => ['sometimes','required','integer','min:0'],
            'status' => ['sometimes','boolean'],
        ];
    }
}

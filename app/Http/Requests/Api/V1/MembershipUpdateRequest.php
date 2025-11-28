<?php
namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class MembershipUpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => ['sometimes','required','string','max:191'],
            'description' => ['nullable','string'],
            'duration_days' => ['sometimes','required','integer','min:1'],
            'price' => ['sometimes','required','numeric','min:0'],
            'allow_classes' => ['sometimes','boolean'],
            'allow_services' => ['sometimes','boolean'],
            'status' => ['sometimes','boolean'],
        ];
    }
}

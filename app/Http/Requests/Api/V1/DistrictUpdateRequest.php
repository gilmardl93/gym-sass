<?php
namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class DistrictUpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'province_id' => ['sometimes','required','exists:provinces,id'],
            'name' => ['sometimes','required','string','max:191'],
        ];
    }
}

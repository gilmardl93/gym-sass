<?php
namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StateUpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'country_id' => ['sometimes','required', 'exists:countries,id'],
            'name' => ['sometimes','required', 'string', 'max:191'],
        ];
    }
}

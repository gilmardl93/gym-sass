<?php
namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class ProvinceUpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'state_id' => ['sometimes','required','exists:states,id'],
            'name' => ['sometimes','required','string','max:191'],
        ];
    }
}

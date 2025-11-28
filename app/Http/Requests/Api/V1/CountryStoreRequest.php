<?php
namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class CountryStoreRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Policy will handle authorization in controller
    }

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:191'],
            'iso_code' => ['nullable', 'string', 'max:10'],
        ];
    }
}

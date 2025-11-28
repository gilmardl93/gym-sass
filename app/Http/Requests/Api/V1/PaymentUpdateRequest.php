<?php
namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class PaymentUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sale_id' => 'sometimes|exists:sales,id',
            'amount' => 'sometimes|numeric|min:0.01',
            'method' => 'sometimes|in:cash,card,transfer,yape,plin',
            'reference' => 'nullable|string|max:255',
        ];
    }
}

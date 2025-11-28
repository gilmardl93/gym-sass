<?php
namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UserUpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $userId = $this->route('user');

        return [
            'name' => ['sometimes','required','string','max:191'],
            'email' => ['sometimes','required','email','max:191','unique:users,email,'.($userId ?? 'NULL')],
            'password' => ['sometimes','nullable','string','min:8'],
            'role' => ['sometimes','required','in:admin,instructor,cashier,manager'],
            'phone' => ['nullable','string','max:32'],
            'status' => ['sometimes','boolean'],
        ];
    }
}

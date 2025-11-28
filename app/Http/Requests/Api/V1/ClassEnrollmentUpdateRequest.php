<?php
namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class ClassEnrollmentUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => 'sometimes|exists:customers,id',
            'class_schedule_id' => 'sometimes|exists:class_schedules,id',
            'enrollment_date' => 'sometimes|date',
        ];
    }
}

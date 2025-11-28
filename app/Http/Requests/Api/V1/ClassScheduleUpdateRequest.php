<?php
namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class ClassScheduleUpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'class_id' => ['sometimes','required','exists:classes,id'],
            'day_of_week' => ['sometimes','required','in:mon,tue,wed,thu,fri,sat,sun'],
            'start_time' => ['sometimes','required','date_format:H:i:s'],
            'end_time' => ['sometimes','required','date_format:H:i:s','after:start_time'],
        ];
    }
}

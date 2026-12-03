<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePollApplicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $textOnly = $this->boolean('text_only');
        $rating = [Rule::requiredIf(!$textOnly), Rule::prohibitedIf($textOnly), 'string', 'in:خوب,متوسط,ضعیف'];

        return [
            'text_only' => ['sometimes', 'boolean'],
            'app_rate' => $rating,
            'tech_rate' => $rating,
            'support_rate' => $rating,
            'description' => [Rule::requiredIf($textOnly), 'nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom validation messages.
     */
    public function messages(): array
    {
        return [
            'app_rate.required' => 'امتیاز اپلیکیشن الزامی است.',
            'app_rate.in' => 'امتیاز اپلیکیشن باید یکی از مقادیر خوب، متوسط یا ضعیف باشد.',
            'tech_rate.required' => 'امتیاز تکنسین الزامی است.',
            'tech_rate.in' => 'امتیاز تکنسین باید یکی از مقادیر خوب، متوسط یا ضعیف باشد.',
            'support_rate.required' => 'امتیاز پشتیبانی الزامی است.',
            'support_rate.in' => 'امتیاز پشتیبانی باید یکی از مقادیر خوب، متوسط یا ضعیف باشد.',
            'description.max' => 'توضیحات نباید بیشتر از 1000 کاراکتر باشد.',
        ];
    }
}

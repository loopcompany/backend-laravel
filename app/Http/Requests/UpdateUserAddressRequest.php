<?php

namespace App\Http\Requests;

use App\Helpers\Helper;
use Illuminate\Foundation\Http\FormRequest;

class UpdateUserAddressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $converted = [];
        foreach (['region', 'unit', 'number', 'floor', 'mobile', 'telephone'] as $field) {
            if ($this->has($field) && $this->input($field) !== null) {
                $converted[$field] = Helper::convert((string) $this->input($field));
            }
        }
        if ($converted !== []) {
            $this->merge($converted);
        }
    }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|required|string|max:255',
            'fname' => 'sometimes|required|string|max:255',
            'lname' => 'sometimes|required|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'mobile' => 'sometimes|required|string|max:20',
            'city' => 'sometimes|required|string|max:255',
            'region' => 'sometimes|required|string|max:50',
            'region_id' => 'nullable|integer|exists:regions,id',
            'unit' => 'sometimes|required|numeric',
            'number' => 'sometimes|required|numeric',
            'floor' => 'sometimes|required|numeric',
            'room' => 'nullable|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'address' => 'sometimes|required|string|min:30|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'عنوان آدرس الزامی است.',
            'title.max' => 'عنوان آدرس نباید بیش از 255 کاراکتر باشد.',
            'fname.required' => 'نام الزامی است.',
            'fname.max' => 'نام نباید بیش از 255 کاراکتر باشد.',
            'lname.required' => 'نام خانوادگی الزامی است.',
            'lname.max' => 'نام خانوادگی نباید بیش از 255 کاراکتر باشد.',
            'telephone.max' => 'تلفن ثابت نباید بیش از 20 کاراکتر باشد.',
            'mobile.required' => 'شماره موبایل الزامی است.',
            'mobile.max' => 'شماره موبایل نباید بیش از 20 کاراکتر باشد.',
            'city.required' => 'شهر الزامی است.',
            'city.max' => 'شهر نباید بیش از 255 کاراکتر باشد.',
            'region.required' => 'منطقه الزامی است.',
            'region.max' => 'منطقه نباید بیش از 255 کاراکتر باشد.',
            'latitude.numeric' => 'عرض جغرافیایی باید عدد باشد.',
            'latitude.between' => 'عرض جغرافیایی باید بین -90 تا 90 باشد.',
            'longitude.numeric' => 'طول جغرافیایی باید عدد باشد.',
            'longitude.between' => 'طول جغرافیایی باید بین -180 تا 180 باشد.',
            'address.min' => 'آدرس باید حداقل ۳۰ حرف داشته باشد.',
            'address.required' => 'آدرس الزامی است.',
            'address.max' => 'آدرس نباید بیش از 1000 کاراکتر باشد.',
        ];
    }
}

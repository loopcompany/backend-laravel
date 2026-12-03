<?php

namespace App\Http\Requests;

use App\Helpers\Helper;
use Illuminate\Foundation\Http\FormRequest;

class CreateUserAddressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(self::normalizeAddress($this->only(['region', 'unit', 'number', 'floor', 'mobile', 'telephone'])));
    }

    public static function normalizeAddress(array $data): array
    {
        foreach (['region', 'unit', 'number', 'floor', 'mobile', 'telephone'] as $field) {
            if (isset($data[$field]) && is_scalar($data[$field])) {
                $data[$field] = Helper::convert((string) $data[$field]);
            }
        }

        return $data;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'fname' => 'required|string|max:255',
            'lname' => 'required|string|max:255',
            'telephone' => 'nullable|string|max:20',
            'mobile' => 'required|string|max:20',
            'city' => 'required|string|max:255',
            'region' => 'required|string|max:50',
            'unit' => 'required|numeric',
            'number' => 'required|numeric',
            'floor' => 'required|numeric',
            'room' => 'nullable|string|max:100',
            'region_id' => 'nullable|integer|exists:regions,id',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'address' => 'required|string|min:30|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'address.min' => 'آدرس باید حداقل ۳۰ حرف داشته باشد.',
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
            'region.numeric' => 'منطقه باید به عدد انگلیسی وارد شود',
            'region.between' => 'منطقه باید بین ۱ تا ۲۲ باشد.',
            'unit.required' => 'شماره واحد الزامی است.',
            'unit.numeric' => 'شماره واحد باید عدد باشد.',
            'number.required' => 'پلاک الزامی است.',
            'number.numeric' => 'پلاک باید عدد باشد.',
            'floor.required' => 'طبقه الزامی است.',
            'floor.numeric' => 'طبقه باید عدد باشد.',
            'latitude.numeric' => 'عرض جغرافیایی باید عدد باشد.',
            'latitude.between' => 'عرض جغرافیایی باید بین -90 تا 90 باشد.',
            'longitude.numeric' => 'طول جغرافیایی باید عدد باشد.',
            'longitude.between' => 'طول جغرافیایی باید بین -180 تا 180 باشد.',
            'address.required' => 'آدرس الزامی است.',
            'address.max' => 'آدرس نباید بیش از 1000 کاراکتر باشد.',
        ];
    }
}

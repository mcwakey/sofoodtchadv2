<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Crypt;

class DistributorRequestForm extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:190'],
            'contact_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['required', 'string', 'max:40'],
            'city' => ['required', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'website' => ['nullable', 'size:0'],
            'form_started_at' => ['required', function (string $attribute, mixed $value, \Closure $fail) {
                try {
                    $age = now()->timestamp - (int) Crypt::decryptString((string) $value);
                    if ($age < 2 || $age > 7200) {
                        $fail(__('validation.invalid', ['attribute' => $attribute]));
                    }
                } catch (\Throwable) {
                    $fail(__('validation.invalid', ['attribute' => $attribute]));
                }
            }],
        ];
    }
}

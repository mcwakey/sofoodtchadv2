<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Crypt;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40'],
            'company_name' => ['nullable', 'string', 'max:190'],
            'subject' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'privacy_consent' => ['accepted'],
            'website' => ['nullable', 'size:0'],
            'form_started_at' => ['required', function (string $attribute, mixed $value, \Closure $fail) {
                try {
                    $started = (int) Crypt::decryptString((string) $value);
                    $age = now()->timestamp - $started;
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

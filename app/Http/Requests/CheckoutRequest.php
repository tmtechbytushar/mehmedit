<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'contact_phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9০-৯][0-9০-৯\s-]{7,20}$/u'],
            'note' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return ['contact_phone' => __('site.checkout.phone'), 'note' => __('site.checkout.note')];
    }
}

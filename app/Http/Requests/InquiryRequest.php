<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Validation\Rule;

class InquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'contact' => ['required', 'string', 'max:190', 'regex:/^(?:[^@\s]+@[^@\s]+\.[^@\s]+|\+?[0-9০-৯][0-9০-৯\s-]{7,20})$/u'],
            'service_id' => ['nullable', 'integer', Rule::exists('services', 'id')->where('is_active', true)],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return ['contact.regex' => __('site.contact.contact_invalid')];
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'name' => __('site.contact.name'),
            'contact' => __('site.contact.contact'),
            'service_id' => __('site.contact.service'),
            'message' => __('site.contact.message'),
        ];
    }

    /** Hidden field filled in, or the form sent faster than a person can type. */
    public function looksAutomated(): bool
    {
        if (filled($this->input('website'))) {
            return true;
        }

        try {
            $openedAt = (int) Crypt::decryptString((string) $this->input('opened_at'));
        } catch (DecryptException) {
            return true;
        }

        return now()->timestamp - $openedAt < 3;
    }
}

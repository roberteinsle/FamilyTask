<?php

namespace App\Http\Requests;

use App\Support\Email;
use Illuminate\Foundation\Http\FormRequest;

/** Email field for sign-in, invitation and waitlist: trimmed, lowercased, validated server-side. */
class EmailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['email' => Email::normalize($this->input('email'))]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'max:255'],
        ];
    }

    public function email(): string
    {
        return (string) $this->validated('email');
    }
}

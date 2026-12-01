<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Creating (title required) or updating (only the fields sent) a task. */
class TaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('title'))) {
            $this->merge(['title' => trim($this->input('title'))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $creating = $this->isMethod('post');

        return [
            'id' => $creating ? ['sometimes', 'nullable', 'uuid'] : ['prohibited'],
            'title' => [$creating ? 'required' : 'sometimes', 'string', 'max:200'],
            'notes' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'due_on' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
            'assignee_id' => ['sometimes', 'nullable', 'uuid'],
        ];
    }
}

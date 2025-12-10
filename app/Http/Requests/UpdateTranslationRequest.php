<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTranslationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $namespace = $this->input('namespace');
        $group = $this->input('group');
        $id = $this->route('id');

        return [
            'namespace' => ['nullable', 'string', 'max:100'],
            'group' => ['nullable', 'string', 'max:100'],
            'key' => [
                'required',
                'string',
                'max:150',
                Rule::unique('translation_keys')->ignore($id)->where(function ($query) use ($namespace, $group) {
                    if ($namespace !== null) {
                        $query->where('namespace', $namespace);
                    } else {
                        $query->whereNull('namespace');
                    }

                    if ($group !== null) {
                        $query->where('group', $group);
                    } else {
                        $query->whereNull('group');
                    }
                }),
            ],
            'description' => ['nullable', 'string'],
            'values' => ['required', 'array', 'min:1'],
            'values.*' => ['required', 'string'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string', 'max:50', 'exists:tags,slug'],
        ];
    }
}

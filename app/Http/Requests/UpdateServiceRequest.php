<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateServiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'service_items' => 'sometimes|array|min:1',
            'service_items.*.id' => 'sometimes|exists:service_items,id',
            'service_items.*.title' => 'sometimes|required|string|max:255',
            'service_items.*._delete' => 'sometimes|boolean'
        ];
    }
}

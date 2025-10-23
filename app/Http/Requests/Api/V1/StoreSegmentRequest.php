<?php
namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreSegmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('filter_json'))) {
            $decoded = json_decode($this->input('filter_json'), true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $this->merge(['filter_json' => $decoded]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:120'],

            // Kök obyekt
            'filter_json' => ['required', 'array', 'min:1'],

            // ---- USER filtirləri
            'filter_json.user' => ['sometimes', 'array'],
            'filter_json.user.email_verified' => ['sometimes', 'boolean'],
            'filter_json.user.marketing_opt_in' => ['sometimes', 'boolean'],

            'filter_json.user.last_active_between' => ['sometimes', 'array'],
            'filter_json.user.last_active_between.from' => ['required_with:filter_json.user.last_active_between', 'date'],
            'filter_json.user.last_active_between.to' => ['required_with:filter_json.user.last_active_between', 'date', 'after_or_equal:filter_json.user.last_active_between.from'],

            'filter_json.user.registered_between' => ['sometimes', 'array'],
            'filter_json.user.registered_between.from' => ['required_with:filter_json.user.registered_between', 'date'],
            'filter_json.user.registered_between.to' => ['required_with:filter_json.user.registered_between', 'date', 'after_or_equal:filter_json.user.registered_between.from'],

            // ---- PRODUCT/KATEQORIYA filtirləri
            'filter_json.product' => ['sometimes', 'array'],
            'filter_json.product.category_ids' => ['sometimes', 'array'],
            'filter_json.product.category_ids.*' => ['integer', 'min:1'],

            'filter_json.product.status' => ['sometimes', 'array'],
            'filter_json.product.status.*' => ['in:active,stopped'],

            'filter_json.product.price_between' => ['sometimes', 'array'],
            'filter_json.product.price_between.min' => ['required_with:filter_json.product.price_between', 'numeric', 'min:0'],
            'filter_json.product.price_between.max' => ['required_with:filter_json.product.price_between', 'numeric', 'gte:filter_json.product.price_between.min'],

            'filter_json.product.stock' => ['sometimes', 'array'],
            'filter_json.product.stock.out' => ['sometimes', 'boolean'],
            'filter_json.product.stock.low' => ['sometimes', 'boolean'],

            // ---- İSTİFADƏÇİ–MƏHSUL münasibəti
            'filter_json.relation' => ['sometimes', 'array'],
            'filter_json.relation.type' => ['sometimes', 'array', 'min:1'],
            'filter_json.relation.type.*' => ['in:purchased,wishlisted,subscribed'],
        ];
    }

    public function attributes(): array
    {
        return [
            'filter_json' => 'filter_json (seqment filtri)',
            'filter_json.user.last_active_between.from' => 'son aktivlik (başlanğıc)',
            'filter_json.user.last_active_between.to' => 'son aktivlik (son)',
            'filter_json.user.registered_between.from' => 'qeydiyyat tarixi (başlanğıc)',
            'filter_json.user.registered_between.to' => 'qeydiyyat tarixi (son)',
            'filter_json.product.category_ids' => 'məhsul kateqoriyaları',
        ];
    }

    public function messages(): array
    {
        return [
            'filter_json.required' => 'Segment üçün filter_json mütləqdir.',
            'filter_json.array' => 'filter_json obyekt formatında olmalıdır.',
            'filter_json.product.status.*.in' => 'Məhsul statusu yalnız active və ya stopped ola bilər.',
            'filter_json.relation.type.*.in' => 'Münasibət yalnız purchased, wishlisted və ya subscribed ola bilər.',
        ];
    }
}

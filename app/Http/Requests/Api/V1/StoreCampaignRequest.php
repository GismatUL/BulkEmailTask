<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreCampaignRequest extends FormRequest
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
            'name'         => ['required','string','max:160'],
            'segment_ref'  => ['required','string','in:segment'],
            'segment_id'   => ['required','integer','exists:segments,id'],
            'subject'      => ['required','string','max:180'],
            'template_key' => ['required','string','max:100'],
            'from_email'   => ['required','email','max:190'],
            'status'       => ['sometimes','string','in:draft,queued,sending,done,failed'],
            'total_recipients' => ['prohibited'],
            'sent_count'       => ['prohibited'],
            'error_count'      => ['prohibited'],
        ];
    }
}

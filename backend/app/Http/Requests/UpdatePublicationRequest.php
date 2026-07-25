<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePublicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $publication = $this->route('publication');

        return $publication && $publication->user_id == $this->user()->id;
    }


    public function rules(): array
    {
        return [
            'title' => 'sometimes|required|string|max:255',
            'content' => 'nullable|string',
            'social_network' => 'sometimes|required|string|in:instagram,facebook,linkedin,tiktok,other',
            'status' => 'nullable|string|in:draft,scheduled,published,canceled',
            'scheduled_at' => 'required_if:status,scheduled|nullable|date|after:now',
            'published_at' => 'required_if:status,published|nullable|date',
        ];
    }
}

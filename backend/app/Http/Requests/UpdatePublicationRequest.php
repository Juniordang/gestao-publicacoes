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

    public function messages(): array
    {
        return [
            'title.required' => 'O campo título é obrigatório.',
            'title.string' => 'O título deve ser um texto válido.',

            'content.required' => 'O campo conteúdo é obrigatório.',

            'status.required' => 'O campo status é obrigatório.',
            'status.in' => 'O status selecionado é inválido.',

            'social_network.required' => 'O campo rede social é obrigatório.',
            'social_network.in' => 'A rede social selecionada é inválida.',

            'scheduled_at.required_if' => 'A data e hora são obrigatórias quando o status é "Agendado".',
            'scheduled_at.date' => 'A data informada não é válida.',
            'scheduled_at.after' => 'A data de agendamento deve ser uma data futura.',
        ];
    }
}

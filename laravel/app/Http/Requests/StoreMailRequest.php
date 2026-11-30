<?php

namespace App\Http\Requests;

use Arr;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMailRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'subject' => 'required|string|max:200',
            'body' => 'nullable|string|max:15000',
            'receiver' => ['required', 'string', 'max:30', Rule::notIn([auth()->user()->email])],
        ];
    }

    public function messages(): array {
        return [
            'subject.required' => 'Subjek wajib diisi',
            'subject.max' => 'Subjek maximal 200 karakter',
            'body.max' => 'Maksimal panjang surat 15000 karakter',
            'receiver.required' => 'Kirim surat ke mana?',
            'receiver.not_in' => 'Bukan tempat self-love apalagi self-hate, mas',
        ];
    }
    
}

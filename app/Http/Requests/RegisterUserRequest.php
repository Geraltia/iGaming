<?php

namespace App\Http\Requests;

use App\Repositories\UserRepository;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class RegisterUserRequest extends FormRequest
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
            'nickname' => [
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/^[a-zA-Z0-9_]+$/',
                function ($attribute, $value, $fail) {
                    $userRepository = app(UserRepository::class);
                    if ($userRepository->nicknameExists($value)) {
                        $fail('Этот никнейм уже занят');
                    }
                },
            ],
            'avatar' => [
                'nullable',
                'file',
                'mimes:jpeg,jpg,png,gif,webp',
                'max:2048',
            ],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nickname.required' => 'Никнейм обязателен для заполнения',
            'nickname.min' => 'Никнейм должен содержать минимум 3 символа',
            'nickname.max' => 'Никнейм не должен превышать 50 символов',
            'nickname.regex' => 'Никнейм может содержать только буквы, цифры и символ подчеркивания',
            'avatar.file' => 'Аватар должен быть файлом',
            'avatar.mimes' => 'Аватар должен быть изображением типа: jpeg, jpg, png, gif, webp',
            'avatar.max' => 'Размер аватара не должен превышать 2МБ',
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param Validator $validator
     * @return void
     *
     * @throws HttpResponseException
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Ошибка валидации',
                'errors' => $validator->errors(),
            ], 422)
        );
    }
}

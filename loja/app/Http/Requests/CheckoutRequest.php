<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'zip' => preg_replace('/\D/', '', (string) $this->zip),
            'customer_phone' => preg_replace('/\D/', '', (string) $this->customer_phone),
            'customer_document' => preg_replace('/\D/', '', (string) $this->customer_document),
        ]);
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['required', 'email', 'max:150'],
            'customer_phone' => ['required', 'digits_between:10,11'],
            'customer_document' => ['required', 'digits:11'],
            'zip' => ['required', 'digits:8'],
            'street' => ['required', 'string', 'max:150'],
            'address_number' => ['required', 'string', 'max:20'],
            'complement' => ['nullable', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'size:2'],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function attributes(): array
    {
        return [
            'customer_name' => 'nome completo',
            'customer_email' => 'e-mail',
            'customer_phone' => 'telefone',
            'customer_document' => 'CPF',
            'zip' => 'CEP',
            'street' => 'endereço',
            'address_number' => 'número',
            'complement' => 'complemento',
            'district' => 'bairro',
            'city' => 'cidade',
            'state' => 'estado',
            'payment_method' => 'forma de pagamento',
        ];
    }
}

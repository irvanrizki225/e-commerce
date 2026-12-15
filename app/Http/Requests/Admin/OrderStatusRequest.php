<?php

namespace App\Http\Requests\Admin;

use App\Http\Controllers\Admin\OrderController;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(array_keys(OrderController::STATUSES))],
        ];
    }
}

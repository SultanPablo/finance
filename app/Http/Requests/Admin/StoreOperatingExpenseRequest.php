<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreOperatingExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'period_id'    => ['required', 'exists:financial_periods,id'],
            'description'  => ['required', 'string', 'max:255'],
            'category'     => ['required', 'string', 'max:100'],
            'amount'       => ['required', 'numeric', 'min:0'],
            'expense_date' => ['required', 'date'],
        ];
    }
}

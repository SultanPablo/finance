<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreIncomeStatementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'gross_revenue'      => ['required', 'numeric'],
            'sales_discount'     => ['required', 'numeric'],
            'net_revenue'        => ['required', 'numeric'],
            'cogs'               => ['required', 'numeric'],
            'gross_profit'       => ['required', 'numeric'],
            'operating_expenses' => ['required', 'numeric'],
            'operating_profit'   => ['required', 'numeric'],
            'other_income'       => ['required', 'numeric'],
            'other_expenses'     => ['required', 'numeric'],
            'net_profit'         => ['required', 'numeric'],
        ];
    }
}

<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreBalanceSheetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cash'                => ['required', 'numeric', 'min:0'],
            'accounts_receivable' => ['nullable', 'numeric', 'min:0'],
            'inventory'           => ['nullable', 'numeric', 'min:0'],
            'fixed_assets'        => ['nullable', 'numeric', 'min:0'],
            'total_assets'        => ['required', 'numeric', 'min:0'],
            'accounts_payable'    => ['nullable', 'numeric', 'min:0'],
            'short_term_debt'     => ['nullable', 'numeric', 'min:0'],
            'long_term_debt'      => ['nullable', 'numeric', 'min:0'],
            'total_liabilities'   => ['required', 'numeric', 'min:0'],
            'owner_equity'        => ['required', 'numeric'],
            'retained_earnings'   => ['required', 'numeric'],
            'total_equity'        => ['required', 'numeric'],
        ];
    }
}

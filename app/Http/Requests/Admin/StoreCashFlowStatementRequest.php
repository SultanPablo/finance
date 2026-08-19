<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreCashFlowStatementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'operating_inflow'  => ['required', 'numeric', 'min:0'],
            'operating_outflow' => ['required', 'numeric', 'min:0'],
            'net_operating'     => ['required', 'numeric'],
            'investing_inflow'  => ['nullable', 'numeric', 'min:0'],
            'investing_outflow' => ['nullable', 'numeric', 'min:0'],
            'net_investing'     => ['required', 'numeric'],
            'financing_inflow'  => ['nullable', 'numeric', 'min:0'],
            'financing_outflow' => ['nullable', 'numeric', 'min:0'],
            'net_financing'     => ['required', 'numeric'],
            'opening_cash'      => ['required', 'numeric', 'min:0'],
            'closing_cash'      => ['required', 'numeric'],
        ];
    }
}

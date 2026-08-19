<?php

namespace App\Http\Requests\Staff;

use Illuminate\Foundation\Http\FormRequest;

class StorePosRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items'                                  => ['required', 'array', 'min:1'],
            'items.*.id'                             => ['required', 'exists:produks,id'],
            'items.*.name'                           => ['required', 'string'],
            'items.*.hpp'                            => ['required', 'numeric', 'min:0'],
            'items.*.harga_jual'                     => ['required', 'numeric', 'min:0'],
            'items.*.quantity'                       => ['required', 'integer', 'min:1'],
            'items.*.line_total_sebelum_diskon'      => ['required', 'numeric', 'min:0'],
            'items.*.line_total_setelah_diskon'     => ['required', 'numeric', 'min:0'],
            'summary'                                => ['required', 'array'],
            'summary.total_sebelum_diskon'           => ['required', 'numeric', 'min:0'],
            'summary.total_diskon_kategori'          => ['required', 'numeric', 'min:0'],
            'summary.total_diskon_item'              => ['required', 'numeric', 'min:0'],
            'summary.total_diskon'                   => ['required', 'numeric', 'min:0'],
            'summary.grand_total'                    => ['required', 'numeric', 'min:0'],
        ];
    }
}

<?php

namespace App\Http\Requests\Backend;

use Illuminate\Foundation\Http\FormRequest;

class DonorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|regex:/^[-a-z0-9]+$/|unique:donors,title' . $this->route('donor'),
            'image' => 'file|image|mimes:jpeg,jpg,png|max:2000'
        ];
    }
}

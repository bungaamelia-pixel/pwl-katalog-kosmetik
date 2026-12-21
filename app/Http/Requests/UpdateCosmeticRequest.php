<?php

namespace App\Http\Requests;

class UpdateCosmeticRequest extends StoreCosmeticRequest
{
    // PUT = semua field wajib, PATCH = cukup field yang dikirim
    public function rules(): array
    {
        $rules = parent::rules();

        if ($this->isMethod('PATCH')) {
            foreach ($rules as $field => $rule) {
                $rules[$field] = array_merge(['sometimes'], $rule);
            }
        }

        return $rules;
    }
}
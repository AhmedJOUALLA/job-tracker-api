<?php

namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;

class ApplicationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            "company" => "required|string|min:2",
            "position" => "required|string",
            "status" => "required|string|in:applied,interview,offer,rejected",
            "applied_at" => "required|date",
            "link" => "nullable|url",
            "notes" => "nullable|string",
        ];
        if ($this->isMethod("PUT") || $this->isMethod("PATCH")) {
            foreach ($rules as $field => $rule) {
                $rules[$field] = "sometimes|" . $rule;
            }
        }

        return $rules;
    }
}

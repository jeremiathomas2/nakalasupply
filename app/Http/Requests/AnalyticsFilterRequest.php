<?php

namespace App\Http\Requests;

use App\Enums\OrderStatus;
use App\Services\AnalyticsService;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AnalyticsFilterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('dashboard.view');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'range' => ['nullable', 'string', Rule::in(AnalyticsService::RANGES)],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
            'status' => ['nullable', 'string', Rule::in(array_merge(['all'], array_keys(OrderStatus::groups())))],
            'category' => ['nullable', 'string', 'max:80'],
            'granularity' => ['nullable', 'string', Rule::in(AnalyticsService::GRANULARITIES)],
            'compare' => ['nullable', 'boolean'],
        ];
    }
}

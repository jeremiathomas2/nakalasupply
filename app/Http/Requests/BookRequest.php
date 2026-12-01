<?php

namespace App\Http\Requests;

use App\Http\Controllers\Admin\CatalogueController;
use App\Models\Book;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $ability = $this->isMethod('post') ? 'catalogue.create' : 'catalogue.update';

        return (bool) $this->user()?->can($ability);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $book = $this->route('book');
        $bookId = $book instanceof Book ? $book->id : null;

        return [
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'sku' => ['required', 'string', 'max:64', Rule::unique('books', 'sku')->ignore($bookId)],
            'isbn' => ['nullable', 'string', 'max:20', Rule::unique('books', 'isbn')->ignore($bookId)],
            'author_id' => ['nullable', 'integer', 'exists:authors,id'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'publisher_id' => ['nullable', 'integer', 'exists:publishers,id'],
            'price' => ['required', 'numeric', 'min:0'],
            'sale_price' => ['nullable', 'numeric', 'min:0'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', Rule::in(CatalogueController::STATUSES)],
            'availability' => ['required', Rule::in(CatalogueController::AVAILABILITIES)],
            'language' => ['nullable', 'string', 'max:64'],
            'description' => ['nullable', 'string', 'max:5000'],
            'front_image_url' => ['nullable', 'string', 'max:2048', 'url:http,https'],
            'back_image_url' => ['nullable', 'string', 'max:2048', 'url:http,https'],
            'front_image_file' => ['nullable', 'image', 'max:5120'],
            'back_image_file' => ['nullable', 'image', 'max:5120'],
            'is_featured' => ['boolean'],
            'is_bestseller' => ['boolean'],
            'is_new_arrival' => ['boolean'],
        ];
    }
}

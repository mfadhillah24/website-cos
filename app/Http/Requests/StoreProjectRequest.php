<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Convert comma-separated string to array for stack if necessary
        if ($this->has('stack') && is_string($this->stack)) {
            $parsed = array_values(array_filter(array_map('trim', explode(',', $this->stack))));
            $this->merge(['stack' => $parsed]);
        }

        // Convert newline or array for features if submitted as string
        if ($this->has('features') && is_string($this->features)) {
            $parsed = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $this->features))));
            $this->merge(['features' => $parsed]);
        }

        // Checkbox booleans
        $this->merge([
            'is_published' => $this->boolean('is_published'),
            'is_featured'  => $this->boolean('is_featured'),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $allowedAccents = array_keys(config('project.accents', []));
        $allowedIcons   = array_keys(config('project.icons', []));
        $allowedStatuses = array_keys(config('project.statuses', ['Direncanakan' => '', 'Dikembangkan' => '', 'Selesai' => '']));

        return [
            'title'         => ['required', 'string', 'max:120'],
            'summary'       => ['required', 'string', 'max:200'],
            'description'   => ['nullable', 'string'],
            'status'        => ['required', 'string', Rule::in($allowedStatuses)],
            'stack'         => ['nullable', 'array', 'max:8'],
            'stack.*'       => ['string', 'max:30'],
            'features'      => ['required', 'array', 'min:1', 'max:6'],
            'features.*'    => ['string', 'max:80'],
            'icon'          => ['required', 'string', Rule::in($allowedIcons)],
            'accent'        => ['required', 'string', Rule::in($allowedAccents)],
            'cover_image'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20480', 'dimensions:min_width=600,min_height=300'],
            'gallery'       => ['nullable', 'array', 'max:25'],
            'gallery.*'     => ['image', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'gallery_captions' => ['nullable', 'array'],
            'gallery_captions.*' => ['nullable', 'string', 'max:120'],
            'repo_url'      => ['nullable', 'url', 'max:255'],
            'demo_url'      => ['nullable', 'url', 'max:255'],
            'sort_order'    => ['nullable', 'integer', 'min:0'],
            'is_published'  => ['boolean'],
            'is_featured'   => ['boolean'],
        ];
    }

    /**
     * Indonesian validation messages.
     */
    public function messages(): array
    {
        return [
            'title.required'          => 'Judul proyek wajib diisi.',
            'title.max'               => 'Judul proyek maksimal 120 karakter.',
            'summary.required'        => 'Ringkasan proyek wajib diisi.',
            'summary.max'             => 'Ringkasan proyek maksimal 200 karakter.',
            'status.required'         => 'Status proyek wajib dipilih.',
            'status.in'               => 'Status proyek harus salah satu dari: Direncanakan, Dikembangkan, Selesai.',
            'stack.array'             => 'Tech stack harus berupa daftar/array.',
            'stack.max'               => 'Tech stack maksimal 8 item.',
            'stack.*.max'             => 'Nama teknologi maksimal 30 karakter.',
            'features.required'       => 'Fitur utama proyek wajib diisi minimal 1 fitur.',
            'features.array'          => 'Fitur utama harus berupa daftar/array.',
            'features.min'            => 'Fitur utama minimal harus memiliki 1 item.',
            'features.max'            => 'Fitur utama maksimal 6 item.',
            'features.*.max'          => 'Deskripsi fitur maksimal 80 karakter.',
            'icon.required'           => 'Icon proyek wajib dipilih.',
            'icon.in'                 => 'Icon yang dipilih tidak valid.',
            'accent.required'         => 'Warna aksen wajib dipilih.',
            'accent.in'               => 'Aksen warna yang dipilih tidak valid.',
            'cover_image.image'       => 'File sampul harus berupa gambar valid.',
            'cover_image.mimes'       => 'Format cover harus berupa JPG, JPEG, PNG, atau WEBP.',
            'cover_image.max'         => 'Ukuran cover tidak boleh lebih dari 20 MB.',
            'cover_image.dimensions'  => 'Dimensi cover minimal 600 x 300 piksel.',
            'gallery.*.image'         => 'Setiap file galeri harus berupa gambar valid.',
            'gallery.*.mimes'         => 'Format galeri harus berupa JPG, JPEG, PNG, atau WEBP.',
            'gallery.*.max'           => 'Ukuran foto galeri maksimal 20 MB per gambar.',
            'repo_url.url'            => 'Format tautan repositori tidak valid.',
            'demo_url.url'            => 'Format tautan demo tidak valid.',
        ];
    }
}

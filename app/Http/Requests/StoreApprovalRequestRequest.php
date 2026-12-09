<?php

namespace App\Http\Requests;

use App\Models\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreApprovalRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasPermission('create-request') || $this->user()->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $amount = $this->input('amount');

        if (is_string($amount)) {
            $amount = preg_replace('/[^0-9,.]/', '', $amount);

            if (str_contains($amount, ',') && str_contains($amount, '.')) {
                $amount = str_replace('.', '', $amount);
                $amount = str_replace(',', '.', $amount);
            } elseif (str_contains($amount, ',')) {
                $amount = str_replace(',', '.', $amount);
            } else {
                $amount = str_replace('.', '', $amount);
            }

            if ($amount === '') {
                $amount = null;
            }
        }

        $this->merge([
            'amount' => $amount,
            'action' => $this->input('action', 'draft'),
        ]);
    }

    public function rules(): array
    {
        $approverRoleIds = Role::where('slug', 'approver')->pluck('id');

        return [
            'category_id' => [
                'required',
                Rule::exists('document_categories', 'id')->where(fn ($query) => $query->where('is_active', true)),
            ],
            'approver_id' => [
                'required',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('is_active', true)->whereIn('role_id', $approverRoleIds)),
            ],
            'title' => ['required', 'string', 'min:5', 'max:160'],
            'document_number' => ['nullable', 'string', 'max:100'],
            'document_date' => ['required', 'date', 'before_or_equal:today'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'amount' => ['nullable', 'numeric', 'min:0', 'max:999999999999'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'priority' => ['required', Rule::in(['low', 'normal', 'high'])],
            'attachments' => ['nullable', 'array', 'max:5'],
            'attachments.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'action' => ['required', Rule::in(['draft', 'submit'])],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Pilih kategori dokumen.',
            'category_id.exists' => 'Kategori dokumen tidak tersedia atau sudah dinonaktifkan.',
            'approver_id.required' => 'Pilih pihak yang akan memberikan persetujuan.',
            'approver_id.exists' => 'Approver yang dipilih tidak tersedia atau tidak aktif.',
            'title.required' => 'Judul pengajuan wajib diisi.',
            'title.min' => 'Judul pengajuan minimal 5 karakter.',
            'document_date.required' => 'Tanggal dokumen wajib diisi.',
            'document_date.before_or_equal' => 'Tanggal dokumen tidak boleh melebihi hari ini.',
            'description.required' => 'Deskripsi pengajuan wajib diisi.',
            'description.min' => 'Deskripsi pengajuan minimal 20 karakter.',
            'amount.numeric' => 'Nominal harus berupa angka yang valid.',
            'amount.min' => 'Nominal tidak boleh negatif.',
            'attachments.max' => 'Maksimal 5 lampiran dalam satu pengajuan.',
            'attachments.*.mimes' => 'Lampiran harus berupa PDF, JPG, JPEG, atau PNG.',
            'attachments.*.max' => 'Ukuran setiap lampiran maksimal 10 MB.',
        ];
    }

    public function attributes(): array
    {
        return [
            'category_id' => 'kategori',
            'approver_id' => 'approver',
            'title' => 'judul pengajuan',
            'document_number' => 'nomor dokumen',
            'document_date' => 'tanggal dokumen',
            'description' => 'deskripsi',
            'amount' => 'nominal',
            'notes' => 'catatan tambahan',
            'priority' => 'prioritas',
            'attachments' => 'lampiran',
        ];
    }
}

@php
    $isEdit = $approvalRequest !== null;
    $formAction = $isEdit ? route('requests.update', $approvalRequest) : route('requests.store');
    $selectedPriority = old('priority', $approvalRequest?->priority ?? 'normal');
@endphp

<form
    action="{{ $formAction }}"
    method="POST"
    enctype="multipart/form-data"
    x-data="{
        files: [],
        syncFiles(event) {
            this.files = Array.from(event.target.files || []).map(file => ({ name: file.name, size: file.size }));
        },
        humanSize(bytes) {
            if (bytes >= 1048576) return (bytes / 1048576).toFixed(1).replace('.', ',') + ' MB';
            return Math.max(1, Math.round(bytes / 1024)) + ' KB';
        }
    }"
>
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="grid gap-5 xl:grid-cols-[1.55fr_1fr]">
        <div class="space-y-5">
            <div class="card">
                <div class="card-header">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-700"><x-icon name="file-text" class="h-4 w-4" /></div>
                        <div>
                            <h2 class="section-title">Informasi Dokumen</h2>
                        </div>
                    </div>
                    <span class="badge badge-neutral">1 / 2</span>
                </div>
                <div class="card-body space-y-5">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="field">
                            <label for="category_id" class="field-label">Kategori dokumen <span class="required">*</span></label>
                            <select id="category_id" name="category_id" class="select @error('category_id') input-error @enderror" required>
                                <option value="">Pilih kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @selected((string) old('category_id', $approvalRequest?->category_id) === (string) $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="error-text">{{ $message }}</div>@enderror
                        </div>

                        <div class="field">
                            <label for="priority" class="field-label">Prioritas <span class="required">*</span></label>
                            <select id="priority" name="priority" class="select @error('priority') input-error @enderror" required>
                                <option value="low" @selected($selectedPriority === 'low')>Rendah</option>
                                <option value="normal" @selected($selectedPriority === 'normal')>Normal</option>
                                <option value="high" @selected($selectedPriority === 'high')>Tinggi</option>
                            </select>
                            @error('priority')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="field">
                        <label for="title" class="field-label">Judul pengajuan <span class="required">*</span></label>
                        <input id="title" type="text" name="title" value="{{ old('title', $approvalRequest?->title) }}" maxlength="160" required placeholder="Contoh: Pengajuan Anggaran Pelatihan Kepemimpinan Q4 2026" class="input @error('title') input-error @enderror">
                        @error('title')<div class="error-text">{{ $message }}</div>@enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="field">
                            <label for="document_number" class="field-label">Nomor dokumen</label>
                            <input id="document_number" type="text" name="document_number" value="{{ old('document_number', $approvalRequest?->document_number) }}" maxlength="100" placeholder="Opsional, mis. FIN/PRG/2026/092" class="input @error('document_number') input-error @enderror">
                            @error('document_number')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                        <div class="field">
                            <label for="document_date" class="field-label">Tanggal dokumen <span class="required">*</span></label>
                            <input id="document_date" type="date" name="document_date" value="{{ old('document_date', $approvalRequest?->document_date?->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" required class="input @error('document_date') input-error @enderror">
                            @error('document_date')<div class="error-text">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="field">
                        <label for="description" class="field-label">Deskripsi &amp; tujuan pengajuan <span class="required">*</span></label>
                        <textarea id="description" name="description" rows="5" maxlength="5000" required placeholder="Jelaskan latar belakang, tujuan, ruang lingkup, dan informasi penting lainnya..." class="textarea @error('description') input-error @enderror">{{ old('description', $approvalRequest?->description) }}</textarea>
                        <div class="flex items-center justify-between">
                            <div class="help-text">Minimal 20 karakter.</div>
                            <span class="text-[10px] text-slate-300">Maks. 5.000</span>
                        </div>
                        @error('description')<div class="error-text">{{ $message }}</div>@enderror
                    </div>

                    <div class="field">
                        <label for="amount" class="field-label">Nominal pengajuan</label>
                        <div class="input-group">
                            <span class="input-prefix">Rp</span>
                            <input id="amount" type="text" name="amount" inputmode="decimal" value="{{ old('amount', $approvalRequest?->amount !== null ? number_format((float) $approvalRequest->amount, 0, ',', '.') : '') }}" placeholder="0" class="input @error('amount') input-error @enderror">
                        </div>
                        @error('amount')<div class="error-text">{{ $message }}</div>@enderror
                    </div>

                    <div class="field">
                        <label for="notes" class="field-label">Catatan tambahan</label>
                        <textarea id="notes" name="notes" rows="3" maxlength="2000" placeholder="Informasi tambahan yang perlu diketahui approver..." class="textarea @error('notes') input-error @enderror">{{ old('notes', $approvalRequest?->notes) }}</textarea>
                        @error('notes')<div class="error-text">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-700"><x-icon name="paperclip" class="h-4 w-4" /></div>
                        <div>
                            <h2 class="section-title">Dokumen Pendukung</h2>
                        </div>
                    </div>
                    <span class="badge badge-neutral">Opsional</span>
                </div>
                <div class="card-body">
                    @if($isEdit && $approvalRequest->attachments->count())
                        <div class="mb-4 space-y-2">
                            <div class="help-text font-semibold text-slate-500">Lampiran tersimpan</div>
                            @foreach($approvalRequest->attachments as $attachment)
                                <div class="file-tile">
                                    <div class="file-icon {{ $attachment->isPdf() ? 'bg-rose-50 text-rose-500' : 'bg-sky-50 text-sky-500' }}">
                                        <x-icon :name="$attachment->isPdf() ? 'file-text' : 'file'" />
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="truncate text-[11.5px] font-bold text-slate-700">{{ $attachment->file_name }}</div>
                                        <div class="mt-0.5 text-[9.5px] text-slate-400">{{ $attachment->extension() }} · {{ $attachment->humanSize() }}</div>
                                    </div>
                                    <a href="{{ route('requests.attachments.show', [$approvalRequest, $attachment]) }}" target="_blank" rel="noopener" class="icon-btn" title="Pratinjau"><x-icon name="eye" /></a>
                                    <button type="submit" form="delete-attachment-{{ $attachment->id }}" class="icon-btn text-rose-500 hover:bg-rose-50" title="Hapus lampiran" onclick="return confirm('Hapus lampiran ini?')"><x-icon name="trash" /></button>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <label
                        for="attachments"
                        class="group flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/50 px-5 py-8 text-center transition hover:border-brand-300 hover:bg-brand-50/40"
                    >
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-400 shadow-sm transition group-hover:border-brand-200 group-hover:text-azure-600">
                            <x-icon name="upload" class="h-5 w-5" />
                        </div>
                        <div class="mt-3 text-[12px] font-semibold text-slate-700">Pilih dokumen</div>
                        <div class="mt-1 text-[10.5px] text-slate-400">PDF, JPG, JPEG, PNG · maks. 10 MB · 5 file</div>
                        <input id="attachments" type="file" name="attachments[]" multiple accept=".pdf,.jpg,.jpeg,.png" class="sr-only" @change="syncFiles($event)">
                    </label>

                    <div x-show="files.length" x-cloak class="mt-3 space-y-2">
                        <template x-for="(file, index) in files" :key="index">
                            <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-3 py-2.5">
                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-50 text-azure-600"><x-icon name="file" class="h-4 w-4" /></div>
                                <div class="min-w-0 flex-1">
                                    <div class="truncate text-[11px] font-bold text-slate-700" x-text="file.name"></div>
                                    <div class="mt-0.5 text-[9px] text-slate-400" x-text="humanSize(file.size)"></div>
                                </div>
                                <x-icon name="check-circle" class="h-4 w-4 text-emerald-500" />
                            </div>
                        </template>
                    </div>

                    @if($isEdit && $approvalRequest->attachments->count())
                        <p class="help-text mt-3">File baru akan ditambahkan ke lampiran yang sudah tersimpan.</p>
                    @endif
                    @error('attachments')<div class="error-text mt-2">{{ $message }}</div>@enderror
                    @error('attachments.*')<div class="error-text mt-2">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="space-y-5">
            <div class="card">
                <div class="card-header">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600"><x-icon name="user-check" class="h-4 w-4" /></div>
                        <div>
                            <h2 class="section-title">Pihak Persetujuan</h2>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="field">
                        <label for="approver_id" class="field-label">Approver <span class="required">*</span></label>
                        <select id="approver_id" name="approver_id" class="select @error('approver_id') input-error @enderror" required>
                            <option value="">Pilih approver</option>
                            @foreach($approvers as $approver)
                                <option value="{{ $approver->id }}" @selected((string) old('approver_id', $approvalRequest?->approver_id) === (string) $approver->id)>
                                    {{ $approver->name }} — {{ $approver->position?->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('approver_id')<div class="error-text">{{ $message }}</div>@enderror
                    </div>

                    <div class="mt-3 rounded-xl border border-slate-100 bg-slate-50/60 p-3">
                        <div class="flex gap-2 text-[10.5px] leading-relaxed text-slate-500">
                            <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" />
                            <span>Approver menerima notifikasi setelah pengajuan dikirim.</span>
                        </div>
                    </div>

                    <div class="mt-4 border-t border-slate-100 pt-4">
                        <div class="text-[10px] font-bold uppercase tracking-wide text-slate-400">Unit Organisasi</div>
                        <div class="mt-2 flex items-center gap-2.5">
                            <x-avatar :user="auth()->user()" size="sm" />
                            <div>
                                <div class="text-[11.5px] font-bold text-slate-700">{{ auth()->user()->name }}</div>
                                <div class="mt-0.5 text-[9.5px] text-slate-400">{{ auth()->user()->position?->name }} · {{ auth()->user()->department?->name }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Alur Persetujuan</h2>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-dot border-brand-200 text-azure-600"><x-icon name="check" /></div>
                            <div>
                                <div class="text-[11.5px] font-bold text-slate-700">Pengajuan dibuat</div>
                                <div class="mt-0.5 text-[10px] text-slate-400">Draft disimpan oleh pemohon</div>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot border-amber-200 text-amber-500"><x-icon name="send" /></div>
                            <div>
                                <div class="text-[11.5px] font-bold text-slate-700">Dikirim untuk persetujuan</div>
                                <div class="mt-0.5 text-[10px] leading-relaxed text-slate-400">Approver menerima notifikasi dan meninjau dokumen</div>
                            </div>
                        </div>
                        <div class="timeline-item">
                            <div class="timeline-dot border-emerald-200 text-emerald-500"><x-icon name="qr-code" /></div>
                            <div>
                                <div class="text-[11.5px] font-bold text-slate-700">Persetujuan &amp; verifikasi</div>
                                <div class="mt-0.5 text-[10px] leading-relaxed text-slate-400">QR Code unik diterbitkan dan siap diunduh</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-brand-100 bg-brand-50/50 p-4">
                <div class="flex items-start gap-2.5">
                    <x-icon name="shield" class="mt-0.5 h-4 w-4 shrink-0 text-azure-600" />
                    <div class="text-[10.5px] leading-relaxed text-brand-900/70">
                        Dokumen disimpan privat dan hanya dapat diakses pihak berwenang.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5 flex flex-col-reverse gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-card sm:flex-row sm:items-center sm:justify-between">
        <a href="{{ $isEdit ? route('requests.show', $approvalRequest) : route('requests.index') }}" class="btn btn-ghost">
            <x-icon name="arrow-left" /> Batal
        </a>
        <div class="flex flex-col gap-2 sm:flex-row">
            <button type="submit" name="action" value="draft" class="btn btn-secondary">
                <x-icon name="file" />
                Simpan sebagai Draft
            </button>
            <button type="submit" name="action" value="submit" class="btn btn-primary">
                <x-icon name="send" />
                Kirim untuk Persetujuan
            </button>
        </div>
    </div>
</form>

@if($isEdit && $approvalRequest->attachments->count())
    @foreach($approvalRequest->attachments as $attachment)
        <form id="delete-attachment-{{ $attachment->id }}" action="{{ route('requests.attachments.destroy', [$approvalRequest, $attachment]) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endforeach
@endif

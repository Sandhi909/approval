@extends('layouts.app')

@section('title', $approvalRequest->title)

@section('content')
    @php
        $status = $approvalRequest->status();
        $canSubmit = auth()->user()->can('submit', $approvalRequest);
        $canUpdate = auth()->user()->can('update', $approvalRequest);
        $canCancel = auth()->user()->can('cancel', $approvalRequest);
        $canRevoke = auth()->user()->can('revoke', $approvalRequest);
        $priorityBadge = ['high' => 'badge-danger', 'normal' => 'badge-brand', 'low' => 'badge-neutral'][$approvalRequest->priority] ?? 'badge-neutral';
        $priorityLabel = ['high' => 'Prioritas tinggi', 'normal' => 'Prioritas normal', 'low' => 'Prioritas rendah'][$approvalRequest->priority] ?? 'Normal';
    @endphp

    <div class="mb-5 flex flex-wrap items-center gap-2 text-[10.5px] font-semibold text-slate-400">
        <a href="{{ route('requests.index') }}" class="transition hover:text-brand-700">Pengajuan</a>
        <x-icon name="chevron-right" class="h-3 w-3" />
        <span class="text-slate-500">{{ $approvalRequest->request_number ?? 'Draft' }}</span>
    </div>

    <div class="flex flex-col justify-between gap-4 xl:flex-row xl:items-start">
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                <x-status-badge :status="$approvalRequest->status" />
                <span class="badge {{ $priorityBadge }}">{{ $priorityLabel }}</span>
                <span class="badge badge-neutral">{{ $approvalRequest->category?->name }}</span>
            </div>
            <h1 class="mt-3 max-w-4xl text-[25px] font-extrabold leading-tight tracking-[-0.035em] text-brand-900 sm:text-[30px]">{{ $approvalRequest->title }}</h1>
            <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-slate-400">
                <span class="font-mono font-semibold text-slate-500">{{ $approvalRequest->request_number ?? 'Belum bernomor' }}</span>
                <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                <span>Dibuat {{ $approvalRequest->created_at?->translatedFormat('d F Y, H:i') }} WIB</span>
                @if($approvalRequest->document_number)
                    <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                    <span>{{ $approvalRequest->document_number }}</span>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center">
            @if($canUpdate)
                <a href="{{ route('requests.edit', $approvalRequest) }}" class="btn btn-secondary btn-sm"><x-icon name="edit" /> Ubah</a>
            @endif
            @if($canSubmit)
                <button type="button" class="btn btn-primary btn-sm" @click="$dispatch('open-submit')"><x-icon name="send" /> Kirim</button>
            @endif
            @if($canDecide)
                <button type="button" class="btn btn-danger-soft btn-sm" @click="$dispatch('open-reject')"><x-icon name="x" /> Tolak</button>
                <button type="button" class="btn btn-success btn-sm" @click="$dispatch('open-approve')"><x-icon name="check" /> Setujui</button>
            @endif
            @if($approvalRequest->qrVerification)
                <a href="{{ route('verification.qr.download', ['token' => $approvalRequest->qrVerification->token, 'format' => 'png']) }}" class="btn btn-secondary btn-sm" title="Unduh PNG dengan nama approver"><x-icon name="download" /> QR PNG</a>
                <a href="{{ route('verification.qr.download', ['token' => $approvalRequest->qrVerification->token, 'format' => 'jpg']) }}" class="btn btn-primary btn-sm" title="Unduh JPG dengan nama approver"><x-icon name="download" /> QR JPG</a>
                @if($approvalRequest->isApproved())
                    <a href="{{ route('requests.print-qr', $approvalRequest) }}" class="btn btn-soft btn-sm col-span-2 sm:col-span-1"><x-icon name="printer" /> Print ke Keluar/Masuk</a>
                @endif
            @endif
            @if($canCancel)
                <button type="button" class="btn btn-secondary btn-sm" @click="$dispatch('open-cancel')"><x-icon name="ban" /> Batalkan</button>
            @endif
            @if($canRevoke)
                <button type="button" class="btn btn-danger-soft btn-sm" @click="$dispatch('open-revoke')"><x-icon name="shield-off" /> Cabut</button>
            @endif
        </div>
    </div>

    @if($approvalRequest->isRevoked())
        <div class="notice notice-danger mt-5">
            <x-icon name="alert-triangle" class="mt-0.5 h-5 w-5 shrink-0" />
            <div>
                <div class="font-bold">Persetujuan dokumen ini telah dicabut.</div>
                <div class="mt-1">{{ $approvalRequest->revocation_reason }}</div>
                <div class="mt-1 text-[10.5px] opacity-70">{{ $approvalRequest->revokedBy?->name ?? 'Administrator' }} · {{ $approvalRequest->revoked_at?->translatedFormat('d M Y, H:i') }} WIB</div>
            </div>
        </div>
    @elseif($approvalRequest->isRejected())
        <div class="notice notice-danger mt-5">
            <x-icon name="x-circle" class="mt-0.5 h-5 w-5 shrink-0" />
            <div>
                <div class="font-bold">Pengajuan ditolak.</div>
                <div class="mt-1">{{ $approvalRequest->rejection_reason }}</div>
                <div class="mt-1 text-[10.5px] opacity-70">{{ $approvalRequest->approver?->name }} · {{ $approvalRequest->rejected_at?->translatedFormat('d M Y, H:i') }} WIB</div>
            </div>
        </div>
    @elseif($approvalRequest->isCancelled())
        <div class="notice notice-warning mt-5">
            <x-icon name="ban" class="mt-0.5 h-5 w-5 shrink-0" />
            <div>
                <div class="font-bold">Pengajuan dibatalkan.</div>
                <div class="mt-1">{{ $approvalRequest->cancellation_reason ?: 'Tidak ada alasan yang dicatat.' }}</div>
            </div>
        </div>
    @elseif($approvalRequest->isPending())
        <div class="notice notice-info mt-5">
            <x-icon name="clock" class="mt-0.5 h-5 w-5 shrink-0" />
            <div>
                <div class="font-bold">Menunggu persetujuan {{ $approvalRequest->approver?->name }}.</div>
                <div class="mt-1">Dikirim {{ $approvalRequest->submitted_at?->diffForHumans() }}.</div>
            </div>
        </div>
    @endif

    <div class="mt-6 grid gap-5 xl:grid-cols-[1.55fr_1fr]">
        <div class="space-y-5">
            <div class="card">
                <div class="card-header">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-700"><x-icon name="file-text" class="h-4 w-4" /></div>
                        <div>
                            <h2 class="section-title">Ringkasan Pengajuan</h2>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="grid gap-x-8 gap-y-4 sm:grid-cols-2">
                        <div class="min-w-0">
                            <div class="detail-label">Kategori dokumen</div>
                            <div class="detail-value">{{ $approvalRequest->category?->name }}</div>
                        </div>
                        <div class="min-w-0">
                            <div class="detail-label">Pemohon</div>
                            <div class="detail-value">{{ $approvalRequest->requester?->name }}</div>
                        </div>
                        <div class="min-w-0">
                            <div class="detail-label">Nomor dokumen</div>
                            <div class="detail-value">{{ $approvalRequest->document_number ?: '—' }}</div>
                        </div>
                        <div class="min-w-0">
                            <div class="detail-label">Unit / bagian</div>
                            <div class="detail-value">{{ $approvalRequest->requester?->department?->name }}</div>
                        </div>
                        <div class="min-w-0">
                            <div class="detail-label">Tanggal dokumen</div>
                            <div class="detail-value">{{ $approvalRequest->document_date?->translatedFormat('d F Y') }}</div>
                        </div>
                        <div class="min-w-0">
                            <div class="detail-label">Jabatan</div>
                            <div class="detail-value">{{ $approvalRequest->requester?->position?->name }}</div>
                        </div>
                        <div class="min-w-0">
                            <div class="detail-label">Prioritas</div>
                            <div class="detail-value">{{ $priorityLabel }}</div>
                        </div>
                        <div class="min-w-0">
                            <div class="detail-label">Approver</div>
                            <div class="detail-value">{{ $approvalRequest->approver?->name }}</div>
                        </div>
                    </div>

                    <div class="mt-5 rounded-xl border border-brand-100 bg-brand-50/50 px-4 py-3.5">
                        <div class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-brand-500">Nominal pengajuan</div>
                        <div class="mt-1 text-[21px] font-bold tracking-[-0.04em] text-brand-900 sm:text-[24px]">{{ $approvalRequest->amountFormatted() }}</div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-500"><x-icon name="clipboard" class="h-4 w-4" /></div>
                        <div>
                            <h2 class="section-title">Deskripsi</h2>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="whitespace-pre-line text-[12.5px] leading-[1.8] text-slate-600">{{ $approvalRequest->description }}</div>
                    @if($approvalRequest->notes)
                        <div class="mt-5 rounded-xl border border-slate-100 bg-slate-50/70 p-4">
                            <div class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-slate-400">Catatan tambahan</div>
                            <div class="mt-1.5 whitespace-pre-line text-[11.5px] leading-relaxed text-slate-600">{{ $approvalRequest->notes }}</div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-500"><x-icon name="paperclip" class="h-4 w-4" /></div>
                        <div>
                            <h2 class="section-title">Dokumen Pendukung</h2>
                        </div>
                    </div>
                    <span class="badge badge-neutral">{{ $approvalRequest->attachments->count() }} file</span>
                </div>
                <div class="card-body">
                    @if($approvalRequest->attachments->count())
                        <div class="grid gap-2.5">
                            @foreach($approvalRequest->attachments as $attachment)
                                <div class="file-tile">
                                    <div class="file-icon {{ $attachment->isPdf() ? 'bg-rose-50 text-rose-500' : 'bg-sky-50 text-sky-500' }}">
                                        <x-icon :name="$attachment->isPdf() ? 'file-text' : 'file'" />
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="truncate text-[11px] font-bold text-slate-700" title="{{ $attachment->file_name }}">{{ $attachment->file_name }}</div>
                                        <div class="mt-0.5 text-[9.5px] text-slate-400">{{ $attachment->extension() }} · {{ $attachment->humanSize() }}</div>
                                    </div>
                                    <a href="{{ route('requests.attachments.show', [$approvalRequest, $attachment]) }}" target="_blank" rel="noopener" class="btn btn-secondary btn-xs shrink-0" title="Pratinjau lampiran">
                                        <x-icon name="eye" class="h-3.5 w-3.5" /> Lihat
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <x-empty-state icon="paperclip" title="Tidak ada lampiran" class="!py-8" />
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-500"><x-icon name="activity" class="h-4 w-4" /></div>
                        <div>
                            <h2 class="section-title">Riwayat Proses</h2>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @foreach($approvalRequest->timeline() as $event)
                            @php
                                $icon = ['created' => 'file-text', 'submitted' => 'send', 'approved' => 'check', 'rejected' => 'x', 'cancelled' => 'ban', 'revoked' => 'shield-off'][$event['type']] ?? 'activity';
                                $tone = ['created' => 'border-slate-200 text-slate-500', 'submitted' => 'border-sky-200 text-sky-600', 'approved' => 'border-emerald-200 text-emerald-600', 'rejected' => 'border-rose-200 text-rose-600', 'cancelled' => 'border-slate-200 text-slate-400', 'revoked' => 'border-red-200 text-red-600'][$event['type']] ?? 'border-slate-200 text-slate-500';
                            @endphp
                            <div class="timeline-item">
                                <div class="timeline-dot {{ $tone }}"><x-icon :name="$icon" /></div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-start justify-between gap-2">
                                        <div class="text-[11.5px] font-bold text-slate-700">{{ $event['title'] }}</div>
                                        <div class="text-[9.5px] font-semibold text-slate-400">{{ $event['at']?->translatedFormat('d M Y, H:i') }} WIB</div>
                                    </div>
                                    <div class="mt-0.5 text-[10px] text-slate-400">{{ $event['actor'] ?? 'Sistem' }}</div>
                                    @if(!empty($event['notes']))
                                        <div class="mt-2 rounded-lg border border-slate-100 bg-slate-50/80 px-3 py-2 text-[10.5px] leading-relaxed text-slate-500">
                                            @if($event['type'] === 'approved')
                                                <span class="mb-0.5 block text-[8.5px] font-bold uppercase tracking-[0.1em] text-slate-400">Catatan persetujuan</span>
                                            @endif
                                            <span class="whitespace-pre-line break-words">{{ $event['notes'] }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-5">
            <div class="card overflow-hidden">
                <div class="card-header">
                    <div>
                        <h2 class="section-title">Status Persetujuan</h2>
                    </div>
                    <x-status-badge :status="$approvalRequest->status" />
                </div>
                <div class="card-body">
                    @if($approvalRequest->isApproved() || $approvalRequest->isRevoked())
                        <div class="flex items-start gap-3">
                            <x-avatar :user="$approvalRequest->approver" size="lg" />
                            <div class="min-w-0">
                                <div class="text-[9.5px] font-bold uppercase tracking-[0.12em] text-slate-400">Disetujui oleh</div>
                                <div class="mt-1 text-[14px] font-bold text-brand-900">{{ $approvalRequest->approver?->name }}</div>
                                <div class="mt-0.5 text-[10.5px] text-slate-400">{{ $approvalRequest->approver?->position?->name }} · {{ $approvalRequest->approver?->department?->name }}</div>
                            </div>
                        </div>
                        <div class="mt-4 rounded-xl border {{ $approvalRequest->isRevoked() ? 'border-rose-200 bg-rose-50/70' : 'border-emerald-200 bg-emerald-50/70' }} p-3">
                            <div class="flex items-center gap-2">
                                <x-icon :name="$approvalRequest->isRevoked() ? 'shield-off' : 'check-circle'" class="h-4 w-4 {{ $approvalRequest->isRevoked() ? 'text-rose-600' : 'text-emerald-600' }}" />
                                <div class="text-[11px] font-bold {{ $approvalRequest->isRevoked() ? 'text-rose-800' : 'text-emerald-800' }}">
                                    {{ $approvalRequest->isRevoked() ? 'Persetujuan dicabut' : 'Dokumen disetujui' }}
                                </div>
                            </div>
                            <div class="mt-1 text-[10px] {{ $approvalRequest->isRevoked() ? 'text-rose-700/70' : 'text-emerald-700/70' }}">
                                {{ $approvalRequest->approved_at?->translatedFormat('d F Y, H:i') }} WIB
                            </div>
                        </div>

                        @if($approvalRequest->approvalNote())
                            <div class="mt-3 rounded-xl border border-slate-200 bg-slate-50/80 px-3.5 py-3">
                                <div class="flex items-center gap-1.5 text-[9.5px] font-bold uppercase tracking-[0.12em] text-slate-400">
                                    <x-icon name="clipboard" class="h-3.5 w-3.5" /> Catatan persetujuan
                                </div>
                                <div class="mt-1.5 whitespace-pre-line break-words text-[12px] leading-relaxed text-slate-700">{{ $approvalRequest->approvalNote() }}</div>
                            </div>
                        @endif

                        @if($approvalRequest->qrVerification && $qrDataUri)
                            <div class="mt-5 border-t border-[#eef1f7] pt-5" x-data="{ withName: true }">
                                <div class="rounded-2xl border border-[#e5e9f2] bg-[#f7f8fc] p-4">
                                    <div class="flex flex-col items-center text-center">
                                        <div class="text-[9.5px] font-bold uppercase tracking-[0.14em] text-slate-400">QR Code persetujuan</div>
                                        <div class="qr-frame mt-3">
                                            <img src="{{ $qrDataUri }}" :src="withName ? '{{ $qrDataUri }}' : '{{ $qrDataUriNoName }}'" alt="QR Code persetujuan dokumen" class="h-40 w-40 sm:h-44 sm:w-44">
                                        </div>
                                    </div>
                                </div>

                                <x-qr-download :token="$approvalRequest->qrVerification->token" class="mt-4" />

                                <a href="{{ route('verification.show', $approvalRequest->qrVerification->token) }}" target="_blank" rel="noopener" class="btn btn-soft btn-sm mt-2 w-full">
                                    <x-icon name="external-link" class="h-3.5 w-3.5" /> Buka Verifikasi
                                </a>

                                <div
                                    class="mt-3 rounded-lg border border-slate-200 bg-slate-50 p-2.5"
                                    x-data="{ copied: false, url: @js($approvalRequest->qrVerification->verificationUrl()) }"
                                >
                                    <div class="flex items-center gap-2">
                                        <div class="min-w-0 flex-1 truncate font-mono text-[8.5px] text-slate-500">{{ $approvalRequest->qrVerification->verificationUrl() }}</div>
                                        <button type="button" class="shrink-0 text-[9px] font-semibold text-azure-600 transition hover:text-brand-900" @click="navigator.clipboard.writeText(url); copied = true; setTimeout(() => copied = false, 1800)" x-text="copied ? 'Tersalin' : 'Salin'"></button>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @elseif($approvalRequest->isPending())
                        <div class="rounded-xl border border-amber-200 bg-amber-50/70 p-4">
                            <div class="flex items-center gap-2">
                                <x-icon name="clock" class="h-4 w-4 text-amber-600" />
                                <div class="text-[11.5px] font-bold text-amber-800">Menunggu keputusan</div>
                            </div>
                            <div class="mt-1 text-[10.5px] leading-relaxed text-amber-700/70">Dikirim {{ $approvalRequest->submitted_at?->diffForHumans() }}.</div>
                        </div>
                        <div class="mt-4 flex items-start gap-3">
                            <x-avatar :user="$approvalRequest->approver" size="md" />
                            <div>
                                <div class="text-[9.5px] font-bold uppercase tracking-[0.1em] text-slate-400">Menunggu persetujuan</div>
                                <div class="mt-1 text-[12px] font-bold text-slate-700">{{ $approvalRequest->approver?->name }}</div>
                                <div class="mt-0.5 text-[10px] text-slate-400">{{ $approvalRequest->approver?->position?->name }}</div>
                            </div>
                        </div>
                        @if($canDecide)
                            <div class="mt-5 grid grid-cols-2 gap-2 border-t border-slate-100 pt-4">
                                <button type="button" class="btn btn-danger-soft btn-sm" @click="$dispatch('open-reject')"><x-icon name="x" /> Tolak</button>
                                <button type="button" class="btn btn-success btn-sm" @click="$dispatch('open-approve')"><x-icon name="check" /> Setujui</button>
                            </div>
                        @endif
                    @elseif($approvalRequest->isRejected())
                        <div class="rounded-xl border border-rose-200 bg-rose-50/70 p-4">
                            <div class="flex items-center gap-2">
                                <x-icon name="x-circle" class="h-4 w-4 text-rose-600" />
                                <div class="text-[11.5px] font-bold text-rose-800">Pengajuan ditolak</div>
                            </div>
                            <div class="mt-1 text-[10px] text-rose-700/60">{{ $approvalRequest->rejected_at?->translatedFormat('d F Y, H:i') }} WIB</div>
                        </div>
                        <div class="mt-4">
                            <div class="text-[9px] font-bold uppercase tracking-[0.1em] text-slate-400">Alasan penolakan</div>
                            <div class="mt-1.5 text-[11.5px] leading-relaxed text-slate-600">{{ $approvalRequest->rejection_reason }}</div>
                        </div>
                    @elseif($approvalRequest->isCancelled())
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <div class="flex items-center gap-2">
                                <x-icon name="ban" class="h-4 w-4 text-slate-500" />
                                <div class="text-[11.5px] font-bold text-slate-700">Pengajuan dibatalkan</div>
                            </div>
                            <div class="mt-1 text-[10px] text-slate-400">{{ $approvalRequest->cancelled_at?->translatedFormat('d F Y, H:i') }} WIB</div>
                        </div>
                    @else
                        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                            <div class="flex items-center gap-2">
                                <x-icon name="file" class="h-4 w-4 text-slate-400" />
                                <div class="text-[11.5px] font-bold text-slate-700">Masih berupa draft</div>
                            </div>
                            <div class="mt-1 text-[10.5px] leading-relaxed text-slate-400">Lengkapi dokumen lalu kirim kepada approver untuk mendapatkan persetujuan.</div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Pemohon</h2>
                </div>
                <div class="card-body">
                    <div class="flex items-center gap-3">
                        <x-avatar :user="$approvalRequest->requester" size="lg" />
                        <div class="min-w-0">
                            <div class="text-[12.5px] font-bold text-brand-900">{{ $approvalRequest->requester?->name }}</div>
                            <div class="mt-0.5 text-[10px] text-slate-400">{{ $approvalRequest->requester?->position?->name }}</div>
                            <div class="mt-0.5 text-[10px] text-slate-400">{{ $approvalRequest->requester?->department?->name }}</div>
                        </div>
                    </div>
                    <div class="detail-list mt-4 border-t border-slate-100 pt-3">
                        <div class="detail-row !py-2.5">
                            <div class="detail-label">Email</div>
                            <div class="detail-value !text-[11px]">{{ $approvalRequest->requester?->email }}</div>
                        </div>
                        <div class="detail-row !py-2.5">
                            <div class="detail-label">Telepon</div>
                            <div class="detail-value !text-[11px]">{{ $approvalRequest->requester?->phone ?: '—' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Metadata</h2>
                </div>
                <div class="card-body">
                    <div class="detail-list">
                        <div class="detail-row !py-2.5">
                            <div class="detail-label">Dibuat</div>
                            <div class="detail-value !text-[11px]">{{ $approvalRequest->created_at?->translatedFormat('d M Y, H:i') }} WIB</div>
                        </div>
                        <div class="detail-row !py-2.5">
                            <div class="detail-label">Dikirim</div>
                            <div class="detail-value !text-[11px]">{{ $approvalRequest->submitted_at?->translatedFormat('d M Y, H:i') ?? '—' }}</div>
                        </div>
                        <div class="detail-row !py-2.5">
                            <div class="detail-label">Diperbarui</div>
                            <div class="detail-value !text-[11px]">{{ $approvalRequest->updated_at?->translatedFormat('d M Y, H:i') }} WIB</div>
                        </div>
                        <div class="detail-row !py-2.5">
                            <div class="detail-label">Langkah</div>
                            <div class="detail-value !text-[11px]">{{ $approvalRequest->current_step }} dari {{ $approvalRequest->total_steps }}</div>
                        </div>
                        <div class="detail-row !py-2.5">
                            <div class="detail-label">ID sistem</div>
                            <div class="detail-value !text-[11px]">REQ-{{ str_pad($approvalRequest->id, 5, '0', STR_PAD_LEFT) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-slate-50/60 p-4">
                <div class="flex items-start gap-2.5 text-[10px] leading-relaxed text-slate-500">
                    <x-icon name="shield" class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" />
                    <span>Keputusan bersifat final. Perubahan hanya melalui pencabutan oleh administrator.</span>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('modals')
    @if($canSubmit)
        <div x-data="{ open: false }" x-on:open-submit.window="open = true" x-cloak>
            <div x-show="open" x-transition.opacity class="modal-overlay" @keydown.escape.window="open = false">
                <div x-show="open" x-transition class="modal-panel" @click.outside="open = false">
                    <div class="modal-header">
                        <div>
                            <h3 class="mt-1 text-[18px] font-extrabold tracking-[-0.03em] text-brand-900">Kirim pengajuan?</h3>
                        </div>
                        <button type="button" class="icon-btn" @click="open = false"><x-icon name="x" /></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-[12px] leading-relaxed text-slate-500">Dikirim kepada <span class="font-bold text-slate-700">{{ $approvalRequest->approver?->name }}</span>. Isi dokumen tidak dapat diubah selama proses berlangsung.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" @click="open = false">Batal</button>
                        <form action="{{ route('requests.submit', $approvalRequest) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary"><x-icon name="send" /> Ya, Kirim</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if($canDecide)
        <div x-data="{ open: false }" x-on:open-approve.window="open = true" x-cloak>
            <div x-show="open" x-transition.opacity class="modal-overlay" @keydown.escape.window="open = false">
                <div x-show="open" x-transition class="modal-panel" @click.outside="open = false">
                    <div class="modal-header">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><x-icon name="check-circle" /></div>
                            <div>
                                <h3 class="mt-1 text-[18px] font-extrabold tracking-[-0.03em] text-brand-900">Setujui pengajuan ini?</h3>
                            </div>
                        </div>
                        <button type="button" class="icon-btn" @click="open = false"><x-icon name="x" /></button>
                    </div>
                    <form action="{{ route('approvals.approve', $approvalRequest) }}" method="POST">
                        @csrf
                        <div class="modal-body space-y-4">
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-3.5">
                                <div class="text-[11.5px] font-bold text-slate-700">{{ $approvalRequest->title }}</div>
                                <div class="mt-1 text-[10px] text-slate-400">{{ $approvalRequest->requester?->name }} · {{ $approvalRequest->amountFormatted() }}</div>
                            </div>
                            <div class="field">
                                <label for="approve_notes" class="field-label">Catatan persetujuan</label>
                                <textarea id="approve_notes" name="notes" rows="3" maxlength="1000" placeholder="Opsional. Tambahkan catatan untuk pemohon..." class="textarea"></textarea>
                            </div>
                            <div class="notice notice-success">
                                <x-icon name="qr-code" class="mt-0.5 h-4 w-4 shrink-0" />
                                <span>Setelah disetujui, sistem menerbitkan satu QR Code unik (PNG / JPG).</span>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" @click="open = false">Batal</button>
                            <button type="submit" class="btn btn-success"><x-icon name="check" /> Ya, Setujui</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div x-data="{ open: false }" x-on:open-reject.window="open = true" x-cloak>
            <div x-show="open" x-transition.opacity class="modal-overlay" @keydown.escape.window="open = false">
                <div x-show="open" x-transition class="modal-panel" @click.outside="open = false">
                    <div class="modal-header">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50 text-rose-600"><x-icon name="x-circle" /></div>
                            <div>
                                <h3 class="mt-1 text-[18px] font-extrabold tracking-[-0.03em] text-brand-900">Tolak pengajuan</h3>
                            </div>
                        </div>
                        <button type="button" class="icon-btn" @click="open = false"><x-icon name="x" /></button>
                    </div>
                    <form action="{{ route('approvals.reject', $approvalRequest) }}" method="POST">
                        @csrf
                        <div class="modal-body space-y-4">
                            <div class="notice notice-warning">
                                <x-icon name="alert-triangle" class="mt-0.5 h-4 w-4 shrink-0" />
                                <span>Penolakan bersifat final. Pemohon menerima alasan penolakan.</span>
                            </div>
                            <div class="field">
                                <label for="rejection_reason" class="field-label">Alasan penolakan <span class="required">*</span></label>
                                <textarea id="rejection_reason" name="rejection_reason" rows="4" minlength="5" maxlength="1500" required placeholder="Jelaskan alasan penolakan secara jelas agar pemohon dapat melakukan perbaikan..." class="textarea"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" @click="open = false">Batal</button>
                            <button type="submit" class="btn btn-danger"><x-icon name="x" /> Tolak Pengajuan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    @if($canCancel)
        <div x-data="{ open: false }" x-on:open-cancel.window="open = true" x-cloak>
            <div x-show="open" x-transition.opacity class="modal-overlay" @keydown.escape.window="open = false">
                <div x-show="open" x-transition class="modal-panel" @click.outside="open = false">
                    <div class="modal-header">
                        <div>
                            <h3 class="mt-1 text-[18px] font-extrabold tracking-[-0.03em] text-brand-900">Batalkan pengajuan?</h3>
                        </div>
                        <button type="button" class="icon-btn" @click="open = false"><x-icon name="x" /></button>
                    </div>
                    <form action="{{ route('requests.cancel', $approvalRequest) }}" method="POST">
                        @csrf
                        <div class="modal-body space-y-4">
                            <p class="text-[12px] leading-relaxed text-slate-500">Pengajuan dibatalkan dan tidak dapat dilanjutkan kembali.</p>
                            <div class="field">
                                <label for="cancellation_reason" class="field-label">Alasan pembatalan</label>
                                <textarea id="cancellation_reason" name="cancellation_reason" rows="3" maxlength="1000" placeholder="Opsional..." class="textarea"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" @click="open = false">Kembali</button>
                            <button type="submit" class="btn btn-danger"><x-icon name="ban" /> Ya, Batalkan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    @if($canRevoke)
        <div x-data="{ open: false, confirmed: false }" x-on:open-revoke.window="open = true" x-cloak>
            <div x-show="open" x-transition.opacity class="modal-overlay" @keydown.escape.window="open = false">
                <div x-show="open" x-transition class="modal-panel" @click.outside="open = false">
                    <div class="modal-header">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50 text-rose-600"><x-icon name="shield-off" /></div>
                            <div>
                                <h3 class="mt-1 text-[18px] font-extrabold tracking-[-0.03em] text-brand-900">Cabut persetujuan</h3>
                            </div>
                        </div>
                        <button type="button" class="icon-btn" @click="open = false"><x-icon name="x" /></button>
                    </div>
                    <form action="{{ route('admin.requests.revoke', $approvalRequest) }}" method="POST">
                        @csrf
                        <div class="modal-body space-y-4">
                            <div class="notice notice-danger">
                                <x-icon name="alert-triangle" class="mt-0.5 h-4 w-4 shrink-0" />
                                <span>QR Code dan halaman verifikasi akan menampilkan status dicabut. Tindakan ini tidak dapat dibatalkan.</span>
                            </div>
                            <div class="field">
                                <label for="reason" class="field-label">Alasan pencabutan <span class="required">*</span></label>
                                <textarea id="reason" name="reason" rows="4" minlength="10" maxlength="1500" required placeholder="Contoh: Ditemukan koreksi nilai kontrak setelah persetujuan diberikan..." class="textarea"></textarea>
                            </div>
                            <label class="flex cursor-pointer items-start gap-2.5 text-[11px] leading-relaxed text-slate-500">
                                <input type="checkbox" x-model="confirmed" class="checkbox mt-0.5">
                                Saya memahami tindakan ini mencabut status persetujuan secara permanen.
                            </label>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" @click="open = false">Batal</button>
                            <button type="submit" class="btn btn-danger" :disabled="!confirmed"><x-icon name="shield-off" /> Cabut Persetujuan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endpush

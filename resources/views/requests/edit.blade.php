@extends('layouts.app')

@section('title', 'Ubah Draft Pengajuan')

@section('content')
    <div class="mb-6 flex items-start gap-3">
        <a href="{{ route('requests.show', $approvalRequest) }}" class="icon-btn mt-0.5 bg-white shadow-sm ring-1 ring-slate-200">
            <x-icon name="arrow-left" />
        </a>
        <div>
            <h1 class="page-title">Ubah Draft</h1>
            <p class="mt-1 font-mono text-[10.5px] text-slate-400">{{ $approvalRequest->request_number }}</p>
        </div>
    </div>

    @include('requests._form')
@endsection

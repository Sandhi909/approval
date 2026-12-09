@extends('layouts.app')

@section('title', 'Buat Pengajuan')

@section('content')
    <div class="mb-6 flex items-start gap-3">
        <a href="{{ route('requests.index') }}" class="icon-btn mt-0.5 bg-white shadow-sm ring-1 ring-slate-200">
            <x-icon name="arrow-left" />
        </a>
        <div>
            <h1 class="page-title">Ajukan Persetujuan</h1>
        </div>
    </div>

    @include('requests._form', ['approvalRequest' => null])
@endsection

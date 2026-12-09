@if(session('success'))
    <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 6500)"
        x-show="show"
        x-transition.opacity.duration.300ms
        class="mb-5 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 shadow-[0_8px_24px_-20px_rgba(11,117,91,0.7)]"
        role="status"
    >
        <div class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-white">
            <x-icon name="check" class="h-3.5 w-3.5" stroke-width="2.4" />
        </div>
        <div class="min-w-0 flex-1 text-[12px] font-semibold leading-relaxed text-emerald-800">{{ session('success') }}</div>
        <button type="button" @click="show = false" class="text-emerald-500 transition hover:text-emerald-800">
            <x-icon name="x" class="h-4 w-4" />
        </button>
    </div>
@endif

@if(session('status'))
    <div class="mb-5 flex items-start gap-3 rounded-2xl border border-sky-200 bg-sky-50 px-4 py-3.5">
        <x-icon name="info" class="mt-0.5 h-5 w-5 shrink-0 text-sky-600" />
        <div class="text-[12px] font-semibold leading-relaxed text-sky-800">{{ session('status') }}</div>
    </div>
@endif

@if($errors->any() && !isset($inlineErrors))
    <div class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5">
        <div class="flex items-start gap-3">
            <x-icon name="alert-circle" class="mt-0.5 h-5 w-5 shrink-0 text-rose-600" />
            <div>
                <div class="text-[12px] font-bold text-rose-800">Periksa kembali data yang Anda masukkan.</div>
                <ul class="mt-1.5 space-y-1 text-[11.5px] leading-relaxed text-rose-700">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif

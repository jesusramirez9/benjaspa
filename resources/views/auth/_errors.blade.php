@if ($errors->any())
    <div class="flex flex-col gap-1 rounded-[10px] bg-benya-err-bg px-[14px] py-2.5 text-[14px] text-benya-err" role="alert">
        @foreach ($errors->all() as $error)
            <span>{{ $error }}.</span>
        @endforeach
    </div>
@endif

@if (session('status'))
    <div class="rounded-[10px] bg-benya-ok-bg px-[14px] py-2.5 text-[14px] text-benya-ok" role="status">{{ session('status') }}</div>
@endif

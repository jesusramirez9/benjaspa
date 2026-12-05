{{-- Toast: Livewire $this->dispatch('notify', message: '…') · pill cocoa centrado abajo, 2.6 s --}}
<div
    x-data="{ show: false, message: '', timer: null }"
    x-on:notify.window="message = $event.detail.message ?? $event.detail[0]?.message ?? ''; show = true; clearTimeout(timer); timer = setTimeout(() => show = false, 2600)"
    x-show="show"
    x-cloak
    x-transition.opacity
    role="status"
    class="fixed bottom-7 left-1/2 z-50 -translate-x-1/2 rounded-full bg-benya-cocoa px-6 py-3.5 text-[14px] text-white shadow-[0_14px_30px_-10px_rgba(0,0,0,0.4)]"
    x-text="message"
></div>
@if (session('notify'))
    <div x-data x-init="$nextTick(() => $dispatch('notify', { message: @js(session('notify')) }))"></div>
@endif

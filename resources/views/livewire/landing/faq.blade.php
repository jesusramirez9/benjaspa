<section id="faq" class="mx-auto max-w-[900px] px-6 pt-20 pb-10">
    <div class="mb-8 flex flex-col gap-3">
        <x-benya.eyebrow>Preguntas frecuentes</x-benya.eyebrow>
        <h2 class="m-0 font-display text-section font-medium text-benya-cocoa">Antes de tu primera cita</h2>
    </div>
    <div class="flex flex-col border-t border-benya-line-2" x-data="{ open: 0 }">
        @foreach ($faqs as $i => $faq)
            <div class="border-b border-benya-line-2">
                <button type="button" x-on:click="open = open === {{ $i }} ? -1 : {{ $i }}" x-bind:aria-expanded="open === {{ $i }}"
                    class="flex w-full cursor-pointer items-center justify-between gap-4 border-0 bg-transparent py-[22px] text-left text-[17px] font-medium text-benya-cocoa">
                    {{ $faq['q'] }}
                    <span class="text-[22px] font-light text-benya-rose" x-text="open === {{ $i }} ? '−' : '+'">{{ $i === 0 ? '−' : '+' }}</span>
                </button>
                <p x-show="open === {{ $i }}" x-collapse @if ($i !== 0) x-cloak @endif class="m-0 mb-[22px] max-w-[720px] text-[15px] leading-[1.65] text-benya-muted">{{ $faq['a'] }}</p>
            </div>
        @endforeach
    </div>
</section>

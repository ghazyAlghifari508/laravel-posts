<x-layout :title="$title">
    <p>Ini adalah halaman Home</p>
    <div class="flex mt-3">
        @for ($i = 1; $i <= 10; $i++)
            @if ($i % 2 === 0)
                <div class="bg-teal-500 w-8 h-8 p-0 me-1 text-xs grid place-items-center text-white ">
                    {{ $i }}
                </div>
            @endif
        @endfor
    </div>
</x-layout>

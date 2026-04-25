<x-app-layout>
    {{-- We removed the x-slot name="header" block from here to kill that second bar --}}

    <div class="relative min-h-screen">
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/demonslayer.jpg') }}" 
                 class="w-full h-full object-cover opacity-80" 
                 alt="Background">
            <div class="absolute inset-0 bg-gradient-to-b from-[#0a0a0a] via-transparent to-transparent"></div>
        </div>

        <div class="relative z-10 flex items-center justify-center min-h-[80vh]">
            <div class="bg-black/60 backdrop-blur-md border border-red-500/50 p-10 rounded-2xl shadow-2xl text-center">
                <h1 class="text-4xl font-extrabold text-white mb-2 tracking-tight">
                    Hello {{ Auth::user()->name }}
                </h1>
                <p class="text-red-600 font-bold tracking-[0.2em] uppercase text-sm">
                    You're logged in!
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
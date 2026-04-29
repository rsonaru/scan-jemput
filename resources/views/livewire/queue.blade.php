<div>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="text-center max-w-7xl pb-1 pt-1 sm:px-6 lg:px-8 bg-blue-300 rounded-2xl border-2 border-black">
            <h1 class="text-1xl font-bold tracking-tight text-gray-900">ANTRIAN TERBARU</h1>
        </div>
        <div wire:poll class="grid grid-cols-1 md:grid-cols-4">
            @foreach ($pickups as $pickup)
                @if ($pickup['created_at']->diffInMinutes() <= 10)
                    <div
                        class="block text-center m-2 p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">
                        <h5 class="mb-2 text-2xl font-bold tracking-tight text-sky-700 dark:text-white uppercase">
                            {{ $pickup['student_name'] }}</h5>
                        <h1 class="font-bold text-black  dark:text-gray-400">{{ $pickup['class'] }}</h1>
                        <p class="font-normal text-black dark:text-gray-400">{{ $pickup['number_plate'] }}</p>
                    </div>
                @endif
            @endforeach
        </div>
        <div
            class="text-center max-w-7xl pb-1 pt-1 mt-2 sm:px-6 lg:px-8 bg-yellow-300 rounded-2xl border-2 border-black">
            <h1 class="text-1xl font-bold tracking-tight text-gray-900">ANTRIAN TERLAMBAT (> 10 Menit)</h1>
        </div>
        <div wire:poll class="grid grid-cols-1 md:grid-cols-4">
            @foreach ($pickups as $pickup)
                @if ($pickup['created_at']->diffInMinutes() >= 10)
                    <div
                        class="block text-center m-2 p-6 bg-white border border-gray-200 rounded-lg shadow-sm hover:bg-gray-100 dark:bg-gray-800 dark:border-gray-700 dark:hover:bg-gray-700">
                        <h5 class="mb-2 text-2xl font-bold tracking-tight text-sky-700 dark:text-white uppercase">
                            {{ $pickup['student_name'] }}</h5>
                        <h1 class="font-bold text-black  dark:text-gray-400">{{ $pickup['class'] }}</h1>
                        <p class="font-normal text-black dark:text-gray-400">{{ $pickup['number_plate'] }}</p>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</div>

<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between text-center w-full">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Blood Reports') }}
            </h2>
                <a href="/blood/export-pdf" class="bg-blue-500 text-white px-4 py-2 rounded">
                    Export PDF
                </a>
        </div>

    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                     <div class="flex justify-between item-center p-4">
                        <h1>Total Donation Records</h1>
                        @if($totalDonation <= 0)
                            <h1 class="text-red-500">{{ $totalDonation }}</h1>        
                        @else
                            <h1 class="text-blue-500">{{ $totalDonation }}</h1>      
                        @endif               
                    </div>
                    <div class="flex justify-between item-center p-4">
                        <h1>Total Available Blood Bags</h1>
                        <h1>{{ $totalAvailable }}</h1>
                    </div>
                     <div class="flex justify-between item-center p-4">
                        <h1>Total Used Blood Bags</h1>
                        <h1>{{ $totalUsed }}</h1>                         
                    </div>
                     <div class="flex justify-between item-center p-4">
                        <h1>Total Expired Blood Bags</h1>
                        <h1>{{ $totalExpired }}</h1>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

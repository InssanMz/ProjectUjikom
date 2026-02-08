<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 text-center">
                    <h3 class="text-lg font-bold mb-4">Your Attendance QR Code</h3>
                    <div class="flex justify-center mb-4">
                        {!! $qrCode !!}
                    </div>
                    <p class="text-sm text-gray-500">Show this code to your teacher to mark your attendance.</p>
                    <div class="mt-4">
                        <span class="font-bold">Student ID:</span> {{ Auth::user()->student_id_number ?? 'N/A' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

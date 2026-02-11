<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Dashboard</h2>
    </x-slot>

    <div class="p-6">
        <p><strong>Name:</strong> {{ Auth::user()->name }}</p>
        <p><strong>Email:</strong> {{ Auth::user()->email }}</p>

        <a href="{{ route('appointments.index') }}"
           class="mt-4 inline-block bg-blue-500 text-white px-4 py-2 rounded">
            View Appointments
        </a>
    </div>
</x-app-layout>

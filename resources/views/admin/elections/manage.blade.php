<x-app-layout>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manage Election: {{ $election->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6 border-t-4 border-blue-600">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Add a New Position (e.g., President, Senator)</h3>
                
                <form action="{{ route('admin.positions.store', $election->id) }}" method="POST">
                    @csrf
                    <input type="text" name="title" placeholder="Enter position title (e.g., President)" class="w-full md:w-1/2 border rounded px-3 py-2" required>
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 transition">
                        Add Position
                    </button>
                </form>
            </div>

            <livewire:admin-election-results :election="$election" />

            <div class="mt-4">
                <a href="/dashboard" class="...">
                    &larr; Back to Dashboard
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
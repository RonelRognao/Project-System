<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Election: {{ $election->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <ul class="list-disc px-4">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <strong class="font-bold">Action Denied!</strong>
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif

                <form action="{{ route('admin.elections.update', $election->id) }}" method="POST">
                    @csrf
                    @method('PUT') 

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Election Title</label>
                        <input type="text" name="title" value="{{ $election->title }}" class="w-full border-gray-300 rounded shadow-sm focus:ring-blue-500" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-bold mb-2">Description / Instructions</label>
                        <textarea name="description" rows="4" class="w-full border-gray-300 rounded shadow-sm focus:ring-blue-500" required>{{ $election->description }}</textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Start Time</label>
                            <input type="datetime-local" name="start_time" value="{{ \Carbon\Carbon::parse($election->start_time)->format('Y-m-d\TH:i') }}" class="w-full border-gray-300 rounded shadow-sm focus:ring-blue-500" required>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">End Time</label>
                            <input type="datetime-local" name="end_time" value="{{ \Carbon\Carbon::parse($election->end_time)->format('Y-m-d\TH:i') }}" class="w-full border-gray-300 rounded shadow-sm focus:ring-blue-500" required>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Election Status</label>
                        <select name="status" class="w-full border-gray-300 rounded shadow-sm focus:ring-blue-500" required>
                            <option value="upcoming" {{ $election->status === 'upcoming' ? 'selected' : '' }}>Upcoming (Hidden from voting)</option>
                            <option value="active" {{ $election->status === 'active' ? 'selected' : '' }}>Active (Voters can vote now)</option>
                            <option value="completed" {{ $election->status === 'completed' ? 'selected' : '' }}>Completed (Voting is closed)</option>
                        </select>
                    </div>

                    <div class="flex justify-end items-center">
                        <a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-gray-800 mr-6">Cancel</a>
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded shadow hover:bg-blue-700 font-bold">
                            Update Election
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
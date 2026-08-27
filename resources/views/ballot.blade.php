<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Official Ballot: {{ $election->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <p class="mb-6 text-gray-600">{{ $election->description }}</p>

                
                <form action="{{ route('elections.vote', $election->id) }}" method="POST">
                    @csrf 

                    @foreach($election->positions as $position)
                        <div class="mb-8 border-b pb-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $position->title }}</h3>
                            <p class="text-sm text-gray-500 mb-4">Select up to {{ $position->max_selectable }} candidate(s)</p>

                            <div class="space-y-3">
                                @foreach($position->candidates as $candidate)
                                    <label class="flex items-center space-x-3 p-3 border rounded hover:bg-gray-50 cursor-pointer">
                                        <input type="radio" name="votes[{{ $position->id }}]" value="{{ $candidate->id }}" class="text-blue-600 focus:ring-blue-500 h-5 w-5">
                                        <span class="text-gray-800 font-medium">{{ $candidate->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    <div class="mt-6 flex justify-end">
                        <button type="submit" class="bg-green-600 text-white px-6 py-3 rounded shadow-lg font-bold hover:bg-green-700 transition">
                            Submit Official Ballot
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
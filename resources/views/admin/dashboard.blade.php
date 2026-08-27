<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @if(auth()->user()->is_admin)
                {{ __('Administrator Dashboard') }}
            @else
                {{ __('Voter Dashboard') }}
            @endif
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6 shadow-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if(auth()->user()->is_admin)
                
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    
                    <div class="flex justify-between items-center mb-6 border-b pb-4">
                        <h3 class="text-2xl font-bold text-gray-800">Election Management</h3>
                        <div class="flex space-x-3">
                            <a href="{{ route('admin.audit_logs') }}" class="bg-gray-800 text-white px-5 py-2 rounded shadow hover:bg-gray-900 font-bold transition">
                                View Audit Logs
                            </a>
                            <a href="{{ route('admin.elections.create') }}" class="bg-blue-600 text-white px-5 py-2 rounded shadow hover:bg-blue-700 font-bold transition">
                                + Create New Election
                            </a>
                        </div>
                    </div>

                    @if($elections->isEmpty())
                        <p class="text-gray-500">There are no elections in the system yet.</p>
                    @else
                        <div class="space-y-4">
                            @foreach($elections as $election)

                                <div class="border rounded-lg p-5 shadow-sm hover:shadow-md transition bg-white">
                                    
                                    <div class="flex justify-between items-center mb-3">
                                        <h3 class="text-xl font-bold text-gray-900">{{ $election->title }}</h3>
                                        
                                        <div class="flex space-x-2">
                                            <a href="{{ route('admin.elections.manage', $election->id) }}" class="px-4 py-2 bg-blue-100 text-blue-700 rounded hover:bg-blue-200 transition font-bold text-sm border border-blue-200">
                                                Manage
                                            </a>

                                            <a href="{{ route('admin.elections.edit', $election->id) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 transition font-semibold text-sm">
                                                Edit
                                            </a>
                                            
                                            <form action="{{ route('admin.elections.destroy', $election->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this election?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-4 py-2 bg-red-100 text-red-700 rounded hover:bg-red-200 transition font-semibold text-sm">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <span class="inline-block px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-bold uppercase tracking-wide">
                                            {{ $election->status }}
                                        </span>
                                    </div>

                                    <p class="text-gray-600 text-sm">
                                        {{ $election->description }}
                                    </p>

                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>


                <div class="mt-6">
                    <livewire:admin-live-results />
                </div>

            @else
                

                @if(isset($activeElection) && $activeElection)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $activeElection->title }}</h3>
                        <p class="text-gray-600 mb-6">{{ $activeElection->description }}</p>
                        
                        <livewire:voter-ballot :election="$activeElection" />
                    </div>
                @else
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center py-12">
                        <div class="bg-yellow-100 border border-yellow-400 text-yellow-800 px-4 py-3 rounded max-w-lg mx-auto">
                            There are no active elections running right now. Please check back later!
                        </div>
                    </div>
                @endif

            @endif

        </div>
    </div>
</x-app-layout>
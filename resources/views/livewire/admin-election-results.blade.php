<div wire:poll.2s class="space-y-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Live Election Results</h2>
        <span class="flex items-center text-sm text-green-600 font-semibold shadow-sm px-3 py-1 bg-green-50 rounded-full border border-green-200">
            <span class="relative flex h-3 w-3 mr-2">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
              <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
            </span>
            Live Updates Active
        </span>
    </div>

    @foreach($positions as $position)
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
            <h3 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">
                {{ $position->title ?? $position->name }}
            </h3>
            
            <div class="space-y-4">
                @php
                    $totalPositionVotes = $position->candidates->sum('votes_count');
                @endphp

                @foreach($position->candidates as $candidate)
                    @php
                        $percentage = $totalPositionVotes > 0 
                            ? round(($candidate->votes_count / $totalPositionVotes) * 100) 
                            : 0;
                    @endphp

                    <div class="flex items-center justify-between">
                        <div class="w-1/3 flex items-center gap-3">

                            @if($candidate->photo)
                                <img src="{{ asset('storage/' . $candidate->photo) }}" alt="{{ $candidate->name }}" class="w-8 h-8 rounded-full object-cover shadow-sm border border-gray-200">
                            @else
                                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-xs shadow-sm border border-blue-200 uppercase">
                                    {{ Str::substr($candidate->name, 0, 1) }}
                                </div>
                            @endif
                            
                            <span class="font-medium text-gray-800">{{ $candidate->name }}</span>
                        </div>
                        
                        <div class="w-1/2 bg-gray-100 rounded-full h-4 overflow-hidden flex items-center">
                            <div class="bg-blue-600 h-4 rounded-full transition-all duration-500 ease-in-out" 
                                 style="width: {{ $percentage }}%">
                            </div>
                        </div>
                        
                        <div class="w-1/6 flex items-center justify-end gap-3">
                            <span class="text-right font-bold text-lg text-blue-600">
                                {{ $candidate->votes_count }} {{ Str::plural('vote', $candidate->votes_count) }} ({{ $percentage }}%)
                            </span>
                            
                            <form action="{{ route('admin.candidates.destroy', $candidate->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete {{ $candidate->name }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-600 transition" title="Delete {{ $candidate->name }}">
                                    
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 pt-4 border-t border-gray-100">
                <form action="{{ route('admin.candidates.store', $position->id) }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-3" onsubmit="this.querySelector('button[type=submit]').disabled = true; this.querySelector('button[type=submit]').innerText = 'Adding...';">
                    @csrf
                    <input type="text" name="name" class="flex-1 border-gray-300 rounded shadow-sm focus:ring-blue-500 text-sm py-2 px-3" placeholder="New Candidate Name" required>
                    
                    <input type="file" 
                        name="photo" 
                        accept="image/jpeg,image/png,image/jpg"
                        class="text-sm text-gray-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer w-64">
                    
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700 font-bold text-sm whitespace-nowrap transition">
                        + Add Candidate
                    </button>
                </form>
            </div>
            
        </div>
    @endforeach
</div>
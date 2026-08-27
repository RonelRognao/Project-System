<div>
    @if(!$election)
        <div class="max-w-2xl mx-auto mt-10 p-8 text-center bg-white rounded-xl shadow-md border border-gray-200">
            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h2 class="text-2xl font-bold text-gray-800">No Active Election</h2>
            <p class="mt-2 text-gray-600">There is currently no active election available for voting at this time.</p>
        </div>
    @elseif($alreadyVoted)
        <div class="max-w-2xl mx-auto mt-10 p-8 text-center bg-white rounded-xl shadow-md border border-gray-200">
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-6 py-8 rounded-xl shadow-sm">
                <svg class="w-16 h-16 mx-auto text-emerald-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h2 class="text-2xl font-bold mb-2">Ballot Successfully Submitted!</h2>
                <p class="text-emerald-700 text-sm">Thank you for participating. Your votes have been securely recorded for this election.</p>
            </div>
        </div>
    @else
        <form wire:submit="submitBallot" class="max-w-4xl mx-auto space-y-8 pb-12">

            <div class="bg-gradient-to-r from-blue-700 to-indigo-800 rounded-2xl shadow-lg p-8 text-white text-center">
                <span class="bg-blue-500/30 text-blue-100 text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider">Official Ballot</span>
                <h1 class="text-3xl font-extrabold mt-3">{{ $election->name }}</h1>
                <p class="text-blue-100 text-sm mt-2">Please select one candidate for each available position below before submitting your ballot.</p>
            </div>

            <div class="space-y-6">
                @foreach($election->positions as $index => $position)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden transition-all duration-200 hover:shadow-md">
                       
                        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <span class="flex items-center justify-center w-8 h-8 rounded-full bg-blue-600 text-white font-bold text-sm shadow-sm">
                                    {{ $index + 1 }}
                                </span>
                                <h3 class="text-xl font-bold text-gray-900 tracking-tight">{{ $position->title }}</h3>
                            </div>
                            <span class="text-xs font-semibold text-blue-700 bg-blue-50 border border-blue-200 px-3 py-1 rounded-md">Required</span>
                        </div>
                        
                        
                        <div class="p-6 space-y-3">
                            @forelse($position->candidates as $candidate)
                                <label class="relative flex items-center p-4 bg-white border border-gray-200 rounded-xl cursor-pointer hover:border-blue-500 hover:bg-blue-50/40 transition-all duration-150 group">
                                    <input type="radio" 
                                        wire:model="selectedCandidates.{{ $position->id }}" 
                                        value="{{ $candidate->id }}" 
                                        name="position_{{ $position->id }}"
                                        required
                                        class="w-5 h-5 text-blue-600 border-gray-300 focus:ring-blue-500 transition mt-1">
                                    
                                    <div class="ml-4 flex items-center gap-4 w-full">
                                        
                                        @if($candidate->photo)
                                            
                                            <img src="{{ asset('storage/' . $candidate->photo) }}" alt="{{ $candidate->name }}" class="w-10 h-10 rounded-full object-cover border border-gray-300 shadow-sm">
                                        @else
                                            
                                            <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-600 font-bold border border-gray-300 shadow-sm">
                                                {{ substr($candidate->name, 0, 1) }}
                                            </div>
                                        @endif
                                        
                                        <div class="flex-1 flex items-center justify-between">
                                            <span class="font-semibold text-gray-800 text-lg group-hover:text-blue-900">
                                                {{ $candidate->name }}
                                            </span>
                                            <span class="text-xs text-gray-400 group-hover:text-blue-600 font-medium">Select</span>
                                        </div>
                                    </div>
                                </label>
                            @empty
                                <p class="text-sm text-gray-500 italic py-2">No candidates nominated for this position yet.</p>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>

            
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-xs sm:text-sm text-gray-500 text-center sm:text-left">
                    <span class="font-medium text-gray-700">Notice:</span> Please verify your selections carefully. Votes cannot be modified once submitted.
                </div>
                <button 
                    type="submit" 
                    wire:loading.attr="disabled"
                    wire:target="submitBallot"
                    class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-md hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-150"
                >
                    <span wire:loading.remove wire:target="submitBallot">
                        Submit Official Ballot
                    </span>
                    <span wire:loading wire:target="submitBallot" class="flex items-center">
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Securing & Submitting...
                    </span>
                </button>
            </div>
        </form>
    @endif
</div>
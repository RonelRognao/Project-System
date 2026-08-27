<div>
    @if(!$election)
        <div class="p-6 text-center bg-white rounded shadow-sm border border-gray-200">
            <h2 class="text-xl font-bold text-gray-700">No Active Election</h2>
            <p class="mt-2 text-gray-500">There is currently no active election available for voting.</p>
        </div>
    @elseif($alreadyVoted)
        <div class="p-8 text-center bg-green-50 rounded shadow-sm border border-green-200">
            <h2 class="text-2xl font-bold text-green-700 mb-2">Thank You For Voting!</h2>
            <p class="text-green-600">Your ballot has been successfully submitted. You cannot vote again in this election.</p>
        </div>
    @else
        <!-- The Ballot Form -->
        <form wire:submit="submitBallot" class="space-y-6">
            <div class="p-6 bg-white rounded shadow-sm border border-gray-200">
                <h2 class="pb-3 mb-6 text-2xl font-bold text-center text-gray-800 border-b">
                    {{ $election->name }} - Official Ballot
                </h2>

                @foreach($election->positions as $position)
                    <div class="p-5 mb-6 bg-gray-50 border rounded-lg">
                        <h3 class="mb-4 text-lg font-bold text-gray-700">{{ $position->name }}</h3>
                        
                        <div class="space-y-3">
                            @foreach($position->candidates as $candidate)
                                <label class="flex items-center p-4 bg-white border rounded shadow-sm cursor-pointer hover:bg-blue-50 transition-colors">
                                    <input type="radio" 
                                           wire:model="selectedCandidates.{{ $position->id }}" 
                                           value="{{ $candidate->id }}" 
                                           name="position_{{ $position->id }}"
                                           required
                                           class="w-5 h-5 text-blue-600 border-gray-300 focus:ring-blue-500">
                                    <span class="ml-4 font-semibold text-gray-800">
                                        {{ $candidate->name }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex justify-end mt-6">
                <button type="submit" class="px-8 py-3 text-white bg-blue-600 rounded-lg shadow hover:bg-blue-700 font-bold text-lg transition-colors">
                    Submit Ballot
                </button>
            </div>
        </form>
    @endif
</div>
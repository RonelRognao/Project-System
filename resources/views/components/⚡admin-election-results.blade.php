<?php

use Livewire\Component;

new class extends Component
{
    
};
?>

<div wire:poll.5s class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mt-6">
    
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-xl font-bold text-gray-800">Live Election Results</h3>
        <span class="flex items-center text-sm text-green-600 font-semibold">
            <span class="relative flex h-3 w-3 mr-2">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
              <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
            </span>
            Live Updates Active
        </span>
    </div>

    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-100 text-gray-700 uppercase text-sm leading-normal border-b border-gray-200">
                <th class="py-3 px-6">Candidate Name</th>
                <th class="py-3 px-6 text-center">Total Votes</th>
            </tr>
        </thead>
        <tbody class="text-gray-600 text-sm font-light">
            @forelse($candidates as $candidate)
                <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                    <td class="py-3 px-6 font-bold text-gray-800">
                        {{ $candidate->name }}
                    </td>
                    <td class="py-3 px-6 text-center font-bold text-blue-600 text-lg">
                        {{ $candidate->votes_count }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" class="py-6 text-center text-gray-500 italic">
                        No candidates found for this election yet.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
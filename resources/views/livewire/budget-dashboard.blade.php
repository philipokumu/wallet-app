<div class="max-w-7xl mx-auto sm:px-6 lg:px-8 flex flex-col gap-6 py-6">
    <div class="p-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg flex flex-col gap-y-3">
        <div class="text-gray-900 dark:text-gray-100 bg-gray-50 border-b border-gray-200">
            Envelope Budgeting Dashboard
        </div>

        {{-- Income Summary --}}
        <div class="w-full flex justify-between">
            <div>
                <h3 class="text-gray-900"> Total Income </h3>
                <p class="font-semibold text-4xl"> ${{ number_format($incomeAmount, 2) }} </p>
            </div>
            <div class="flex items-center">
                <input type="number" name="addIncome" wire:model="addIncome" class="border-2 border-gray-200 focus:outline-none rounded-xl p-2" placeholder="0.00">
                <button class="bg-blue-500 text-white rounded-xl p-2 ml-2 cursor-pointer" wire:click="addIncomeTransaction"> Add Income </button>
            </div>
        </div>
    </div>

    <div class="p-6 bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg flex flex-col gap-y-3">
        <div class="text-gray-900 dark:text-gray-100 bg-gray-50 border-b border-gray-200 font-semibold">
            My Envelopes
        </div>

        {{-- Envelopes List --}}
        <div class="w-full flex flex-col gap-y-4">
            {{-- Envelope Item --}}
            @foreach($envelopes as $envelope)
                <livewire:envelope-card :envelope="$envelope" :key="$envelope->id" :income="$income" />
            @endforeach
        </div>
    </div>
</div>
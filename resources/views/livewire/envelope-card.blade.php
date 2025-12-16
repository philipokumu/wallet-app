<div class="flex justify-between items-center border-b border-gray-200 pb-2">
    <div>
        <h4 class="text-gray-900 font-semibold"> {{ $envelope->name }} </h4>
        <p class="text-gray-600"> Remaining Budget: ${{ $envelope->budget }} | last spent: ${{ $lastExpense }} </p>
    </div>
    <div class="flex gap-x-2">
        <div class="flex gap-1">
            <input wire:model="addToEnvelope" name="AddToEnvelope" type="number" class="w-20 border-2 border-gray-200 focus:outline-none rounded-xl p-2" placeholder="0.00">
            <button class="bg-green-500 text-white rounded-xl p-2 cursor-pointer" wire:click="addToEnvelopeTransaction"> Add to envelope </button>
        </div>
        <div class="flex gap-1">
            <input wire:model="deductExpense" name="DeductExpense" type="number" class="w-20 border-2 border-gray-200 focus:outline-none rounded-xl p-2" placeholder="0.00">
            <button class="bg-red-500 text-white rounded-xl p-2 cursor-pointer" wire:click="deductExpenseTransaction"> Deduct Expense </button>
        </div>
    </div>
</div>
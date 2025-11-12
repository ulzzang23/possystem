<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">Edit Transaction</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-4 rounded-md bg-red-50 dark:bg-red-900/20 px-4 py-3 text-red-800 dark:text-red-200">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="monterey-panel p-6">
                <form method="post" action="{{ route('admin.transactions.update', $transaction) }}" class="space-y-5">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Date</label>
                            <input class="mt-1 monterey-input" type="date" name="date" value="{{ old('date', optional($transaction->date)->format('Y-m-d')) }}" required />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Reference</label>
                            <input class="mt-1 monterey-input" type="text" name="reference" value="{{ old('reference') }}" placeholder="Optional ref #" />
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Cash</label>
                            <select name="cash_id" class="mt-1 monterey-input" required>
                                <option value="">— Select cash —</option>
                                @foreach($cashes as $c)
                                    <option value="{{ $c->id }}" @selected(old('cash_id', $transaction->cash_id)==$c->id)>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Category</label>
                            <select name="transaction_category_id" class="mt-1 monterey-input" required>
                                <option value="">— Select category —</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" @selected(old('transaction_category_id', $transaction->transaction_category_id)==$cat->id)>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Name</label>
                        <input class="mt-1 monterey-input" type="text" name="name" value="{{ old('name', $transaction->name) }}" required />
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Amount</label>
                            <input class="mt-1 monterey-input" type="number" step="0.01" name="amount" value="{{ old('amount', $transaction->amount) }}" required />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Image (optional)</label>
                            <input class="mt-1 monterey-input" type="text" name="image" value="{{ old('image', $transaction->image) }}" placeholder="data:image/... or https://..." />
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Description</label>
                        <textarea class="mt-1 monterey-input" name="description" rows="3">{{ old('description', $transaction->description) }}</textarea>
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-3">
                        <a href="{{ route('admin.transactions.index') }}" class="inline-flex items-center rounded-md border border-gray-300 dark:border-gray-700 px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800">Cancel</a>
                        <button type="submit" class="monterey-btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

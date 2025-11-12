<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">Edit Stock Opname</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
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
                <form method="post" action="{{ route('admin.stock-opname.update', $opname) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Date</label>
                            <input type="date" name="opname_date" value="{{ old('opname_date', optional($opname->opname_date)->format('Y-m-d')) }}" required class="mt-1 monterey-input" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Image (optional)</label>
                            <input type="text" name="image" value="{{ old('image', $opname->image) }}" placeholder="data:image/... or https://..." class="mt-1 monterey-input" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Description</label>
                        <textarea name="description" rows="2" class="mt-1 monterey-input">{{ old('description', $opname->description) }}</textarea>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <div class="text-sm font-semibold text-gray-800 dark:text-gray-100">Items</div>
                            <button type="button" onclick="addRow()" class="monterey-btn-primary">Add Row</button>
                        </div>
                        <div class="monterey-panel p-0">
                            <table class="min-w-full">
                                <thead class="bg-white/40 dark:bg-slate-900/20">
                                    <tr>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300">Product</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300">System</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300">Physical</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300">Diff</th>
                                        <th class="px-3 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-300">Note</th>
                                        <th class="px-3 py-2"></th>
                                    </tr>
                                </thead>
                                <tbody id="rows" class="divide-y divide-white/10 dark:divide-white/10">
                                    @foreach($opname->details as $i => $d)
                                    <tr>
                                        <td class="px-3 py-2">
                                            <select name="details[{{ $i }}][product_id]" class="w-full monterey-input" required>
                                                <option value="">— Select product —</option>
                                                @foreach($products as $p)
                                                    <option value="{{ $p->id }}" @selected($p->id==$d->product_id)>{{ $p->name }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td class="px-3 py-2"><input type="number" step="0.01" name="details[{{ $i }}][system_stock]" value="{{ $d->system_stock }}" class="sys w-full monterey-input" required /></td>
                                        <td class="px-3 py-2"><input type="number" step="0.01" name="details[{{ $i }}][physical_stock]" value="{{ $d->physical_stock }}" class="phy w-full monterey-input" required oninput="recalc(this)" /></td>
                                        <td class="px-3 py-2"><span class="diff text-sm">{{ number_format((float)($d->physical_stock - $d->system_stock),2) }}</span></td>
                                        <td class="px-3 py-2"><input type="text" name="details[{{ $i }}][description_detail]" value="{{ $d->description_detail }}" class="w-full monterey-input" /></td>
                                        <td class="px-3 py-2 text-right"><button type="button" onclick="removeRow(this)" class="text-red-600 hover:underline">Remove</button></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-3">
                        <a href="{{ route('admin.stock-opname.index') }}" class="inline-flex items-center rounded-md border border-gray-300 dark:border-gray-700 px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800">Cancel</a>
                        <button type="submit" class="monterey-btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const PRODUCTS = @json($products);
        function addRow() {
            const tbody = document.getElementById('rows');
            const idx = tbody.children.length;
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class=\"px-3 py-2\">
                    <select name=\"details[${idx}][product_id]\" class=\"w-full monterey-input\" required>
                        <option value=\"\">— Select product —</option>
                        ${PRODUCTS.map(p=>`<option value=\"${p.id}\">${p.name}</option>`).join('')}
                    </select>
                </td>
                <td class=\"px-3 py-2\"><input type=\"number\" step=\"0.01\" name=\"details[${idx}][system_stock]\" value=\"0\" class=\"sys w-full monterey-input\" required /></td>
                <td class=\"px-3 py-2\"><input type=\"number\" step=\"0.01\" name=\"details[${idx}][physical_stock]\" value=\"0\" class=\"phy w-full monterey-input\" required oninput=\"recalc(this)\" /></td>
                <td class=\"px-3 py-2\"><span class=\"diff text-sm\">0.00</span></td>
                <td class=\"px-3 py-2\"><input type=\"text\" name=\"details[${idx}][description_detail]\" value=\"\" class=\"w-full monterey-input\" /></td>
                <td class=\"px-3 py-2 text-right\"><button type=\"button\" onclick=\"removeRow(this)\" class=\"text-red-600 hover:underline\">Remove</button></td>
            `;
            tbody.appendChild(tr);
        }
        function removeRow(btn) { btn.closest('tr').remove(); }
        function recalc(input) {
            const tr = input.closest('tr');
            const sys = parseFloat(tr.querySelector('.sys').value||'0');
            const phy = parseFloat(tr.querySelector('.phy').value||'0');
            tr.querySelector('.diff').textContent = (phy - sys).toFixed(2);
        }
    </script>
</x-app-layout>

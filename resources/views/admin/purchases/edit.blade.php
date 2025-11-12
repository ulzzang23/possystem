<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">Edit Purchase</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-4 rounded-md bg-red-50 dark:bg-red-900/20 px-4 py-3 text-red-800 dark:text-red-200">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="post" action="{{ route('admin.purchases.update', $purchase) }}" id="poForm">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                    <div class="lg:col-span-2 space-y-4">
                        <div class="monterey-panel p-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Supplier</label>
                                    <select name="supplier_id" class="mt-1 monterey-input" required>
                                        <option value="">— Select supplier —</option>
                                        @foreach($suppliers as $s)
                                            <option value="{{ $s->id }}" @selected(old('supplier_id', $purchase->supplier_id)==$s->id)>{{ $s->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Payment Type</label>
                                    @php($tp = old('type_payment', $purchase->type_payment))
                                    <select name="type_payment" class="mt-1 monterey-input">
                                        <option value="cash" @selected($tp==='cash')>Cash</option>
                                        <option value="transfer" @selected($tp==='transfer')>Transfer</option>
                                        <option value="card" @selected($tp==='card')>Card</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Purchase Date</label>
                                    <input type="datetime-local" name="purchase_date" value="{{ old('purchase_date', optional($purchase->purchase_date)->format('Y-m-d\\TH:i')) }}" class="mt-1 monterey-input" />
                                </div>
                            </div>
                        </div>

                        <div class="monterey-panel p-4">
                            <div class="mb-3 flex items-center gap-2">
                                <input id="productSearch" type="text" placeholder="Search product name" class="w-full monterey-input" />
                                <button type="button" id="addSelected" class="monterey-btn-primary">Add</button>
                            </div>
                            <div class="max-h-64 overflow-auto border rounded-md border-gray-200 dark:border-gray-700">
                                <table class="min-w-full text-sm">
                                    <thead class="bg-white/40 dark:bg-slate-900/20">
                                        <tr>
                                            <th class="px-3 py-2 text-left text-gray-600 dark:text-gray-300">Product</th>
                                            <th class="px-3 py-2 text-left text-gray-600 dark:text-gray-300">Price</th>
                                            <th class="px-3 py-2"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="productList" class="divide-y divide-white/10 dark:divide-white/10">
                                        @foreach($products as $p)
                                            <tr data-name="{{ \Illuminate\Support\Str::lower($p->name) }}">
                                                <td class="px-3 py-2 text-gray-900 dark:text-gray-100">
                                                    <label class="inline-flex gap-2 items-center">
                                                        <input type="checkbox" class="prod-check" value='@json(["id"=>$p->id, "name"=>$p->name, "price"=>(float)($p->purchase_price ?? $p->price ?? 0)])' />
                                                        <span>{{ $p->name }}</span>
                                                    </label>
                                                </td>
                                                <td class="px-3 py-2 text-gray-700 dark:text-gray-200">{{ number_format((float)($p->purchase_price ?? $p->price ?? 0),2) }}</td>
                                                <td class="px-3 py-2 text-right"></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="monterey-panel p-4">
                            <h3 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">Items</h3>
                            <div class="overflow-auto">
                                <table class="min-w-full text-sm">
                                    <thead class="bg-white/40 dark:bg-slate-900/20">
                                        <tr>
                                            <th class="px-3 py-2 text-left">Product</th>
                                            <th class="px-3 py-2 text-right">Purchase Price</th>
                                            <th class="px-3 py-2 text-right">Qty</th>
                                            <th class="px-3 py-2 text-right">Total</th>
                                            <th class="px-3 py-2"></th>
                                        </tr>
                                    </thead>
                                    <tbody id="cartBody" class="divide-y divide-white/10 dark:divide-white/10"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-1 space-y-4">
                        <div class="monterey-panel p-4 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600 dark:text-gray-300">Total Cost</span>
                                <span id="grand_total" class="font-bold text-gray-900 dark:text-gray-100">0.00</span>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Status</label>
                                @php($st = old('status', $purchase->status))
                                <select name="status" class="mt-1 monterey-input">
                                    <option value="paid" @selected($st==='paid')>Paid</option>
                                    <option value="unpaid" @selected($st==='unpaid')>Unpaid</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Note</label>
                                <textarea name="description" rows="3" class="mt-1 monterey-input">{{ old('description', $purchase->description) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Attachment (base64 or URL)</label>
                                <input type="text" name="image" value="{{ old('image', $purchase->image) }}" class="mt-1 monterey-input" />
                            </div>
                            <button type="submit" class="w-full monterey-btn-primary justify-center">Update Purchase</button>
                        </div>
                    </div>
                </div>

                <template id="rowTemplate">
                    <tr>
                        <td class="px-3 py-2 text-gray-900 dark:text-gray-100"><span class="row-name"></span>
                            <input type="hidden" name="items[IDX][product_id]" class="row-product" />
                        </td>
                        <td class="px-3 py-2 text-right">
                            <input type="number" step="0.01" name="items[IDX][purchase_price]" class="price-input monterey-input w-28 text-right" />
                        </td>
                        <td class="px-3 py-2 text-right">
                            <input type="number" step="0.01" name="items[IDX][quantity]" class="qty-input monterey-input w-24 text-right" />
                        </td>
                        <td class="px-3 py-2 text-right"><span class="row-total">0.00</span></td>
                        <td class="px-3 py-2 text-right"><button type="button" class="remove-row text-red-600 hover:underline">Remove</button></td>
                    </tr>
                </template>
            </form>
        </div>
    </div>

    <script>
        const productSearch = document.getElementById('productSearch');
        const productList = document.getElementById('productList');
        const addSelected = document.getElementById('addSelected');
        const cartBody = document.getElementById('cartBody');
        const rowTemplate = document.getElementById('rowTemplate');
        const totalEl = document.getElementById('grand_total');

        productSearch.addEventListener('input', () => {
            const v = productSearch.value.trim().toLowerCase();
            [...productList.querySelectorAll('tr')].forEach(tr => {
                const name = tr.dataset.name || '';
                tr.style.display = name.includes(v) ? '' : 'none';
            });
        });

        let idx = 0;
        addSelected.addEventListener('click', () => {
            const checks = [...document.querySelectorAll('.prod-check:checked')];
            checks.forEach(chk => {
                const data = JSON.parse(chk.value);
                addRow(data.id, data.name, data.price);
                chk.checked = false;
            });
            calcTotals();
        });

        function addRow(id, name, price) {
            const tpl = rowTemplate.content.cloneNode(true);
            const tr = tpl.querySelector('tr');
            tr.querySelector('.row-name').textContent = name;
            const prod = tr.querySelector('.row-product');
            const priceInput = tr.querySelector('.price-input');
            const qtyInput = tr.querySelector('.qty-input');
            const totalSpan = tr.querySelector('.row-total');
            const removeBtn = tr.querySelector('.remove-row');

            prod.name = prod.name.replace('IDX', idx);
            priceInput.name = priceInput.name.replace('IDX', idx);
            qtyInput.name = qtyInput.name.replace('IDX', idx);
            prod.value = id;
            priceInput.value = Number(price).toFixed(2);
            qtyInput.value = '1.00';
            
            function recalcRow(){
                const p = parseFloat(priceInput.value||0);
                const q = parseFloat(qtyInput.value||0);
                totalSpan.textContent = (p*q).toFixed(2);
                calcTotals();
            }

            priceInput.addEventListener('input', recalcRow);
            qtyInput.addEventListener('input', recalcRow);
            removeBtn.addEventListener('click', ()=>{ tr.remove(); calcTotals(); });

            cartBody.appendChild(tr);
            idx++;
            recalcRow();
        }

        // preload
        @foreach($purchase->items as $it)
            addRow({{ $it->product_id }}, @json($it->product?->name ?? ('#'.$it->product_id)), {{ (float)$it->purchase_price }});
            setTimeout(()=>{
                const tr = cartBody.querySelectorAll('tr')[cartBody.querySelectorAll('tr').length-1];
                tr.querySelector('.qty-input').value = '{{ (float)$it->quantity }}';
                tr.querySelector('.price-input').dispatchEvent(new Event('input'));
            }, 0);
        @endforeach

        function calcTotals(){
            let total = 0;
            cartBody.querySelectorAll('tr').forEach(tr=>{
                const rowTotal = parseFloat(tr.querySelector('.row-total').textContent || 0);
                total += rowTotal;
            });
            totalEl.textContent = total.toFixed(2);
        }

        setTimeout(calcTotals, 0);
    </script>
</x-app-layout>

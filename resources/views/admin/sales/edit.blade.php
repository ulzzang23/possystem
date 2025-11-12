<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">Edit Sale (POS)</h2>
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

            <form method="post" action="{{ route('admin.sales.update', $sale) }}" id="posForm">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                    <div class="lg:col-span-2 space-y-4">
                        <div class="monterey-panel p-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Customer</label>
                                    <select name="customer_id" class="mt-1 monterey-input">
                                        <option value="">Walk-in</option>
                                        @foreach($customers as $c)
                                            <option value="{{ $c->id }}" @selected(old('customer_id', $sale->customer_id)==$c->id)>{{ $c->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Payment Type</label>
                                    <select name="type_payment" class="mt-1 monterey-input">
                                        @php($tp = old('type_payment', $sale->type_payment))
                                        <option value="cash" @selected($tp==='cash')>Cash</option>
                                        <option value="transfer" @selected($tp==='transfer')>Transfer</option>
                                        <option value="card" @selected($tp==='card')>Card</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Order Date</label>
                                    <input type="datetime-local" name="order_date" value="{{ old('order_date', optional($sale->order_date)->format('Y-m-d\\TH:i')) }}" class="mt-1 monterey-input" />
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
                                                        <input type="checkbox" class="prod-check" value='@json(["id"=>$p->id, "name"=>$p->name, "price"=>(float)($p->price ?? 0)])' />
                                                        <span>{{ $p->name }}</span>
                                                    </label>
                                                </td>
                                                <td class="px-3 py-2 text-gray-700 dark:text-gray-200">{{ number_format((float)($p->price ?? 0),2) }}</td>
                                                <td class="px-3 py-2 text-right"></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="monterey-panel p-4">
                            <h3 class="font-semibold text-gray-900 dark:text-gray-100 mb-2">Cart</h3>
                            <div class="overflow-auto">
                                <table class="min-w-full text-sm">
                                    <thead class="bg-white/40 dark:bg-slate-900/20">
                                        <tr>
                                            <th class="px-3 py-2 text-left">Product</th>
                                            <th class="px-3 py-2 text-right">Price</th>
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
                                <span class="text-gray-600 dark:text-gray-300">Subtotal</span>
                                <span id="subtotal" class="font-semibold text-gray-900 dark:text-gray-100">0.00</span>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Percent Discount (%)</label>
                                <input type="number" step="0.01" name="percent_discount" id="percent_discount" value="{{ old('percent_discount', $sale->percent_discount) }}" class="mt-1 monterey-input" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Amount Discount</label>
                                <input type="number" step="0.01" name="amount_discount" id="amount_discount" value="{{ old('amount_discount', $sale->amount_discount) }}" class="mt-1 monterey-input" />
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600 dark:text-gray-300">Total</span>
                                <span id="grand_total" class="font-bold text-gray-900 dark:text-gray-100">0.00</span>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Paid</label>
                                <input type="number" step="0.01" name="input_payment" id="input_payment" value="{{ old('input_payment', $sale->input_payment) }}" class="mt-1 monterey-input" />
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600 dark:text-gray-300">Change</span>
                                <span id="change" class="font-semibold text-gray-900 dark:text-gray-100">0.00</span>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Note</label>
                                <textarea name="description" rows="3" class="mt-1 monterey-input">{{ old('description', $sale->description) }}</textarea>
                            </div>
                            <button type="submit" class="w-full monterey-btn-primary justify-center">Update Sale</button>
                        </div>
                    </div>
                </div>

                <template id="rowTemplate">
                    <tr>
                        <td class="px-3 py-2 text-gray-900 dark:text-gray-100"><span class="row-name"></span>
                            <input type="hidden" name="items[IDX][product_id]" class="row-product" />
                        </td>
                        <td class="px-3 py-2 text-right">
                            <input type="number" step="0.01" name="items[IDX][order_price]" class="price-input w-28 text-right rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100" />
                        </td>
                        <td class="px-3 py-2 text-right">
                            <input type="number" step="0.01" name="items[IDX][quantity]" class="qty-input w-24 text-right rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100" />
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
        const subtotalEl = document.getElementById('subtotal');
        const totalEl = document.getElementById('grand_total');
        const changeEl = document.getElementById('change');
        const percentInput = document.getElementById('percent_discount');
        const amountInput = document.getElementById('amount_discount');
        const paidInput = document.getElementById('input_payment');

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

        // preload existing items
        @foreach($sale->items as $it)
            addRow({{ $it->product_id }}, @json($it->product?->name ?? ('#'.$it->product_id)), {{ (float)$it->order_price }});
            // set qty and recalc after row appended (defer with timeout)
            setTimeout(()=>{
                const tr = cartBody.querySelectorAll('tr')[cartBody.querySelectorAll('tr').length-1];
                tr.querySelector('.qty-input').value = '{{ (float)$it->quantity }}';
                tr.querySelector('.price-input').dispatchEvent(new Event('input'));
            }, 0);
        @endforeach

        function calcTotals(){
            let subtotal = 0;
            cartBody.querySelectorAll('tr').forEach(tr=>{
                const total = parseFloat(tr.querySelector('.row-total').textContent || 0);
                subtotal += total;
            });
            subtotalEl.textContent = subtotal.toFixed(2);
            const percent = parseFloat(percentInput.value||0);
            const amount = parseFloat(amountInput.value||0);
            const percentValue = percent>0 ? (subtotal*(percent/100)) : 0;
            const grand = Math.max(0, subtotal - percentValue - amount);
            totalEl.textContent = grand.toFixed(2);
            const paid = parseFloat(paidInput.value||0);
            changeEl.textContent = Math.max(0, paid - grand).toFixed(2);
        }

        percentInput.addEventListener('input', calcTotals);
        amountInput.addEventListener('input', calcTotals);
        paidInput.addEventListener('input', calcTotals);

        // initial calc
        setTimeout(calcTotals, 0);
    </script>
</x-app-layout>

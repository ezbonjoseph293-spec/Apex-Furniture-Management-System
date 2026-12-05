
@extends('layouts.sales')

@section('title', 'Edit Order')

@section('content')
<div class="page-heading">
    <div>
        <h1>Edit Order: {{ $order->order_number }}</h1>
        <p>Update the details and items of this pending order.</p>
    </div>

    <a href="{{ route('sales.orders.show', $order) }}" class="btn btn-secondary">
        Back to Order
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-error">
        <strong>Please correct the following errors:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('sales.orders.update', $order) }}" method="POST" id="orderForm">
    @csrf
    @method('PUT')

    <div class="card">
        <h2>Order Information</h2>

        <div class="form-grid">
            <div class="form-group">
                <label for="client_id">Client *</label>
                <select name="client_id" id="client_id" required>
                    <option value="">Select a client</option>

                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}"
                            {{ old('client_id', $order->client_id) == $client->id ? 'selected' : '' }}>
                            {{ $client->client_number }} —
                            {{ $client->company_name ?: $client->contact_person }}
                            ({{ $client->user->name }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="order_date">Order Date *</label>
                <input type="date"
                    name="order_date"
                    id="order_date"
                    value="{{ old('order_date', $order->order_date->format('Y-m-d')) }}"
                    required>
            </div>

            <div class="form-group">
                <label for="required_delivery_date">Required Delivery Date *</label>
                <input type="date"
                    name="required_delivery_date"
                    id="required_delivery_date"
                    value="{{ old('required_delivery_date', $order->required_delivery_date->format('Y-m-d')) }}"
                    required>
            </div>
        </div>

        <div class="form-group">
            <label for="notes">Order Notes</label>
            <textarea name="notes"
                id="notes"
                rows="3"
                placeholder="Additional instructions or client requirements...">{{ old('notes', $order->notes) }}</textarea>
        </div>

        <div class="form-group">
            <label for="reason">Reason for Revision *</label>

            <textarea name="reason"
                id="reason"
                rows="3"
                maxlength="2000"
                placeholder="Explain why this order is being revised..."
                required>{{ old('reason') }}</textarea>
        </div>


    </div>

    <div class="card">
        <div class="section-heading">
            <div>
                <h2>Order Items</h2>
                <p>Update existing items or add new products.</p>
            </div>

            <button type="button" class="btn btn-secondary" id="addItem">
                + Add Item
            </button>
        </div>

        <div id="itemsContainer"></div>

        <div class="order-total">
            <span>Updated Order Total</span>
            <strong id="grandTotal">UGX 0.00</strong>
        </div>
    </div>

    <div class="form-actions">
        <a href="{{ route('sales.orders.show', $order) }}" class="btn btn-secondary">
            Cancel
        </a>

        <button type="submit" class="btn btn-primary">
            Save Changes
        </button>
    </div>
</form>

<style>
    .card {
        margin-bottom: 24px;
        padding: 24px;
    }

    .card h2 {
        margin: 0 0 20px;
        font-size: 19px;
    }

    .card p {
        color: #718096;
        margin: 5px 0 0;
        font-size: 13px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 18px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        margin-bottom: 7px;
        font-weight: 600;
        font-size: 14px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 11px 12px;
        border: 1px solid #d7dee8;
        border-radius: 6px;
        font: inherit;
        background: #fff;
    }

    .form-group textarea {
        resize: vertical;
    }

    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .section-heading h2 {
        margin-bottom: 0;
    }

    .order-item {
        border: 1px solid #e1e7ef;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 18px;
        background: #fbfcfe;
    }

    .item-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }

    .item-heading h3 {
        margin: 0;
        font-size: 15px;
    }

    .remove-item {
        border: 0;
        background: #fff0f0;
        color: #b42318;
        padding: 7px 12px;
        border-radius: 5px;
        cursor: pointer;
    }

    .item-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0 20px;
    }

    .item-subtotal {
        text-align: right;
        font-weight: 700;
        color: #26364a;
        margin-top: 5px;
    }

    .order-total {
        border-top: 1px solid #e1e7ef;
        padding-top: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: 600;
    }

    .order-total strong {
        font-size: 21px;
        color: #a67c32;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-bottom: 25px;
    }

    @media (max-width: 650px) {
        .form-grid,
        .item-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .section-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .card {
            padding: 17px;
        }
    }
</style>

<script>
    const productLines = {{ Illuminate\Support\Js::from(
        $productLines->map(fn ($line) => [
            'id' => $line->id,
            'name' => $line->category->name . ' — ' . $line->name,
        ])->values()
    ) }};

    const existingItems = {{ Illuminate\Support\Js::from(
        $order->items->map(fn ($item) => [
            'product_line_id' => $item->product_line_id,
            'item_description' => $item->item_description,
            'specifications' => $item->specifications,
            'quantity' => $item->quantity,
            'unit_price' => $item->unit_price,
        ])->values()
    ) }};

    const oldItems = {{ Illuminate\Support\Js::from(old('items', [])) }};

    const initialItems = oldItems && oldItems.length
        ? oldItems
        : existingItems;

    const container = document.getElementById('itemsContainer');
    const addButton = document.getElementById('addItem');
    const grandTotal = document.getElementById('grandTotal');

    let itemIndex = 0;

    function formatCurrency(amount) {
        return 'UGX ' + amount.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function addItem(data = {}) {
        const index = itemIndex++;

        const item = document.createElement('div');
        item.className = 'order-item';

        const options = productLines.map(line =>
            `<option value="${line.id}" ${String(line.id) === String(data.product_line_id || '') ? 'selected' : ''}>
                ${line.name}
            </option>`
        ).join('');

        item.innerHTML = `
            <div class="item-heading">
                <h3>Order Item</h3>
                <button type="button" class="remove-item">Remove</button>
            </div>

            <div class="item-grid">
                <div class="form-group">
                    <label>Product Line *</label>
                    <select name="items[${index}][product_line_id]" required>
                        <option value="">Select product line</option>
                        ${options}
                    </select>
                </div>

                <div class="form-group">
                    <label>Item Description *</label>
                    <input type="text"
                        name="items[${index}][item_description]"
                        value="${escapeHtml(data.item_description || '')}"
                        placeholder="e.g. Executive office desk"
                        required>
                </div>

                <div class="form-group">
                    <label>Quantity *</label>
                    <input type="number"
                        name="items[${index}][quantity]"
                        class="quantity"
                        min="1"
                        step="1"
                        value="${data.quantity || 1}"
                        required>
                </div>

                <div class="form-group">
                    <label>Unit Price (UGX) *</label>
                    <input type="number"
                        name="items[${index}][unit_price]"
                        class="unit-price"
                        min="0"
                        step="0.01"
                        value="${data.unit_price || ''}"
                        placeholder="Enter unit price"
                        required>
                </div>
            </div>

            <div class="form-group">
                <label>Custom Specifications</label>
                <textarea name="items[${index}][specifications]"
                    rows="3"
                    placeholder="Dimensions, materials, colour, finish and other specifications...">${escapeHtml(data.specifications || '')}</textarea>
            </div>

            <div class="item-subtotal">
                Item Total: <span class="subtotal">UGX 0.00</span>
            </div>
        `;

        container.appendChild(item);

        item.querySelector('.remove-item').addEventListener('click', () => {
            item.remove();
            calculateTotal();
        });

        item.querySelectorAll('.quantity, .unit-price').forEach(input => {
            input.addEventListener('input', calculateTotal);
        });

        calculateTotal();
    }

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[character]);
    }

    function calculateTotal() {
        let total = 0;

        container.querySelectorAll('.order-item').forEach(item => {
            const quantity = Number(item.querySelector('.quantity').value) || 0;
            const price = Number(item.querySelector('.unit-price').value) || 0;
            const subtotal = quantity * price;

            item.querySelector('.subtotal').textContent =
                formatCurrency(subtotal);

            total += subtotal;
        });

        grandTotal.textContent = formatCurrency(total);
    }

    addButton.addEventListener('click', () => addItem());

    // Load existing order items into the form.
    initialItems.forEach(item => addItem(item));

    // Ensure the form always starts with at least one item.
    if (initialItems.length === 0) {
        addItem();
    }
</script>
@endsection

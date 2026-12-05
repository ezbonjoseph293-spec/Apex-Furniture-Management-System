
@extends('layouts.sales')

@section('title', 'Create New Order')

@section('content')
<div class="page-heading">
    <div>
        <h1>Create New Order</h1>
        <p>Register a client's custom furniture order.</p>
    </div>
    <a href="{{ route('sales.orders.index') }}" class="btn btn-secondary">
        Back to Orders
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

<form action="{{ route('sales.orders.store') }}" method="POST" id="orderForm">
    @csrf

    <div class="card">
        <h2>Order Information</h2>

        <div class="form-grid">
            <div class="form-group">
                <label for="client_id">Client *</label>
                <select name="client_id" id="client_id" required>
                    <option value="">Select a client</option>
                    @foreach ($clients as $client)
                        <option value="{{ $client->id }}"
                            {{ old('client_id') == $client->id ? 'selected' : '' }}>
                            {{ $client->client_number }} —
                            {{ $client->company_name ?: $client->contact_person }}
                            ({{ $client->user->name }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="order_date">Order Date *</label>
                <input type="date" name="order_date" id="order_date"
                    value="{{ old('order_date', date('Y-m-d')) }}" required>
            </div>

            <div class="form-group">
                <label for="required_delivery_date">Required Delivery Date *</label>
                <input type="date" name="required_delivery_date"
                    id="required_delivery_date"
                    value="{{ old('required_delivery_date') }}" required>
            </div>
        </div>

        <div class="form-group">
            <label for="notes">Order Notes</label>
            <textarea name="notes" id="notes" rows="3"
                placeholder="Additional instructions or client requirements...">{{ old('notes') }}</textarea>
        </div>
    </div>

    <div class="card">
        <div class="section-heading">
            <div>
                <h2>Order Items</h2>
                <p>Add each product included in this order.</p>
            </div>
            <button type="button" class="btn btn-secondary" id="addItem">
                + Add Item
            </button>
        </div>

        <div id="itemsContainer"></div>

        <div class="order-total">
            <span>Estimated Order Total</span>
            <strong id="grandTotal">UGX 0.00</strong>
        </div>
    </div>

    <div class="form-actions">
        <a href="{{ route('sales.orders.index') }}" class="btn btn-secondary">
            Cancel
        </a>
        <button type="submit" class="btn btn-primary">
            Save Order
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
    const productLines = @json($productLines->map(function ($line) {
        return [
            'id' => $line->id,
            'name' => $line->category->name . ' — ' . $line->name,
        ];
    })->values());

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

    function addItem() {
        const index = itemIndex++;

        const item = document.createElement('div');
        item.className = 'order-item';

        const options = productLines.map(line =>
            `<option value="${line.id}">${line.name}</option>`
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
                        value="1"
                        required>
                </div>

                <div class="form-group">
                    <label>Unit Price (UGX) *</label>
                    <input type="number"
                        name="items[${index}][unit_price]"
                        class="unit-price"
                        min="0.01"
                        step="0.01"
                        placeholder="Enter unit price"
                        required>
                </div>
            </div>

            <div class="form-group">
                <label>Custom Specifications</label>
                <textarea name="items[${index}][specifications]"
                    rows="3"
                    placeholder="Dimensions, materials, colour, finish and other specifications..."></textarea>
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

    addButton.addEventListener('click', addItem);

    addItem();
</script>
@endsection

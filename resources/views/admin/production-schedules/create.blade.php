
@extends('layouts.admin')

@section('title', 'Create Production Schedule | Apex Furniture')

@section('content')

<div class="page-heading">
    <div>
        <h1>Create Production Schedule</h1>
        <p class="muted">Assign an approved client order to an available craftsman.</p>
    </div>

    <a href="{{ route('admin.production-schedules.index') }}" class="btn btn-secondary">
        Back to Schedules
    </a>
</div>

<div class="card">

    @if($orders->isEmpty())
        <div class="alert error">
            No eligible orders are currently available.
            Orders must have an approved design before production scheduling.
        </div>
    @endif

    @if($craftsmen->isEmpty())
        <div class="alert error">
            No active craftsmen are currently registered in the system.
        </div>
    @endif

    <form method="POST" action="{{ route('admin.production-schedules.store') }}">
        @csrf

        <div class="form-grid">

            <label>
                Client Order *
                <select name="order_id" required>
                    <option value="">Select an approved order</option>

                    @foreach($orders as $order)
                        <option value="{{ $order->id }}"
                            @selected(old('order_id') == $order->id)>
                            {{ $order->order_number }}
                            - {{ $order->client?->user?->name ?? 'Unknown Client' }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label>
                Assign Craftsman *
                <select name="craftsman_id" required>
                    <option value="">Select a craftsman</option>

                    @foreach($craftsmen as $craftsman)
                        <option value="{{ $craftsman->id }}"
                            @selected(old('craftsman_id') == $craftsman->id)>
                            {{ $craftsman->name }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label>
                Production Start *
                <input
                    type="datetime-local"
                    name="scheduled_start"
                    value="{{ old('scheduled_start') }}"
                    required
                >
            </label>

            <label>
                Expected Completion *
                <input
                    type="datetime-local"
                    name="scheduled_end"
                    value="{{ old('scheduled_end') }}"
                    required
                >
            </label>

            <label class="full-width">
                Production Notes
                <textarea
                    name="notes"
                    placeholder="Enter production instructions, priorities or additional details..."
                >{{ old('notes') }}</textarea>
            </label>

        </div>

        <button
            type="submit"
            class="btn btn-primary"
            @disabled($orders->isEmpty() || $craftsmen->isEmpty())
        >
            Create Production Schedule
        </button>

        <a href="{{ route('admin.production-schedules.index') }}"
           class="btn btn-secondary">
            Cancel
        </a>

    </form>
</div>

<div id="workload-status" class="alert" style="display: none; margin-bottom: 20px;">
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const startInput = document.querySelector('[name="scheduled_start"]');
    const endInput = document.querySelector('[name="scheduled_end"]');
    const craftsmanSelect = document.querySelector('[name="craftsman_id"]');
    const workloadStatus = document.getElementById('workload-status');

    const availabilityUrl = @json(route('admin.production-schedules.availability'));

    async function checkAvailability() {
        const start = startInput.value;
        const end = endInput.value;

        if (!start || !end || new Date(end) <= new Date(start)) {
            workloadStatus.style.display = 'none';
            return;
        }

        workloadStatus.style.display = 'block';
        workloadStatus.className = 'alert';
        workloadStatus.textContent = 'Checking craftsman availability...';

        try {
            const params = new URLSearchParams({
                scheduled_start: start,
                scheduled_end: end
            });

            const response = await fetch(`${availabilityUrl}?${params}`);

            if (!response.ok) {
                throw new Error('Availability check failed.');
            }

            const data = await response.json();

            // Reset craftsman options before applying the latest availability results.
            Array.from(craftsmanSelect.options).forEach(option => {
                if (option.value !== '') {
                    option.disabled = false;
                    option.textContent = option.textContent
                        .replace(' - Available', '')
                        .replace(' - Already Scheduled', '');
                }
            });


            let availableCount = 0;
            let busyCount = 0;

            data.craftsmen.forEach(craftsman => {
                const option = craftsmanSelect.querySelector(
                    `option[value="${craftsman.id}"]`
                );

                if (!option) return;

                if (craftsman.available) {
                    option.textContent = `${craftsman.name} - Available`;
                    option.disabled = false;
                    availableCount++;
                } else {
                    option.textContent = `${craftsman.name} - Already Scheduled`;
                    option.disabled = true;
                    busyCount++;
                }
            });

            const selectedOption = craftsmanSelect.selectedOptions[0];

            if (selectedOption && selectedOption.disabled) {
                craftsmanSelect.value = '';
            }

            workloadStatus.className = availableCount > 0
                ? 'alert success'
                : 'alert error';

            workloadStatus.textContent =
                `${availableCount} craftsman(s) available and ` +
                `${busyCount} already assigned during this period.`;

        } catch (error) {
            workloadStatus.className = 'alert error';
            workloadStatus.textContent =
                'Unable to check availability. Please try again.';
        }
    }

    startInput.addEventListener('change', checkAvailability);
    endInput.addEventListener('change', checkAvailability);

    if (startInput.value && endInput.value) {
        checkAvailability();
    }
});
</script>

@endsection

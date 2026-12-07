@php
    $e = $employee ?? [];
@endphp

<div class="form-grid">
    <x-form-input name="name" label="Full Name" :value="$e['name'] ?? ''" />
    <x-form-input name="email" label="Email" type="email" :value="$e['email'] ?? ''" />
    <x-form-input name="phone" label="Phone" :value="$e['phone'] ?? ''" />
    <x-form-input name="position" label="Position" :value="$e['position'] ?? ''" />

    <x-form-select name="department" label="Department"
        :options="['IT', 'HR', 'Marketing', 'Finance']"
        :value="$e['department'] ?? ''" />

    <x-form-select name="status" label="Status"
        :options="['Active', 'Inactive', 'On Leave']"
        :value="$e['status'] ?? ''" />
</div>

<div class="form-buttons">
    <x-button type="submit" variant="primary">{{ $buttonText }}</x-button>
    <x-button :href="route('employees.index')" variant="secondary">Cancel</x-button>
</div>
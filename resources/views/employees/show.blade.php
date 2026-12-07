@extends('layouts.admin')

@section('title', 'Employee Details')

@section('content')

    <div class="card">

        <div class="card-header">
            <h2>{{ $employee['name'] }}</h2>
            <x-status-label :status="$employee['status']" />
        </div>

        <dl class="details">
            <dt>Email</dt>
            <dd>{{ $employee['email'] }}</dd>

            <dt>Phone</dt>
            <dd>{{ $employee['phone'] }}</dd>

            <dt>Position</dt>
            <dd>{{ $employee['position'] }}</dd>

            <dt>Department</dt>
            <dd>{{ $employee['department'] }}</dd>

            <dt>Status</dt>
            <dd>{{ $employee['status'] }}</dd>
        </dl>

        <div class="form-buttons">
            <x-button :href="route('employees.edit', $employee['id'])" variant="warning">Edit</x-button>
            <x-button :href="route('employees.index')" variant="secondary">Back to List</x-button>
        </div>

    </div>

@endsection
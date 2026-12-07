@extends('layouts.admin')

@section('title', 'Employees')

@section('content')

    <div class="card">

        <div class="card-header">
            <h2>Employees List</h2>
            <x-button :href="route('employees.create')" variant="success">+ Add Employee</x-button>
        </div>

        <div class="table-wrap">
            <table>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Position</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>

                @forelse($employees as $employee)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $employee['name'] }}</td>
                        <td>{{ $employee['email'] }}</td>
                        <td>{{ $employee['position'] }}</td>
                        <td>{{ $employee['department'] }}</td>
                        <td><x-status-label :status="$employee['status']" /></td>
                        <td>
                            <div class="actions">
                                <x-button :href="route('employees.show', $employee['id'])" variant="primary">View</x-button>
                                <x-button :href="route('employees.edit', $employee['id'])" variant="warning">Edit</x-button>

                                <form action="{{ route('employees.destroy', $employee['id']) }}" method="POST"
                                      onsubmit="return confirm('Delete this employee?')">
                                    @csrf
                                    @method('DELETE')
                                    <x-button type="submit" variant="danger">Delete</x-button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">No employees found.</td>
                    </tr>
                @endforelse
            </table>
        </div>

        <p style="margin-top: 15px;">Total employees: {{ count($employees) }}</p>

    </div>

@endsection
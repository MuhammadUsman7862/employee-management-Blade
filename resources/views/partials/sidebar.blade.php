<aside class="sidebar" id="sidebar">
    <h2>Employee System</h2>

    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
    <a href="{{ route('employees.index') }}" class="{{ request()->routeIs('employees.index', 'employees.show', 'employees.edit') ? 'active' : '' }}">Employees</a>
    <a href="{{ route('employees.create') }}" class="{{ request()->routeIs('employees.create') ? 'active' : '' }}">Add Employee</a>
</aside>
@extends('layouts.admin')

@section('title', 'Edit Employee')

@section('content')

    <div class="card">
        <h2 style="margin-bottom: 15px;">Edit Employee</h2>

        <form action="{{ route('employees.update', $employee['id']) }}" method="POST">
            @csrf
            @method('PUT')
            @include('employees._form', ['buttonText' => 'Update Employee'])
        </form>
    </div>

@endsection
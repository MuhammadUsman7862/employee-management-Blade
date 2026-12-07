@extends('layouts.admin')

@section('title', 'Add Employee')

@section('content')

    <div class="card">
        <h2 style="margin-bottom: 15px;">Employee Registration</h2>

        <form action="{{ route('employees.store') }}" method="POST">
            @csrf
            @include('employees._form', ['buttonText' => 'Save Employee'])
        </form>
    </div>

@endsection
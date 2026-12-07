@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    <div class="stats">
        <div class="stat">Total Employees <strong>{{ $total }}</strong></div>
        <div class="stat">Active <strong>{{ $active }}</strong></div>
        <div class="stat">Inactive / On Leave <strong>{{ $inactive }}</strong></div>
    </div>

@endsection
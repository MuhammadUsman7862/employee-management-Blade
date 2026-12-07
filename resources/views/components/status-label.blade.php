@props(['status'])

@if($status === 'Active')
    <span class="badge badge-green">{{ $status }}</span>
@elseif($status === 'Inactive')
    <span class="badge badge-red">{{ $status }}</span>
@else
    <span class="badge badge-yellow">{{ $status }}</span>
@endif
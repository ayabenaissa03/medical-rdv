@extends('layouts.app')
@section('content')
<h2>{{ __('messages.edit_appointment') }}</h2>

<form action="{{ route('appointments.update', $appointment->id)}}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>{{ __('messages.date') }}</label>
        <input type="date" name="appointment_date" value="{{ $appointment->appointment_date }}" class="form-control">
    </div>
    <div class="mb-3">
        <label>{{ __('messages.time') }}</label>
        <input type="time" name="appointment_time" value="{{ $appointment->appointment_time }}" class="form-control">
    </div>
    <div class="mb-3">
        <label>{{ __('messages.service') }}</label>
        <select name="service_id" class="form-control">
            @foreach($services as $service)
                <option value="{{ $service->id }}" {{ $service->id == $appointment->service_id ? 'selected' : '' }}>
                    {{ $service->name }}
                </option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-primary">
         {{ __('messages.update') }}
    </button>
</form>
@endsection
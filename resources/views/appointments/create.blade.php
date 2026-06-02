@extends('layouts.app')
@section('content')
<h2>{{ __('messages.create_appointment') }}</h2>
<form action="{{ route('appointments.store') }}"
      method="POST">
    @csrf
    <div class="mb-3">
        <label>{{ __('messages.date') }}</label>
        <input
            type="date"
            name="appointment_date"
            class="form-control">
    </div>
    <div class="mb-3">
        <label>{{ __('messages.time') }}</label>
        <input
            type="time"
            name="appointment_time"
            class="form-control">
    </div>
    <div class="mb-3">
        <label>{{ __('messages.service') }}</label>
        <select
            name="service_id"
            class="form-control">
            @foreach($services as $service)
                <option
                    value="{{ $service->id }}">
                    {{ $service->name }}
                </option>
            @endforeach
        </select>
    </div>
    <button
        type="submit"
        class="btn btn-success">
        {{ __('messages.save_appointment') }}
    </button>
    <a href="{{ route('appointments.index') }}"
       class="btn btn-secondary">
        {{ __('messages.cancel') }}
    </a>
</form>
@endsection
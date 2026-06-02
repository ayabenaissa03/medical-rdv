@extends('layouts.app')

@section('page-title', __('messages.appointments'))
@section('page-subtitle', 'Manage and track all medical appointments.')

@section('content')
<div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex gap-2">
            <a href="{{ route('appointments.create') }}" class="btn btn-primary">
                {{ __('messages.new_appointment') }}
            </a>
            <button type="button" class="btn btn-outline-success" id="openQuickAddDialog">
                {{ __('messages.quick_add') }}
            </button>
        </div>

        <div class="w-full sm:w-auto sm:min-w-[320px]">
            <div class="input-group">
                <input
                    type="text"
                    id="search"
                    name="search"
                    class="form-control"
                    placeholder="{{ __('messages.search_placeholder') }}"
                    value="{{ request('search') }}"
                >
                <button id="searchBtn" type="button" class="btn btn-outline-success">
                    {{ __('messages.search') }}
                </button>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto rounded-xl border border-slate-200">
        <table class="table table-hover table-striped mb-0 align-middle">
            <thead class="table-light">
            <tr>
                <th>{{ __('messages.id') }}</th>
                <th>{{ __('messages.patient') }}</th>
                <th>{{ __('messages.service') }}</th>
                <th>{{ __('messages.date') }}</th>
                <th>{{ __('messages.status') }}</th>
                <th>{{ __('messages.actions') }}</th>
            </tr>
            </thead>
            <tbody id="table-body">
            @forelse($appointments as $appointment)
                <tr>
                    <td>{{ $appointment->id }}</td>
                    <td>{{ $appointment->user->name }}</td>
                    <td>{{ $appointment->service->name }}</td>
                    <td>{{ $appointment->appointment_date }}</td>
                    <td>
                        <span class="badge {{ $appointment->status === 'confirmed' ? 'text-bg-success' : ($appointment->status === 'pending' ? 'text-bg-warning' : 'text-bg-secondary') }}">
                            {{ __('messages.' . $appointment->status) }}
                        </span>
                    </td>
                    <td class="whitespace-nowrap">
                        <a href="{{ route('appointments.edit', $appointment->id) }}" class="btn btn-sm btn-warning">
                            {{ __('messages.edit') }}
                        </a>
                        <form action="{{ route('appointments.cancel', $appointment->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button
                                type="submit"
                                class="btn btn-sm btn-secondary"
                                {{ $appointment->status === 'cancelled' ? 'disabled' : '' }}
                                title="{{ __('messages.cancel_appointment') }}"
                            >
                                {{ __('messages.cancel') }}
                            </button>
                        </form>
                        <form
                            class="d-inline"
                            data-id="{{ $appointment->id }}"
                        >
                            <button
                                type="button"
                                class="btn btn-sm btn-danger js-open-delete-dialog"
                                data-appointment-id="{{ $appointment->id }}"
                            >
                                {{ __('messages.delete') }}
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-4 text-muted">No appointments found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<dialog id="quickAddDialog" class="rounded-xl p-0 border-0 shadow-lg w-full max-w-lg">
    <form method="POST" action="{{ route('appointments.store') }}" class="p-4 sm:p-5">
        @csrf
        <h3 class="text-lg font-semibold mb-4">{{ __('messages.quick_add') }}</h3>
        <div class="mb-3">
            <label class="form-label">{{ __('messages.date') }}</label>
            <input type="date" name="appointment_date" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">{{ __('messages.time') }}</label>
            <input type="time" name="appointment_time" class="form-control" required>
        </div>
        <div class="mb-4">
            <label class="form-label">{{ __('messages.service') }}</label>
            <select name="service_id" class="form-select" required>
                @foreach($services as $service)
                    <option value="{{ $service->id }}">{{ $service->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="d-flex gap-2 justify-content-end">
            <button type="button" class="btn btn-secondary" id="closeQuickAddDialog">{{ __('messages.cancel') }}</button>
            <button type="submit" class="btn btn-primary">{{ __('messages.save_appointment') }}</button>
        </div>
    </form>
</dialog>

<dialog id="deleteAppointmentDialog" class="rounded-xl p-0 border-0 shadow-lg w-full max-w-md">
    <form id="deleteAppointmentForm" method="POST" class="p-4 sm:p-5">
        @csrf
        @method('DELETE')
        <h3 class="text-lg font-semibold mb-3">{{ __('messages.confirm_deletion') }}</h3>
        <p id="deleteDialogText" class="text-sm text-slate-600 mb-4"></p>
        <div class="d-flex gap-2 justify-content-end">
            <button type="button" class="btn btn-secondary" id="closeDeleteDialog">{{ __('messages.cancel') }}</button>
            <button type="submit" class="btn btn-danger">{{ __('messages.delete') }}</button>
        </div>
    </form>
</dialog>
@endsection
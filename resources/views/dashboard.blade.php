@extends('layouts.app')

@section('page-title', 'Dashboard')
@section('page-subtitle', 'Welcome back to MediBook')

@section('content')
    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h2 class="text-lg font-semibold">Today's appointments</h2>
            <p class="mt-3 text-3xl font-bold text-slate-900">0</p>
            <p class="mt-2 text-sm text-slate-500">No appointments scheduled for today.</p>
        </div>
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h2 class="text-lg font-semibold">Confirmed</h2>
            <p class="mt-3 text-3xl font-bold text-slate-900">0</p>
            <p class="mt-2 text-sm text-slate-500">Appointments already confirmed.</p>
        </div>
        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h2 class="text-lg font-semibold">Pending</h2>
            <p class="mt-3 text-3xl font-bold text-slate-900">0</p>
            <p class="mt-2 text-sm text-slate-500">Appointments awaiting confirmation.</p>
        </div>
    </div>

    <div class="mt-6 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <h2 class="text-lg font-semibold">Today's Schedule</h2>
        <p class="mt-3 text-sm text-slate-500">No appointments today.</p>
    </div>
@endsection

@extends('layouts.app')

@section('page-title', 'Doctors')
@section('page-subtitle', 'Browse the medical team and specialist contacts')

@section('content')
    <div class="space-y-6">
        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach($doctors as $doctor)
                <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <div class="flex items-center gap-4">
                        <div class="h-12 w-12 rounded-2xl bg-sky-600 text-white grid place-items-center text-lg font-semibold">{{ strtoupper(substr($doctor['name'], 0, 1)) }}</div>
                        <div>
                            <h3 class="text-lg font-semibold">{{ $doctor['name'] }}</h3>
                            <p class="text-sm text-slate-500">{{ $doctor['specialty'] }}</p>
                        </div>
                    </div>
                    <div class="mt-5 space-y-2 text-sm text-slate-600">
                        <p><span class="font-semibold text-slate-900">Email:</span> {{ $doctor['email'] }}</p>
                        <p><span class="font-semibold text-slate-900">Availability:</span> Weekdays 8:00-17:00</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <h2 class="text-lg font-semibold">Need help?</h2>
            <p class="mt-3 text-sm text-slate-500">Contact a specialist or manage your appointment requests directly from the appointments section.</p>
        </div>
    </div>
@endsection

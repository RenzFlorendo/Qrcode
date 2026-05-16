@extends('layouts.app')

@section('content')

<div class="max-w-4xl mx-auto bg-gray-900 p-10 rounded-3xl text-center shadow-2xl">

    <img src="{{ asset('images/'.$student->picture) }}"
         class="w-40 h-40 rounded-full mx-auto object-cover border-4 border-indigo-500">

    <h1 class="text-4xl font-bold mt-6">
        {{ $student->name }}
    </h1>

    <p class="text-gray-400 mt-2">
        {{ $student->student_id }}
    </p>

    <p class="text-indigo-400 mt-2">
        {{ $student->course }} - {{ $student->year_level }}
    </p>

    <p class="text-green-400 mt-2">
        {{ $student->email }}
    </p>

    <p class="text-pink-400 mt-2 mb-6">
        {{ $student->contact_number }}
    </p>

    <div class="bg-white inline-block p-6 rounded-2xl">
        {!! $qr !!}
    </div>

    <div class="mt-6">
        <a href="{{ route('students.index') }}"
           class="bg-indigo-500 px-6 py-3 rounded-xl">
            Back to List
        </a>
    </div>

</div>

@endsection
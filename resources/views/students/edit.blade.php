@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto bg-gray-900 p-8 rounded-3xl shadow-2xl">

    <h1 class="text-4xl font-bold text-yellow-400 mb-8">
        Edit Student
    </h1>

    <form action="{{ route('students.update', $student->id) }}" method="POST">

        @csrf
        @method('PUT')

        <input type="text" name="student_id" value="{{ $student->student_id }}"
               class="w-full p-4 mb-4 rounded-xl bg-gray-800">

        <input type="text" name="name" value="{{ $student->name }}"
               class="w-full p-4 mb-4 rounded-xl bg-gray-800">

        <input type="text" name="course" value="{{ $student->course }}"
               class="w-full p-4 mb-4 rounded-xl bg-gray-800">

        <input type="text" name="year_level" value="{{ $student->year_level }}"
               class="w-full p-4 mb-4 rounded-xl bg-gray-800">

        <input type="email" name="email" value="{{ $student->email }}"
               class="w-full p-4 mb-4 rounded-xl bg-gray-800">

        <input type="text" name="contact_number" value="{{ $student->contact_number }}"
               class="w-full p-4 mb-6 rounded-xl bg-gray-800">

        <button class="w-full bg-yellow-500 hover:bg-yellow-600 p-4 rounded-xl font-bold">
            Update Student
        </button>

    </form>

</div>

@endsection
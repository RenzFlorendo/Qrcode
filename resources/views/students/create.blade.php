@extends('layouts.app')

@section('content')

<div class="max-w-3xl mx-auto bg-gray-900 p-8 rounded-3xl shadow-2xl">

    <h1 class="text-4xl font-bold text-indigo-400 mb-8">
        Add Student
    </h1>

    <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">

        @csrf

        <input type="text" name="student_id" placeholder="Student ID"
               class="w-full p-4 mb-4 rounded-xl bg-gray-800">

        <input type="text" name="name" placeholder="Full Name"
               class="w-full p-4 mb-4 rounded-xl bg-gray-800">

        <input type="text" name="course" placeholder="Course"
               class="w-full p-4 mb-4 rounded-xl bg-gray-800">

        <input type="text" name="year_level" placeholder="Year Level"
               class="w-full p-4 mb-4 rounded-xl bg-gray-800">

        <input type="email" name="email" placeholder="Email"
               class="w-full p-4 mb-4 rounded-xl bg-gray-800">

        <input type="text" name="contact_number" placeholder="Contact Number"
               class="w-full p-4 mb-4 rounded-xl bg-gray-800">

        <input type="file" name="picture"
               class="w-full p-4 mb-6 bg-gray-800 rounded-xl">

        <button class="w-full bg-indigo-500 hover:bg-indigo-600 p-4 rounded-xl font-bold">
            Save Student
        </button>

    </form>

</div>

@endsection
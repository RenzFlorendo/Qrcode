@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-10">

    <div>

        <h1 class="text-5xl font-bold text-indigo-400">
            Student QR System
        </h1>

        <p class="text-gray-400 mt-2">
            Professional Student Management System
        </p>

    </div>

    <a href="{{ route('students.create') }}"
       class="bg-indigo-500 hover:bg-indigo-600 px-6 py-3 rounded-xl font-bold">

        Add Student

    </a>

</div>

<!-- Search -->

<form method="GET" class="mb-8">

    <input type="text"
           name="search"
           placeholder="Search student..."
           value="{{ request('search') }}"
           class="w-full bg-gray-900 p-4 rounded-2xl">

</form>

<!-- Student Cards -->

<div class="grid md:grid-cols-3 gap-8">

    @foreach($students as $student)

        <div class="bg-gray-900 rounded-3xl overflow-hidden shadow-2xl">

            <img src="{{ asset('images/'.$student->picture) }}"
                 class="w-full h-64 object-cover">

            <div class="p-6">

                <h2 class="text-2xl font-bold">
                    {{ $student->name }}
                </h2>

                <p class="text-gray-400 mt-2">
                    {{ $student->student_id }}
                </p>

                <p class="text-indigo-400">
                    {{ $student->course }}
                </p>

                <p class="text-pink-400">
                    {{ $student->year_level }}
                </p>

                <p class="text-green-400 mt-2">
                    {{ $student->email }}
                </p>

                <div class="flex gap-2 mt-6">

                    <a href="{{ route('students.show', $student->id) }}"
                       class="bg-blue-500 px-4 py-2 rounded-xl">

                        QR Code

                    </a>

                    <a href="{{ route('students.edit', $student->id) }}"
                       class="bg-yellow-500 px-4 py-2 rounded-xl">

                        Edit

                    </a>

                    <form action="{{ route('students.destroy', $student->id) }}"
                          method="POST">

                        @csrf
                        @method('DELETE')

                        <button class="bg-red-500 px-4 py-2 rounded-xl">

                            Delete

                        </button>

                    </form>

                </div>

            </div>

        </div>

    @endforeach

</div>

<div class="mt-10">

    {{ $students->links() }}

</div>

@endsection
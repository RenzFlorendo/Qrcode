<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $students = Student::when($search, function ($query) use ($search) {

                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('student_id', 'like', "%{$search}%")
                      ->orWhere('course', 'like', "%{$search}%");

            })
            ->latest()
            ->paginate(6);

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([

            'student_id' => 'required',

            'name' => 'required',

            'course' => 'required',

            'year_level' => 'required',

            'email' => 'required|email',

            'contact_number' => 'required',

            'picture' => 'required|image',
        ]);

        $image = $request->file('picture');

        $imageName = time().'_'.$image->getClientOriginalName();

        $image->move(public_path('images'), $imageName);

        Student::create([

            'student_id' => $request->student_id,

            'name' => $request->name,

            'course' => $request->course,

            'year_level' => $request->year_level,

            'email' => $request->email,

            'contact_number' => $request->contact_number,

            'picture' => $imageName,
        ]);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student added successfully!');
    }

    public function show(Student $student)
    {
        $qr = QrCode::size(250)->generate(json_encode([

            'Student ID' => $student->student_id,

            'Name' => $student->name,

            'Course' => $student->course,

            'Year Level' => $student->year_level,

            'Email' => $student->email,

            'Contact Number' => $student->contact_number,
        ]));

        return view('students.show', compact('student', 'qr'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([

            'student_id' => 'required',

            'name' => 'required',

            'course' => 'required',

            'year_level' => 'required',

            'email' => 'required|email',

            'contact_number' => 'required',
        ]);

        $data = $request->all();

        if($request->hasFile('picture')) {

            $image = $request->file('picture');

            $imageName = time().'_'.$image->getClientOriginalName();

            $image->move(public_path('images'), $imageName);

            $data['picture'] = $imageName;
        }

        $student->update($data);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        $imagePath = public_path('images/'.$student->picture);

        if(file_exists($imagePath)) {
            unlink($imagePath);
        }

        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}
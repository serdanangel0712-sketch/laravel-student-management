<?php

namespace App\Http\Controllers;

// DAPAT NASA TAAS ITO AT LABAS NG CLASS:
use App\Models\Student; 
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }
    
    

    /**
     * Show the form for creating a new resource.
     */

    public function create() {
    return view('students.create'); // Siguraduhin na may create.blade.php ka
   }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
    {
        // 1. Validate ang input para sigurado (Optional pero good practice)
        $request->validate([
            'student_id' => 'required|unique:students',
            'full_name' => 'required',
            'course' => 'required',
            'year_level' => 'required|integer',
            'email_address' => 'required|email',
        ]);

        // 2. I-save ang data gamit ang Student model
        \App\Models\Student::create($request->all());

        // 3. Bumalik sa listahan at magpakita ng success message
        return redirect()->route('students.index')->with('success', 'Student added successfully!');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

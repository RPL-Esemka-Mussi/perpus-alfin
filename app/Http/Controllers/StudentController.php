<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Tampilkan semua siswa
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    // Tampilkan form tambah siswa
    public function create()
    {
        return view('students.create');
    }

    // Simpan siswa baru
    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:students,nis',
            'name' => 'required|string|max:255',
            'class' => 'required|string|max:50',
            'major' => 'required|string|max:100',
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    // Tampilkan form edit
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    // Simpan perubahan siswa
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'nis' => 'required|unique:students,nis,' . $student->id,
            'name' => 'required|string|max:255',
            'class' => 'required|string|max:50',
            'major' => 'required|string|max:100',
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')->with('success', 'Siswa berhasil diperbarui.');
    }

    // Hapus siswa
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Siswa berhasil dihapus.');
    }
}

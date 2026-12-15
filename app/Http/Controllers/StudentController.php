<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use Illuminate\Http\Request;
use League\Csv\Reader;
use League\Csv\Writer;

class StudentController extends Controller
{
    /**
     * Display the student listing page.
     */
    public function index()
    {
        return view('student.list');
    }

    /**
     * Retrieve student data with search and pagination.
     */
    public function data(Request $request)
    {
        $search = $request->input('search', '');
        $page = max(1, (int) $request->input('page', 1));

        $query = Student::query();

        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%');
        }

        $total = (clone $query)->count();
        $perPage = 10;
        $lastPage = max(1, (int) ceil($total / $perPage));

        $students = $query
            ->orderBy('id')
            ->skip(($page - 1) * $perPage)
            ->take($perPage)
            ->get();

        return response()->json([
            'students' => $students,
            'current_page' => $page,
            'last_page' => $lastPage,
        ]);
    }

    /**
     * Show the form for creating a new student.
     */
    public function create()
    {
        return view('student.create');
    }

    /**
     * Store a newly created student.
     */
    public function store(StoreStudentRequest $request)
    {
        $student = Student::create($request->validated());

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    /**
     * Display a specific student.
     */
    public function show(Student $student)
    {
        return view('student.detail', [
            'student' => $student,
        ]);
    }

    /**
     * Show the form for editing a student.
     */
    public function edit(Student $student)
    {
        return view('student.edit', [
            'student' => $student,
        ]);
    }

    /**
     * Update a student.
     */
    public function update(UpdateStudentRequest $request, Student $student)
    {
        $student->update($request->validated());

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    /**
     * Delete a student.
     */
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    /**
     * Export students to CSV.
     */
    public function exportCsv()
    {
        $students = Student::all();

        $csv = Writer::createFromString('');

        $csv->insertOne([
            'ID',
            'Name',
            'Email',
            'Phone',
            'Date of Birth',
            'Address',
        ]);

        foreach ($students as $student) {
            $csv->insertOne([
                $student->id,
                $student->name,
                $student->email,
                $student->phone,
                $student->date_of_birth,
                $student->address,
            ]);
        }

        return response($csv->toString(), 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="students.csv"',
        ]);
    }

    /**
     * Import students from CSV.
     */
    public function importCsv(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt',
        ]);

        try {
            $csv = Reader::createFromPath(
                $request->file('csv_file')->getRealPath(),
                'r'
            );

            $csv->setDelimiter(',');
            $csv->skipEmptyRecords();
            $csv->setHeaderOffset(0);

            $headers = $csv->getHeader();

            $headers = array_map(function ($header) {
                return trim(preg_replace('/^\xEF\xBB\xBF/', '', $header));
            }, $headers);

            $csv->setHeader($headers);

            $records = $csv->getRecords();

            $imported = 0;

            foreach ($records as $record) {
                if (
                    empty($record['Name']) ||
                    empty($record['Email']) ||
                    empty($record['Phone']) ||
                    empty($record['Date of Birth']) ||
                    empty($record['Address'])
                ) {
                    continue;
                }

                Student::updateOrCreate(
                    [
                        'email' => trim($record['Email']),
                    ],
                    [
                        'name' => trim($record['Name']),
                        'phone' => trim($record['Phone']),
                        'date_of_birth' => trim($record['Date of Birth']),
                        'address' => trim($record['Address']),
                    ]
                );

                $imported++;
            }

            return redirect()
                ->route('students.index')
                ->with('success', $imported . ' student(s) imported successfully.');

        } catch (\Throwable $e) {
            report($e);

            return redirect()
                ->route('students.index')
                ->with('error', 'CSV import failed. Please check the CSV file format.');
        }
    }
}

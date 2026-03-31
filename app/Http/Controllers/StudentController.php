<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $sort = $request->input('sort') === 'desc' ? 'desc' : 'asc';

        $students = Student::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('name', $sort)
            ->paginate(5)
            ->withQueryString();

        return view('students.index', compact('students', 'search', 'sort'));
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        Student::create($request->validated());

        return redirect($request->headers->get('referer') ?: route('students.index', absolute: false))
            ->with('success', 'Thêm sinh viên thành công.');
    }
}

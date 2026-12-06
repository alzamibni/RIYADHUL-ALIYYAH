<?php

namespace App\Http\Controllers;

use App\Models\StudentApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentApplicationController extends Controller
{
    public function create(): View
    {
        return view('pendaftaran');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_name' => ['required', 'string', 'max:120'],
            'birth_date' => ['required', 'date', 'before_or_equal:today'],
            'gender' => ['required', 'in:L,P'],
            'guardian_name' => ['required', 'string', 'max:120'],
            'guardian_phone' => ['required', 'regex:/^[0-9]{10,15}$/'],
            'previous_school' => ['required', 'string', 'max:160'],
            'address' => ['required', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'privacy_consent' => ['accepted'],
        ]);

        unset($validated['privacy_consent']);
        $validated['status'] = 'received';

        StudentApplication::create($validated);

        return redirect()
            ->route('pendaftaran.create')
            ->with('status', 'Formulir pendaftaran berhasil dikirim. Pihak pesantren akan menindaklanjuti informasi yang Anda berikan.');
    }
}

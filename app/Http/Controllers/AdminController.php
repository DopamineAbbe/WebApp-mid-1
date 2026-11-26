<?php

namespace App\Http\Controllers;

use App\Models\{Clinic, Feedback};
use Illuminate\Http\Request;

class AdminController extends Controller
{
    private function rules(): array
    {
        return ['name' => 'required|max:120', 'city' => 'required|max:60', 'address' => 'nullable|max:200',
            'phone' => 'nullable|max:40', 'hours' => 'nullable|max:120',
            'lat' => 'required|numeric|between:-90,90', 'lng' => 'required|numeric|between:-180,180'];
    }

    public function clinics() { return view('admin.clinics', ['clinics' => Clinic::orderBy('name')->get()]); }

    public function store(Request $r)
    {
        Clinic::create($r->validate($this->rules()));
        return back()->with('ok', 'Clinic added.');
    }

    public function update(Request $r, Clinic $clinic)
    {
        $clinic->update($r->validate($this->rules()));
        return back()->with('ok', 'Clinic saved.');
    }

    public function destroy(Clinic $clinic)
    {
        $clinic->delete();
        return back()->with('ok', 'Clinic deleted.');
    }

    public function feedback() { return view('admin.feedback', ['items' => Feedback::with('user')->latest()->get()]); }

    public function sendFeedback(Request $r)
    {
        $data = $r->validate(['rating' => 'required|integer|between:1,5', 'message' => 'nullable|string|max:1000']);
        $r->user()->feedback()->create($data);
        return back()->with('ok', 'Thank you. Your feedback was sent.');
    }
}

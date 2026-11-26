<?php

namespace App\Http\Controllers;

use App\Models\Clinic;

class ClinicController extends Controller
{
    public function index() { return view('clinics.index', ['clinics' => Clinic::orderBy('name')->get()]); }
}

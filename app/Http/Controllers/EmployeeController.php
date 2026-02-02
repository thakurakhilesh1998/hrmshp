<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Designation;
use App\Models\PostingPlace;

class EmployeeController extends Controller
{
   public function create()
{
    return view('employees.create', [
        'designations' => Designation::all(),
        'postingPlaces' => PostingPlace::all(),
    ]);
}
}

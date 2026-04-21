<?php

namespace App\Http\Controllers;

use App\Models\categories;
use App\Models\Majors;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $majors = categories::all();
        return view('categories.index', compact('categories'));
    }
}
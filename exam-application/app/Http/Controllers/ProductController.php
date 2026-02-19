<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $title = "MidTerm Exam Application";
        $gadgets = ["TV", "Monitor", "Phone", "Ipad", "Laptop"];
        
        return view('display', compact('title', 'gadgets'));
    }
}
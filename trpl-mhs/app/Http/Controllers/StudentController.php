<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class StudentController extends Controller
{
    public function index()
    {
        $response = Http::get('http://127.0.0.1:8000/api/student');

        $data = $response->json();

        return view('student', [
            'students' => $data['data']
        ]);
    }
    
}
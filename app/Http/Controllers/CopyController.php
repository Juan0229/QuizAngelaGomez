<?php

namespace App\Http\Controllers;

use App\Models\Copy;
use Illuminate\Http\Request;

class CopyController extends Controller
{
    public function store(Request $request)
    {
        return Copy::create($request->all());
    }
}

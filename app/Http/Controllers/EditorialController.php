<?php

namespace App\Http\Controllers;

use App\Models\Editorial;
use Illuminate\Http\Request;

class EditorialController extends Controller
{
    public function store(Request $request)
    {
        return Editorial::create($request->all());
    }
}

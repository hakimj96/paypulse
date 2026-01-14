<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DocumentationController extends Controller
{
    public function apiDocs(): View
    {
        return view('docs.api');
    }

    public function userGuide(): View
    {
        return view('docs.guide');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Collaborator;

class CollaboratorController extends Controller
{
    public function index()
    {
        $collaborators = Collaborator::orderBy('name')->paginate(6);
        return view('collaborators.index', compact('collaborators'));
    }

    public function show(Collaborator $collaborator)
    {
        return view('collaborators.show', compact('collaborator'));
    }
}

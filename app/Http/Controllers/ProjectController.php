<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('projects.index', [
            'projects' => Project::where('user_id', auth()->id())->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'project-name' => ['required', 'min:3'],
            'project-comment' => '',
        ]);

        $userId = $request->user()->id;

        Project::create([
            'user_id' => $userId,
            'is_done' => 0,
            'name' => request('project-name'),
            'comments' => request('project-comment'),
        ]);

        return redirect('/projects');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $project = Project::findOrFail($id);

        Gate::authorize('update', $project);

        return view('projects.edit', [
            'projectName' => $project->name,
            'projectComments' => $project->comments,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        request()->validate([
            'project-name' => ['required'],
            'project-comment' => [],
        ]);
        $project = Project::findOrFail($id);
        Gate::authorize('update', $project);
        $project->update([
            'name' => request('project-name'),
            'comments' => request('project-comment'),
        ]);
        return response('name and comment saved', 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

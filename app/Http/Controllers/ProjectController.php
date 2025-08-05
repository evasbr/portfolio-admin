<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Technology;
use App\Models\Role;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::all();
        return view("projects.index", compact("projects"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {   
        $roles = Role::all();
        $technologies = Technology::all();
        return view('projects.create', compact('roles', 'technologies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            "slug" => "required|string|max:255",
            "title" => "required|string|max:255",
            "year" => "required|digits:4",
            "synopsis" => "required|string",
            "description" => "required|string",
            "features" => "required|string",  // ubah dari json jadi string
            "cover" => "required|string|max:255",
            "images" => "required|string",    // ubah dari json jadi string
            "url_to_code" => "nullable|string|max:255",
            "url_to_project" => "nullable|string|max:255",
            "roles" => "array",
            "roles.*" => "exists:roles,id",
            "technologies" => "array",
            "technologies.*" => "exists:technologies,id",
        ]);

        // Ubah input string ke array lalu encode JSON
        $validated['features'] = json_encode(array_map('trim', explode(';', $request->input('features'))));
        $validated['images'] = json_encode(array_map('trim', explode(';', $request->input('images'))));

        // Store
        $project = Project::create($validated);  // store

        $project->roles()->sync($request->roles ?? []);
        $project->technologies()->sync($request->technologies ?? []);

        return redirect()->route("projects.index")->with("success", "Project created successfully");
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
        $roles = Role::all();
        $technologies = Technology::all();
        $project = Project::findOrFail($id);
        return view('projects.edit', compact("project", 'roles', 'technologies'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'slug' => 'required|string',
            'title' => 'required|string',
            'year' => 'required|integer|max:9999',
            // tambahkan validasi lain sesuai kebutuhan
        ]);

        $project = Project::findOrFail($id);

        $project->update([
            'slug' => $request->slug,
            'title' => $request->title,
            'year' => $request->year,
            'synopsis' => $request->synopsis,
            'description' => $request->description,
            'features' => array_map('trim', explode(';', $request->features)),
            'cover' => $request->cover,
            'images' => array_map('trim', explode(';', $request->images)),
            'url_to_code' => $request->url_to_code,
            'url_to_project' => $request->url_to_project,
        ]);

        // Sync roles dan technologies
        $project->roles()->sync($request->roles ?? []);
        $project->technologies()->sync($request->technologies ?? []);

        return redirect()->route('projects.index')->with('success', 'Project updated successfully');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);
        $project->delete();

        return redirect()->route("projects.index");
    }
}

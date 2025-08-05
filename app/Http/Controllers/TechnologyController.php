<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Technology;

class TechnologyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $technologies = Technology::all();
        return view("technologies.index", compact("technologies"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("technologies.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "name" => "required|string|max:255",
            "icon" => "required|string|max:255",
            "type" => "required|string|max:255|in:proglang,tools,framework",
        ]);

        Technology::create($request->all());

        return redirect()->route("technologies.index")->with("success", "Technology created successfully");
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
        $technology = Technology::findOrFail($id);
        return view("technologies.edit", compact("technology"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            "name" => "required|string|max:255",
            "icon" => "required|string|max:255",
            "type" => "required|string|max:255|in:proglang,tools,framework",
        ]);

        $technology = Technology::findOrFail($id);
        $technology->update($request->all());

        return redirect()->route("technologies.index")->with("success", "Technology updated successfully");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $technology = Technology::findOrFail($id);
        $technology->delete();

        return redirect()->route("technologies.index")->with("success", "Technology deleted successfully");
    }
}

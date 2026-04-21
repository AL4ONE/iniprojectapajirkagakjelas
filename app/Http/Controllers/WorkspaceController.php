<?php

namespace App\Http\Controllers;

use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class WorkspaceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $workspaces = Auth::user()->workspaces;

        return view("workspaces.index", compact("workspaces"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("workspaces.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $val = Validator::make($request->all(), [
            'name' => "required",
            'description' => "required",
        ]);

        if ($val->fails()) {
            return back()->withErrors($val);
        }

        $uuid = Str::uuid();
        Workspace::create([
            "id" => $uuid,
            "user_id" => Auth::user()->id,
            "name" => $request->name,
            "description" => $request->description,
        ]);
        return redirect()->route("workspaces.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // $work = Workspace::where("workspace", $id)->first();
        // return view("workspace.");
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $workspace = Workspace::where("id", $id)->first();
        return view("workspaces.edit", compact("workspace"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,$id)
    {
        $workspace = Workspace::where("id", $id)->first();

        $workspace->update($request->only("name", "description"));

        return redirect()->route("workspaces.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $workspace = Workspace::where("id", $id)->first();
        $workspace->delete();
        return redirect()->back();
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\ApiToken;
use Illuminate\Http\Request;
use Pest\Support\Str;

class ApiTokenController extends Controller
{
    public function index(){
        $token = ApiToken::with("workspace")->get();

        return view("tokens.index", compact("token"));
    }

    public function create(){
    return view("tokens.create");
    }

    public function store(Request $request){
        $toks = Str::random(40);
        $token = ApiToken::create([
            "workspace_id" => $request->workspace_id,
        ]);

        return redirect()->route("tokens.index");
    }
}

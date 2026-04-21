<?php

use App\Http\Controllers\ApiTokenController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WorkSpaceController;
use Illuminate\Support\Facades\Route;

Route::get("/login", [AuthController::class, "showLogin"])->name("login");
Route::post("/login", [AuthController::class, "login"]);
Route::post("/logout", [AuthController::class, "logout"])->name("logout");


// Route::resource('workspaces', WorkSpaceController::class);
Route::get("workspaces", [WorkSpaceController::class, "index"])->name("workspaces.index");
Route::get("workspaces/create", [WorkSpaceController::class, "create"])->name("workspaces.create");
Route::post("workspaces", [WorkSpaceController::class, "store"])->name("workspaces.store");
Route::post("workspaces/{id}", [WorkSpaceController::class, "update"])->name("workspaces.update");
Route::get("workspaces/{id}/edit", [WorkSpaceController::class, "edit"])->name("workspaces.edit");
Route::get("workspaces/{id}", [WorkSpaceController::class, "show"])->name("workspaces.show");
Route::delete("workspaces/{id}", [WorkSpaceController::class, "destroy"])->name("workspaces.destroy");


Route::get("tokens", [ApiTokenController::class, "index"])->name("tokens.index");
Route::get("tokens/create", [ApiTokenController::class, "create"])->name("tokens.create");
Route::post("tokens", [ApiTokenController::class, "store"])->name("tokens.store");
Route::get("tokens/{tokens}", [ApiTokenController::class, "show"])->name("tokens.show");
// Route::get("tokens", [ApiTokenController::class, "update"])->name("tokens.update");

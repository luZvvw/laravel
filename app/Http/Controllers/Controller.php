<?php

namespace App\Http\Controllers;
use Illuminate\Database\Eloquent\ModelNotFoundException;
abstract class Controller
{
public function show( $user)
{
    return view('users.show', compact('user'));
}
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(){
        return view ("inicio");
    }

    public function Create(){
        return view("events.create");
    }
}

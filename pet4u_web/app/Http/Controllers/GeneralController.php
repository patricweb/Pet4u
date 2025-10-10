<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GeneralController extends Controller
{
    public function home()
    {
        return view("home");
    }

    public function findyourpet()
    {
        return view("findyourpet");
    }

    public function shelters()
    {
        return view("shelters");
    }

    public function subscriptions()
    {
        return view("subscriptions");
    }

    public function forum()
    {
        return view("forum");
    }

    public function contacts()
    {
        return view("contacts");
    }
}
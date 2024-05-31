<?php

namespace App\Http\Controllers;

use App\Models\Story;
use App\Enums\Status;
use App\Models\Bug;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
       $open_stories = Story::where('status', Status::TO_DO->value)->count();
       $completed_stories = Story::where('status', Status::DONE->value)->count();
       $open_bugs = Bug::where('status', Status::TO_DO->value)->count();
       $completed_bugs = Bug::where('status', Status::DONE->value)->count();

       return view('dashboard')
       ->with('open_stories', $open_stories)
       ->with('completed_stories', $completed_stories)
       ->with('open_bugs', $open_bugs)
       ->with('completed_bugs', $completed_bugs);
    }
}

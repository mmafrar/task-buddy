<?php

namespace App\Http\Controllers;

use App\Http\Requests\BugRequest;
use Illuminate\Http\Request;
use App\Models\Story;
use App\Models\User;
use App\Models\Bug;

class BugController extends Controller
{
    public function index(Request $request)
    {
        $users = User::all();
        $stories = Story::all();
        $title = $request->query('title');
        $bugs = Bug::where('title', 'like', '%' . $title . '%')->orderBy('title','asc')->get();
        return view('bugs.index', compact('bugs'))->with(['users' => $users, 'stories' => $stories]);
    }

    public function create()
    {
        $users = User::all();
        $stories = Story::all();
        return view('bugs.create')->with(['users' => $users, 'stories' => $stories]);
    }

    public function store(BugRequest $request)
    {
        Bug::create($request->all());
        return redirect('dashboard/bugs')->with('success', 'Bug created successfully.');
    }

    public function show($id)
    {
        $bug = Bug::findOrFail($id);
        $user = User::findOrFail($bug->user_id);
        $story = Story::findOrFail($bug->story_id);
        return view('bugs.show', compact('bug'))->with(['user' => $user, 'story' => $story]);
    }
    
    public function edit($id)
    {
        $users = User::all();
        $stories = Story::all();
        $bug = Bug::findOrFail($id);
        return view('bugs.edit', compact('bug'))->with(['users' => $users, 'stories' => $stories]);
    }

    public function update(BugRequest $request, $id)
    {
        $bug = Bug::findOrFail($id);
        $bug->update($request->all());
        return redirect('dashboard/bugs')->with('success', 'Bug updated successfully.');
    }

    public function delete($id)
    {
        $bug = Bug::findOrFail($id);
        return view('bugs.delete', compact('bug'));
    }

    public function destroy($id)
    {
        $bug = Bug::findOrFail($id);
        $bug->delete();
        return redirect('dashboard/bugs')->with('success', 'Bug deleted successfully.');
    }

}

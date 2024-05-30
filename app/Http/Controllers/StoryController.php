<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoryRequest;
use Illuminate\Http\Request;
use App\Models\Story;
use App\Models\User;

class StoryController extends Controller
{
    public function index(Request $request)
    {
        $users = User::all();
        $title = $request->query('title');
        $stories = Story::where('title', 'like', '%' . $title . '%')->orderBy('title','asc')->get();
        return view('stories.index', compact('stories'))->with('users', $users);
    }
    
    public function create()
    {
        $users = User::all();
        return view('stories.create')->with('users', $users);
    }
    
    public function store(StoryRequest $request)
    {
        Story::create($request->all());
        return redirect('dashboard/stories')->with('success', 'Story created successfully.');
    }

    public function show($id)
    {
        $story = Story::findOrFail($id);
        return view('stories.show', compact('story'));
    }

    public function edit($id)
    {
        $users = User::all();
        $story = Story::findOrFail($id);
        return view('stories.edit', compact('story'))->with('users', $users);
    }
    
    public function update(StoryRequest $request, $id)
    {
        $story = Story::findOrFail($id);
        $story->update($request->all());
        return redirect('dashboard/stories')->with('success', 'Story updated successfully.');
    }

    public function delete($id)
    {
        $story = Story::findOrFail($id);
        return view('stories.delete', compact('story'));
    }

    public function destroy($id)
    {
        $story = Story::findOrFail($id);
        $story->delete();
        return redirect('dashboard/stories')->with('success', 'Story deleted successfully.');
    }

}

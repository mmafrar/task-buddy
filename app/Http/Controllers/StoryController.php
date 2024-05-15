<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Story;
use App\Models\User;

class StoryController extends Controller
{
    public function showList(Request $request)
    {
        $users = User::all();
        $title = $request->query('title');
        $stories = Story::where('title', 'like', '%' . $title . '%')->orderBy('title','asc')->get();
        return view('stories.list', compact('stories'))->with('users', $users);
    }
    
    public function showCreate()
    {
        $users = User::all();
        $statuses = array(
            "To do"  => "To do",
            "In progress" => "In progress",
            "Done" => "Done",
        );
        $priorities = array(
            "Low"  => "Low",
            "Medium" => "Medium",
            "High" => "High",
        );
        return view('stories.create')->with('users', $users)->with('priorities', $priorities)->with('statuses', $statuses);
    }
    
    public function doCreate(Request $request)
    {
        Story::create($request->all());
        return redirect('dashboard/stories')->with('success', 'Story created successfully.');
    }
    
    public function showUpdate($id)
    {
        $users = User::all();
        $statuses = array(
            "To do"  => "To do",
            "In progress" => "In progress",
            "Done" => "Done",
        );
        $priorities = array(
            "Low"  => "Low",
            "Medium" => "Medium",
            "High" => "High",
        );
        $story = Story::findOrFail($id);
        return view('stories.update', compact('story'))->with('users', $users)->with('priorities', $priorities)->with('statuses', $statuses);
    }
    
    public function doUpdate(Request $request, $id)
    {
        $story = Story::findOrFail($id);
        $story->update($request->all());
        return redirect('dashboard/stories')->with('success', 'Story updated successfully.');
    }

    public function showDelete($id)
    {
        $story = Story::findOrFail($id);
        return view('stories.delete', compact('story'));
    }

    public function doDelete($id)
    {
        $story = Story::findOrFail($id);
        $story->delete();
        return redirect('dashboard/stories')->with('success', 'Story deleted successfully.');
    }

}

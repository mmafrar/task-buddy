@extends('layouts.base')

@section('content')

<div class="row g-0">
    <div class="col-lg-12 pe-lg-2">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Update Bug</h5>
            </div>
            <div class="card-body bg-light">
                <form class="row g-3" action="{{ url('dashboard/bugs/'.$bug->id) }}" method="POST">
                    @csrf
                    <div class="col-lg-4">
                        <label class="form-label" for="title">Bug Title</label>
                        <input class="form-control" placeholder="Enter bug title..." id="title" type="text"
                            name="title" value="{{ $bug->title }}" required />
                    </div>
                    <div class="col-lg-4">
                        <label class="form-label" for="label">Bug Label</label>
                        <input class="form-control" id="label" placeholder="Enter bug label..." type="text"
                            name="label" value="{{ $bug->label }}" required />
                    </div>
                    <div class="col-lg-4">
                        <label class="form-label" for="severity_id">Bug Severity  </label>
                        <select class="form-control" name="severity" id="severity_id" style="-webkit-appearance: menulist;" required>
                            <option value="" disabled selected>Select severity...</option>
                             @foreach(App\Enums\Severity::values() as $name => $value)
                                <option value="{{ $name }}" @if ($name == $bug->severity->value) selected="selected" @endif>{{ $name }}</option>
                             @endforeach
                        </select>
                    </div>
                    <div class="col-lg-4">
                        <label class="form-label" for="assign_id">Assign To</label>
                        <select class="form-control" name="user_id" id="assign_id"
                            style="-webkit-appearance: menulist;" required>
                            <option value="" disabled selected>Assign person...</option>
                            @foreach ($users as $user)
                            <option value="{{ $user->id }}" @if ($user->id == $bug->user_id) selected="selected"
                                @endif>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-4">
                        <label class="form-label" for="status">Bug Status</label>
                        <select class="form-control" name="status" id="status_id"
                            style="-webkit-appearance: menulist;" required >
                            <option value="" disabled selected>Select status...</option>
                            @foreach(App\Enums\Status::values() as $name => $value )
                            <option value="{{ $name }}" @if ($name == $bug->status->value) selected="selected" @endif>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-4">
                        <label class="form-label" for="parent_id">Parent</label>
                        <select class="form-control" name="story_id" id="parent_id"
                            style="-webkit-appearance: menulist;" required>
                            <option value="" disabled selected>Select parent story...</option>
                            @foreach ($stories as $story)
                            <option value="{{ $story->id }}" @if ($story->id == $bug->story_id) selected="selected"
                                @endif>{{ $story->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-12">
                        <label class="form-label" for="description_id">Description</label>
                        <textarea class="form-control" placeholder="Enter bug description here..." id="description_id"
                            name="description" cols="30" rows="13" required>{{ $bug->description }}</textarea>
                    </div>
                    <div class="col-12 d-flex justify-content-end">
                        @method('PUT')
                        <button class="btn btn-success mx-3" type="submit">Update</button>
                        <a href="{{ route('bugs.index') }}" class="btn btn-primary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

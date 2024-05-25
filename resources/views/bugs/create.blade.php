@extends('layouts.base')

@section('content')

<div class="row g-0">
    <div class="col-lg-12 pe-lg-2">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">NEW BUG</h5>
            </div>
            <div class="card-body bg-light">
                <form class="row g-3" action="{{ url('dashboard/bugs') }}" method="POST">
                    @csrf
                    <div class="col-lg-4">
                        <label class="form-label font-weight-bold" for="bug_title">Bug Title</label>
                        <input class="form-control" placeholder="Enter bug title..." id="bug_title" name="title"
                            type="text" required />
                    </div>
                    <div class="col-lg-4">
                        <label class="form-label" for="bug_label">Bug Label</label>
                        <input class="form-control" id="bug_label" placeholder="Enter bug label..." name="label"
                            type="text" required />
                    </div>
                    <div class="col-lg-4">
                        <label class="form-label" for="bug_severity_id">Severity</label>
                        <select class="form-control" name="severity" id="bug_severity_id"
                            style="-webkit-appearance: menulist;" required >
                                <option value="" disabled selected>Select severity...</option>
                                 @foreach(App\Enums\Severity::values() as $name => $value)
                                 <option value="{{$name}}">{{$name}}</option>
                                 @endforeach
                          
                        </select>
                    </div>
                    <div class="col-lg-4">
                        <label class="form-label" for="assign_id">Assign To</label>
                        <select class="form-control" name="user_id" id="assign_id"
                            style="-webkit-appearance: menulist;" required >
                            <option value="" disabled selected>Assign person...</option>
                            @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-4">
                        <label class="form-label" for="status">Bug Status</label>
                        <select class="form-control" name="status" id="status_id"
                            style="-webkit-appearance: menulist;" required >
                            <option value="" disabled selected>Select status...</option>
                            @foreach(App\Enums\Status::values() as $name => $value)
                            <option value="{{$name}}">{{$name}}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-lg-4">
                        <label class="form-label" for="story_id">Parent</label>
                        <select class="form-control" name="story_id" id="story_id"
                            style="-webkit-appearance: menulist;" required >
                            <option value="" disabled selected>Select parent story...</option>
                            @foreach ($stories as $stories)
                            <option value="{{ $stories->id }}">{{ $stories->title }}</option>
                            @endforeach
                           
                        </select>
                    </div>

                    <div class="col-lg-12">
                        <label class="form-label" for="description_id">Description</label>
                        <textarea class="form-control" placeholder="Enter bug description here..." id="description_id"
                            name="description" cols="30" rows="13" required ></textarea>
                    </div>
                    <div class="col-12 d-flex justify-content-end">
                        <button class="btn btn-success mx-3" type="submit">Save </button>
                        <a href="{{ route('bugs.index') }}" class="btn btn-primary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
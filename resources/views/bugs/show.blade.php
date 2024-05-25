@extends('layouts.base')

@section('content')

<div class="row g-0">
    <div class="col-lg-6 pe-lg-2 offset-3 ">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Bug Details</h5>
            </div>
            <div class="card-body bg-light">
            
                    <div class="col-lg-8 offset-2">
                        <label class="form-label" for="title">Bug Title</label>
                        <input class="form-control" disabled id="title" type="text" name="title" value="{{ $bug->title }}" />
                    </div>
                    <div class="col-lg-8 offset-2">
                        <label class="form-label" for="label">Bug Label</label>
                        <input class="form-control" id="label" disabled type="text"
                            name="label" value="{{ $bug->label }}"  />
                    </div>
                    <div class="col-lg-8 offset-2">
                        <label class="form-label" for="severity_id">Bug Severity  </label>
                        <input type="text" value="{{ $bug->severity->value }}" class="form-control" disabled>
                    </div>
                    <div class="col-lg-8 offset-2">
                        <label class="form-label" for="assign_id">Assign To</label>  
                        <input type="text" value="{{ $user->name }}" class="form-control" disabled>
                    </div>
                    <div class="col-lg-8 offset-2">
                        <label class="form-label" for="status">Bug Status</label>
                        <input type="text" value="{{ $bug->status->value }}" class="form-control" disabled>
                    </div>
                    <div class="col-lg-8 offset-2">
                        <label class="form-label" for="parent_id">Parent</label>
                        <input type="text" value="{{ $story->title }}" class="form-control" disabled>
                    </div>
                    <div class="col-lg-8 offset-2">
                        <label class="form-label" for="description_id">Description</label>
                        <textarea class="form-control" placeholder="Enter bug description here..." id="description_id"
                            name="description" cols="30" rows="13" disabled>{{ $bug->description }}</textarea>
                    </div>
                    <div class="col-12 d-flex justify-content-center">
               
                <a href="{{ route('bugs.index') }}" class="btn btn-primary mt-2">Cancel</a>
            </div>
            
        </div>
    </div>
</div>

@endsection

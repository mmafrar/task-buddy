@extends('layouts.base')

@section('content')

<div class="row g-0">
    <div class="col-lg-6 pe-lg-2 offset-3">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0"> Stroy Details</h5>
            </div>
            <div class="card-body bg-light">
                <div class="col-lg-8 offset-2">
                    <label class="form-label" for="title">Story Title</label>
                    <input class="form-control" disabled value="{{ $story->title }}" id="title" name="title" type="text"
                        required />
                </div>
                <div class="col-lg-8 offset-2">
                    <label class="form-label" for="label">Story Label</label>
                    <input class="form-control" disabled value="{{ $story->label }}" id="label" name="label" type="text"
                        required />
                </div>
                <div class="col-lg-8 offset-2">
                    <label class="form-label" for="priority_id">Priority</label>
                    <input class="form-control" disabled value="{{ $story->priority }}" id="label" name="label"
                        type="text" required />
                </div>
                <div class="col-lg-8 offset-2">
                    <label class="form-label" for="assign_id">Assign To</label>
                    <input class="form-control" disabled value="{{ $story->assignee }}" id="label" name="label"
                        type="text" required />
                </div>
                <div class="col-lg-8 offset-2">
                    <label class="form-label" for="status">Story Status</label>
                    <input class="form-control" disabled value="{{ $story->status }}" id="label" name="label"
                        type="text" required />
                </div>
                <div class="col-lg-8 offset-2 p-0">
                    <label class="form-label" for="story_point_id">Story Points</label>
                    <div class="input-group input-group-sm" data-quantity="data-quantity">
                        <button type="button" disabled class="btn btn-lg btn-outline-secondary border border-300"
                            data-field="input-quantity" disabled data-type="minus">-</button>
                        <input disabled class="form-control text-center input-quantity input-spin-none" type="number"
                            min="0" value="{{ $story->points }}" id="story_point_id" name="points"
                            style="max-width: 100%;height:35px" />
                        <button type="button" disabled class="btn btn-lg btn-outline-secondary border border-300"
                            data-field="input-quantity" data-type="plus">+</button>
                    </div>
                </div>
                <div class="col-lg-8 offset-2">
                    <label class="form-label" for="description_id">Description</label>
                    <textarea class="form-control" disabled placeholder="Enter story description here..."
                        id="description_id" name="description" cols="30" rows="13"
                        required>{{ $story->description }}</textarea>
                </div>
                <div class="col-12 d-flex justify-content-center">
                    <a href="{{ route('stories.index') }}" class="btn btn-primary mt-2">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

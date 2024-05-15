@extends('layouts.base')

@section('content')

<div class="row g-0">
    <div class="col-lg-12 pe-lg-2">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">Update STORY</h5>
            </div>
            <div class="card-body bg-light">
                <form class="row g-3" action="{{ url('dashboard/stories/'.$story->id) }}" method="POST">
                    <div class="col-lg-4">
                        <label class="form-label" for="title">Story Title</label>
                        <input class="form-control" placeholder="Enter story title..." id="title" type="text"
                            name="title" value="{{ $story->title }}" required />
                    </div>
                    <div class="col-lg-4">
                        <label class="form-label" for="label">Story Label</label>
                        <input class="form-control" id="label" placeholder="Enter story label..." type="text"
                            name="label" value="{{ $story->label }}" required />
                    </div>
                    <div class="col-lg-4">
                        <label class="form-label" for="priority_id">Priority</label>
                        <select class="form-control" name="priority" id="priority_id"
                            style="-webkit-appearance: menulist;" required>
                            <option value="" disabled selected>Select priority...</option>
                            @foreach ($priorities as $key => $value)
                            <option value="{{ $key }}" @if ($key==$story->priority) selected="selected" @endif>{{ $value
                                }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-4">
                        <label class="form-label" for="assign_id">Assign To</label>
                        <select class="form-control" name="assignee" id="assign_id"
                            style="-webkit-appearance: menulist;" required>
                            <option value="" disabled selected>Assign person...</option>
                            @foreach ($users as $user)
                            <option value="{{ $user->id }}" @if ($user->id == $story->assignee) selected="selected"
                                @endif>{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-4">
                        <label class="form-label" for="status">Story Status</label>
                        <select class="form-control" name="status" id="status_id"
                            style="-webkit-appearance: menulist;" required >
                            <option value="" disabled selected>Select status...</option>
                            @foreach ($statuses as $key => $value)
                            <option value="{{ $key }}" @if ($key==$story->status) selected="selected" @endif>{{ $value
                            }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-4 p-0">
                        <label class="form-label" for="story_point_id">Story Points</label>
                        <div class="input-group input-group-sm" data-quantity="data-quantity">
                            <button type="button" class="btn btn-lg btn-outline-secondary border border-300"
                                data-field="input-quantity" data-type="minus">-</button>
                            <input class="form-control text-center input-quantity input-spin-none" type="number" min="0"
                                name="points" value="{{ $story->points }}" id="story_point_id"
                                style="max-width: 100%;height:35px" />
                            <button type="button" class="btn btn-lg btn-outline-secondary border border-300"
                                data-field="input-quantity" data-type="plus">+</button>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <label class="form-label" for="description_id">Description</label>
                        <textarea class="form-control" placeholder="Enter story description here..." id="description_id"
                            name="description" cols="30" rows="13" required>{{ $story->description }}</textarea>
                    </div>
                    <div class="col-12 d-flex justify-content-end">
                        @csrf
                        @method('PUT')
                        <button class="btn btn-success mx-3" type="submit">Update</button>
                </form>
                <a href="{{ route('list-stories') }}" class="btn btn-primary">Cancel</a>
            </div>
            </form>
        </div>
    </div>
</div>

@endsection

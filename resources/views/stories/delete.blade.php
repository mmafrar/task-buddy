@extends('layouts.base')

@section('content')

<div class="row flex-center">
    <div class="col-sm-10 col-md-8 col-lg-6 col-xl-5 col-xxl-4"><a class="d-flex flex-center mb-4"
            href="{{ route('dashboard') }}"><img class="me-2" src="{{ Vite::asset('resources/images/taskbuddy3.png') }}"
                alt="" width="58" /><span class="font-sans-serif fw-bolder fs-5 d-inline-block">TaskBuddy</span></a>
        <div class="card">
            <div class="card-body p-4 p-sm-5">
                <div class="text-center"><img class="d-block mx-auto mb-4"
                        src="{{ Vite::asset('resources/images/delete.png') }}" alt="Email" width="100" />
                    <h4 class="mb-2" style="color:red">Are you sure to delete this ?</h4>
                    <p>Once you delete, you will lose your data permanently ! </p>
                    <a class="btn btn-primary btn-sm mt-3" href="{{ route('stories.index') }}">
                        <span class="fas fa-chevron-left me-1" data-fa-transform="shrink-4 down-1">
                        </span>
                        Return to Story
                    </a>
                    <form action="{{ url('dashboard/stories/'.$story->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm mt-3" type="submit"
                            style="background-color:red;color:white">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
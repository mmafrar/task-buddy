@extends('layouts.base')

@section('content')

<div class="row gx-3">
    <div class="col-xxl-12 col-xl-12">
        <div class="card" id="ticketsTable"
            data-list='{"valueNames":["name","label","status","priority"],"page":11,"pagination":true,"fallback":"tickets-table-fallback"}'>
            <div class="card-header border-bottom border-200 px-0">
                <div class="d-lg-flex justify-content-between">
                    <div class="row flex-between-center gy-2 px-x1">
                        <div class="col-auto pe-0">
                            <h6 class="mb-0">All Bugs</h6>
                        </div>
                        <div class="col-auto">
                            <form action="{{ url('dashboard/bugs') }}" method="GET">
                                <div class="input-group input-search-width"><input
                                        class="form-control form-control-sm shadow-none" 
                                        placeholder="Search by name" name="title" /><button
                                        class="btn btn-sm btn-outline-secondary border-300 hover-border-secondary"><span
                                            class="fa fa-search fs--1" type="submit"></span></button></div>
                            </form>
                        </div>
                    </div>
                    <div class="border-bottom border-200 my-3"></div>
                    <div class="d-flex align-items-center justify-content-between justify-content-lg-end px-x1"><button
                            class="btn btn-sm btn-falcon-default d-xl-none" type="button" data-bs-toggle="offcanvas"
                            data-bs-target="#ticketOffcanvas" aria-controls="ticketOffcanvas"><span
                                class="fas fa-filter" data-fa-transform="shrink-4 down-1"></span><span
                                class="ms-1 d-none d-sm-inline-block">Filter</span></button>
                        <div class="d-flex align-items-center" id="table-ticket-replace-element">
                            <a class="btn btn-falcon-default btn-sm mx-2" href="{{ route('bugs.create') }}">
                                <span class="fas fa-plus" data-fa-transform="shrink-3"></span>
                                <span class="d-none d-sm-inline-block d-xl-none d-xxl-inline-block ms-1">New</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive scrollbar">
                    <table class="table table-sm mb-0 fs--1 table-view-tickets">
                        <thead class="text-800 bg-light">
                            <tr>
                                <th class="sort align-middle ps-2" data-sort="client">Assgin To</th>
                                <th class="sort align-middle" data-sort="subject" style="min-width:15.625rem">Title</th>
                                <th class="sort align-middle" data-sort="status">Status</th>
                                <th class="sort align-middle" data-sort="priority">Severity</th>
                                <th class="sort align-middle" data-sort="priority">Parent</th>
                                <th class="sort align-middle" data-sort="priority">Action</th>

                            </tr>
                        </thead>
                        <tbody class="list" id="table-ticket-body">
                            @foreach($bugs as $bug)
                            <tr>
                                <td class="align-middle client white-space-nowrap pe-3 pe-xxl-4 ps-2">
                                    <div class="d-flex align-items-center gap-2 position-relative">
                                        @foreach ($users as $user)
                                            @if ($user->id == $bug->user_id)
                                                <div class="avatar avatar-xl">
                                                    <div class="avatar-name rounded-circle"><span>{{ $user->id }}</span></div>
                                                </div>
                                                <h6 class="mb-0">{{ $user->name }}</h6>
                                            @endif
                                        @endforeach
                                    </div>
                                </td>
                                <td class="align-middle subject py-2 pe-4">{{
                                        $bug->title }}</td>
                                <td class="align-middle status fs-0 pe-4"><small
                                        class="badge rounded badge-subtle-success false">{{ $bug->status }}</small>
                                </td>
                                <td class="align-middle priority pe-4">
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="--falcon-circle-progress-bar:100"><svg class="circle-progress-svg"
                                                width="26" height="26" viewBox="0 0 120 120">
                                                <circle class="progress-bar-rail" cx="60" cy="60" r="54" fill="none"
                                                    stroke-linecap="round" stroke-width="12"></circle>
                                                <circle class="progress-bar-top" cx="60" cy="60" r="54" fill="none"
                                                    stroke-linecap="round" stroke="#e63757" stroke-width="12"></circle>
                                            </svg></div>
                                        <h6 class="mb-0 text-700">{{ $bug->severity }}</h6>
                                    </div>
                                </td>
                                <td class="align-middle fs-0 pe-4 text-center">
                                    @foreach ($stories as $story)
                                                @if ($story->id == $bug->story_id) 
                                                 <small class="ml-5 badge rounded badge-subtle-primary false">{{ $story->title }}</small> 
                                                 @endif
                                    @endforeach
                                </td>
                                <td class="align-middle subject py-2 pe-4">
                                    <a class="" href="{{ url('dashboard/bugs/'.$bug->id.'/edit') }}"><span
                                            class="icon-list-item"><i
                                                class="fas fa-pencil-alt text-success"></i></span></a>
                                    <a class="" href="{{ url('dashboard/bugs/'.$bug->id.'/delete') }}"><span
                                            class="icon-list-item"><i
                                                class="fas fa-trash-alt text-danger"></i></span></a>
                                     <a class="" href="{{ url('dashboard/bugs/'.$bug->id) }}"><span
                                            class="icon-list-item"><i
                                                class="fas fa-eye text-dark"></i></span></a>

                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="text-center d-none" id="tickets-table-fallback">
                        <p class="fw-bold fs-1 mt-3">No ticket found</p>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="d-flex justify-content-center"><button class="btn btn-sm btn-falcon-default me-1"
                        type="button" title="Previous" data-list-pagination="prev"><span
                            class="fas fa-chevron-left"></span></button>
                    <ul class="pagination mb-0"></ul><button class="btn btn-sm btn-falcon-default ms-1" type="button"
                        title="Next" data-list-pagination="next"><span class="fas fa-chevron-right"></span></button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

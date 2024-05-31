@extends('layouts.base')

@section('content')

<!-- new diagrams-->
<div class="row g-3 mb-3">
    <div class="col-xxl-12">
        <div class="row g-0 h-100">
            <div class="col-12 mb-3">
                <div class="card bg-light shadow-none">

                    <!--/.bg-holder-->
                    <div class="card-header d-flex align-items-center z-1 p-2">
                        <img src="{{ Vite::asset('resources/images/taskbuddy3.png') }}" alt="" width="50" />
                        <div class="">
                            <h4 class="mb-0 text-primary fw-bold">TaskBuddy<span class="text-info fw-medium"> Task Management System</span></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="row g-0">
                            <div class="col-md-6 border-200 border-bottom border-end-md pb-x1 pe-md-x1">
                                <div class="row g-0">
                                    <div class="col-6"><img class="mt-1"
                                            src="{{ Vite::asset('resources/images/hold-tickets.png') }}" alt=""
                                            width="39" />
                                        <h2 class="mt-2 mb-1 text-700 fw-normal">{{ $open_stories }}</h2>
                                        <h6 class="mb-0">Open Stories</h6>
                                    </div>
                                    <div class="col-6 d-flex align-items-center px-0">
                                        <div class="h-50 w-100"
                                            data-echarts='{"tooltip":{"trigger":"axis","formatter":"{b0} : {c0}"},"xAxis":{"data":["Week 1","Week 2","Week 3","Week 4","Week 5","Week 6"]},"series":[{"type":"line","data":[10,40,30,35,20,40],"color":"#2c7be5","smooth":true,"lineStyle":{"width":2},"areaStyle":{"color":{"type":"linear","x":0,"y":0,"x2":0,"y2":1,"colorStops":[{"offset":0,"color":"rgba(44, 123, 229, .25)"},{"offset":1,"color":"rgba(44, 123, 229, 0)"}]}}}],"grid":{"bottom":"2%","top":"2%","right":"0","left":"0px"}}'
                                            data-echart-responsive="true"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 ps-md-x1 pb-x1 pt-x1 pt-md-0 border-bottom border-200">
                                <div class="row g-0">
                                    <div class="col-6"><img class="mt-1"
                                            src="{{ Vite::asset('resources/images/open-tickets.png') }}" alt=""
                                            width="39" />
                                        <h2 class="mt-2 mb-1 text-700 fw-normal">{{ $open_bugs }}</h2>
                                        <h6 class="mb-0">Open Bugs</h6>
                                    </div>
                                    <div class="col-6 d-flex align-items-center px-0">
                                        <div class="h-50 w-100"
                                            data-echarts='{"tooltip":{"trigger":"axis","formatter":"{b0} : {c0}"},"xAxis":{"data":["Week 1","Week 2","Week 3","Week 4","Week 5","Week 6"]},"series":[{"type":"line","data":[10,12,16,14,20,25],"color":"#00d27a","smooth":true,"lineStyle":{"width":2},"areaStyle":{"color":{"type":"linear","x":0,"y":0,"x2":0,"y2":1,"colorStops":[{"offset":0,"color":"rgba(0, 210, 122, .25)"},{"offset":1,"color":"rgba(0, 210, 122, 0)"}]}}}],"grid":{"bottom":"2%","top":"2%","right":"0","left":"0px"}}'
                                            data-echart-responsive="true"></div>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="col-md-6 border-200 border-bottom border-bottom-md-0 border-end-md pt-x1 pe-md-x1 pb-x1 pb-md-0">
                                <div class="row g-0">
                                    <div class="col-6"><img class="mt-1"
                                            src="{{ Vite::asset('resources/images/due-tickets.png') }}" alt=""
                                            width="39" />
                                        <h2 class="mt-2 mb-1 text-700 fw-normal">{{ $completed_stories }}</h2>
                                        <h6 class="mb-0">Completed Stories</h6>
                                    </div>
                                    <div class="col-6 d-flex align-items-center px-0">
                                        <div class="h-50 w-100"
                                            data-echarts='{"tooltip":{"trigger":"axis","formatter":"{b0} : {c0}"},"xAxis":{"data":["Week 1","Week 2","Week 3","Week 4","Week 5","Week 6"]},"series":[{"type":"line","data":[15,10,15,10,12,10],"color":"#27bcfd","smooth":true,"lineStyle":{"width":2},"areaStyle":{"color":{"type":"linear","x":0,"y":0,"x2":0,"y2":1,"colorStops":[{"offset":0,"color":"rgba(39, 188, 253, .25)"},{"offset":1,"color":"rgba(39, 188, 253, 0)"}]}}}],"grid":{"bottom":"2%","top":"2%","right":"0","left":"0px"}}'
                                            data-echart-responsive="true"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 ps-md-x1 pt-x1">
                                <div class="row g-0">
                                    <div class="col-6"><img class="mt-1"
                                            src="{{ Vite::asset('resources/images/unassigned.png') }}" alt=""
                                            width="39" />
                                        <h2 class="mt-2 mb-1 text-700 fw-normal">{{ $completed_bugs }}</h2>
                                        <h6 class="mb-0">Completed Bugs</h6>
                                    </div>
                                    <div class="col-6 d-flex align-items-center px-0">
                                        <div class="h-50 w-100"
                                            data-echarts='{"tooltip":{"trigger":"axis","formatter":"{b0} : {c0}"},"xAxis":{"data":["Week 1","Week 2","Week 3","Week 4","Week 5","Week 6"]},"series":[{"type":"line","data":[10,15,12,11,14,12],"color":"#f5803e","smooth":true,"lineStyle":{"width":2},"areaStyle":{"color":{"type":"linear","x":0,"y":0,"x2":0,"y2":1,"colorStops":[{"offset":0,"color":"rgba(245, 128, 62, .25)"},{"offset":1,"color":"rgba(245, 128, 62, 0)"}]}}}],"grid":{"bottom":"2%","top":"2%","right":"0","left":"0px"}}'
                                            data-echart-responsive="true"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End of new diagrams --->

@endsection
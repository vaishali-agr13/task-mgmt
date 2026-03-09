@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Dashboard</h2>

    <div class="row">
        <div class="col-md-6">
            <div class="card text-white bg-primary mb-3">
                <div class="card-header">Total Projects</div>
                <div class="card-body">
                    <h3>{{ $totalProjects }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card text-white bg-success mb-3">
                <div class="card-header">Total Tasks</div>
                <div class="card-body">
                    <h3>{{ $totalTasks }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
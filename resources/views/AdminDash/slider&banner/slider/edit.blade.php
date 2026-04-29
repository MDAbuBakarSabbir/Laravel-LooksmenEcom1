@extends('layouts.adminLays.master')
@section('title')
    EDIT SLIDER
@endsection
@section('content')
    <div class="row">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Slider</h3>
                </div>
                <div class="card-body">
                    <form action="{{route('slider.update')}}" method="POST" enctype="multipart/form-data">
                    @csrf

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

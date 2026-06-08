@extends('layouts.app')

@push('styles')
    <link href="{{ asset('assets/css/404.css')}}" rel="stylesheet">
@endpush
@section('content')
<section class="error-page section">
<div class="page-404">
    <div class="outer">
        <div class="middle">
            <div class="inner">
                <!--BEGIN CONTENT-->
                <div class="inner-circle"><i class="fa fa-home"></i><span>404</span></div>
                <span class="inner-status">Oops! You're lost</span>
                <span class="inner-detail">
                    We can not find the page you're looking for. <br>
                    <a href="{{ url()->previous() }}" class="btn btn-info mtl"><i class="fa fa-home"></i>&nbsp;
                        ← Retour
                    </a> 
                </span>
            </div>
        </div>
    </div>
</div>
@endsection
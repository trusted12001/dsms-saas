@extends('layouts.app')
@section('title', 'DSMS | User Administration')
@section('workspace-sidebar')
@if(request()->routeIs('developer.*'))
@include('developer.sidebar')
@else
@include('business.sidebar')
@endif
@endsection
@section('workspace-header')
@if(request()->routeIs('developer.*'))
@include('developer.header')
@else
@include('business.header')
@endif
@endsection

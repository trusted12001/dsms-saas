@extends('layouts.app')
@section('title', 'DSMS | User Administration')
@section('workspace-sidebar')
@if(request()->routeIs('developer.*'))
@include('developer.sidebar')
@else
@include('super-admin.sidebar')
@endif
@endsection
@section('workspace-header')
@if(request()->routeIs('developer.*'))
@include('developer.header')
@else
@include('super-admin.header')
@endif
@endsection

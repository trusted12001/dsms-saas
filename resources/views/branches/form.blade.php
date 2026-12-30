@extends('business-admin.layout')
@section('workspace-content')
<h1 class="text-xl font-bold">{{ $branch?'Edit branch':'Add branch' }}</h1>
<form class="panel space-y-3" method="POST" action="{{ $branch?route('business.branches.update',$branch->id):route('business.branches.store') }}">@csrf @if($branch)@method('PUT')@endif
@if($errors->any())<div role="alert" class="text-red-700">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<div class="grid gap-3 sm:grid-cols-2">@foreach(['name'=>'Branch name','code'=>'Branch code','phone'=>'Telephone','email'=>'Email','address'=>'Address'] as $field=>$label)<label class="block font-medium">{{ $label }}<input name="{{ $field }}" value="{{ old($field,$branch?->$field) }}" class="dsms-control mt-1 block w-full" @required(in_array($field,['name','code']))></label>@endforeach
@foreach(['is_active'=>'Active','is_primary'=>'Primary branch'] as $field=>$label)<label class="block font-medium">{{ $label }}<select name="{{ $field }}" class="dsms-control mt-1 block w-full"><option value="1" @selected(old($field,$branch?->$field??($field==='is_active')))>Yes</option><option value="0" @selected(!old($field,$branch?->$field??($field==='is_active')))>No</option></select></label>@endforeach</div>
<fieldset><legend class="font-semibold">Assigned staff</legend><p class="text-xs text-slate-500">Staff may work at multiple branches. Owners have access to all branches.</p>@forelse($staff as $u)<label class="block py-1"><input type="checkbox" name="staff[]" value="{{ $u->id }}" @checked(in_array($u->id,old('staff',$assigned)))> {{ $u->name }} ({{ $u->email }})</label>@empty<p>No eligible staff accounts.</p>@endforelse</fieldset>
<button class="rounded-lg brand-fill px-4 py-2 text-white font-semibold">Save branch</button> <a class="rounded-lg border border-slate-300 px-4 py-2" href="{{ route('business.branches.index') }}">Cancel</a></form>
@endsection

@extends('layouts.app')
@section('title', 'DSMS | Organization & Branding')
@section('workspace-sidebar')
@include('developer.sidebar')
@endsection
@section('workspace-header')
@include('developer.header')
@endsection
@section('workspace-content')
<section><h1 class="text-xl font-bold sm:text-2xl">Organization &amp; Branding</h1><p class="text-slate-600">Customize this driving school installation.</p></section>
@if(session('status'))<p role="status" class="panel text-green-800">{{ session('status') }}</p>@endif
@if($errors->any())<div role="alert" class="panel text-red-800"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form novalidate method="POST" action="{{ route('developer.organization.update') }}" enctype="multipart/form-data" x-data="{ tab: @js($errors->any() ? 'profile' : (request('tab') === 'branding' ? 'branding' : 'profile')), name: @js(old('display_name', $settings->display_name)), theme: @js(old('theme', $settings->theme)), preview: '', remove: false }" class="space-y-3">
@csrf @method('PUT')
<div class="panel flex flex-wrap gap-2" aria-label="Configuration sections">
@foreach(['profile'=>'Organization profile','branding'=>'Branding & logo','theme'=>'Theme selection'] as $key=>$label)
<button type="button" @click="tab=@js($key)" :aria-pressed="tab===@js($key)" :class="tab===@js($key) ? 'brand-soft brand-text font-semibold' : 'text-slate-600'" class="rounded px-3 py-2">{{ $label }}</button>
@endforeach
</div>
<div class="grid gap-3 lg:grid-cols-[1.8fr_1fr]">
<div class="panel space-y-3">
<section x-show="tab==='profile'" class="space-y-3"><h2 class="font-bold">School information</h2>
@foreach(['registered_name'=>['Registered school name','text',150], 'display_name'=>['Display name','text',80], 'email'=>['Email address','email',255], 'phone'=>['Phone number','tel',40], 'website'=>['Website','url',255]] as $field=>[$label,$type,$max])
<div><label for="{{ $field }}" class="mb-1 block font-medium">{{ $label }} @if(in_array($field,['registered_name','display_name']))* @endif</label><input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" maxlength="{{ $max }}" value="{{ old($field,$settings->$field) }}" @if($field==='display_name') x-model="name" @endif class="w-full rounded-lg border border-slate-300 px-3 py-2"></div>
@endforeach
<label for="address" class="block font-medium">Business address</label><textarea id="address" name="address" maxlength="1000" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('address',$settings->address) }}</textarea>
</section>
<section x-cloak x-show="tab==='branding'" class="space-y-3"><h2 class="font-bold">School logo</h2><p class="text-slate-600">PNG, JPEG or WebP, up to 2 MB and 4096 × 4096 pixels.</p><label for="logo" class="block font-medium">Upload or replace logo</label><input id="logo" type="file" name="logo" accept="image/png,image/jpeg,image/webp" @change="if(preview) URL.revokeObjectURL(preview); preview=$event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : ''; remove=false" class="block w-full text-sm"><label class="flex items-center gap-2"><input type="checkbox" name="remove_logo" value="1" x-model="remove" @change="if(remove){ if(preview) URL.revokeObjectURL(preview); preview=''; document.getElementById('logo').value='' }"> Remove existing logo</label></section>
<section x-cloak x-show="tab==='theme'" class="space-y-3"><h2 class="font-bold">Theme selection</h2><div class="grid gap-3 sm:grid-cols-2">
@foreach($themes as $key=>$label)
<label class="cursor-pointer rounded-lg border border-slate-300 p-3" :class="theme===@js($key) ? 'ring-2 ring-[var(--brand-focus)]' : ''"><span data-theme="{{ $key }}" class="mb-2 flex h-20 overflow-hidden rounded-lg border border-slate-200" style="background:var(--brand-surface)"><span class="w-1/4" style="background:var(--brand-dark)"></span><span class="flex flex-1 items-center justify-center gap-2"><span class="h-8 w-1/4 rounded" style="background:var(--brand-primary)"></span><span class="h-12 w-1/4 rounded" style="background:var(--brand-secondary)"></span><span class="h-6 w-1/4 rounded" style="background:var(--brand-accent)"></span></span></span><input type="radio" name="theme" value="{{ $key }}" x-model="theme" @checked(old('theme',$settings->theme)===$key)> {{ $label }}</label>
@endforeach
</div></section>
</div>
<aside class="panel self-start space-y-3"><h2 class="font-bold">Identity preview</h2><div :data-theme="theme" class="rounded-lg p-5 text-center text-white" style="background:var(--brand-dark)"><template x-if="preview && !remove"><img :src="preview" alt="Logo preview" class="mx-auto mb-3 size-16 rounded bg-white object-contain"></template>@if($settings->logo_path)<img x-show="!preview && !remove" src="{{ route('organization.logo') }}" alt="Current logo" class="mx-auto mb-3 size-16 rounded bg-white object-contain">@endif<p class="break-words text-xl font-bold" x-text="name || 'DSMS'"></p><p class="text-xs">Driving School</p></div><p class="text-xs text-slate-600">Single organization · Developer-managed · Applies across workspaces after saving.</p></aside>
</div>
<div class="flex justify-end gap-2"><a href="{{ route('developer.home') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2">Cancel</a><button type="submit" class="rounded-lg brand-fill px-4 py-2 font-semibold text-white">Save changes</button></div>
</form>
@endsection

@extends('business-admin.layout')
@section('workspace-content')
<h1 class="text-xl font-bold sm:text-2xl">Roles & permissions</h1><p class="text-slate-600">Read-only business role permissions. Permission definitions are developer-managed.</p>
<section class="panel overflow-x-auto"><table class="w-full text-left whitespace-nowrap"><thead><tr><th class="p-3" scope="col">Permission</th>@foreach($businessRoles as $role)<th class="p-3" scope="col">{{ str($role)->replace('-',' ')->title() }}</th>@endforeach</tr></thead><tbody class="divide-y divide-slate-100">@foreach($permissions as $permission)<tr><th scope="row" class="p-3 font-medium">{{ $permission }}</th>@foreach($businessRoles as $role)<td class="p-3">{{ !isset($roles[$role]) ? 'Unavailable' : ($roles[$role]->permissions->contains('name',$permission) ? 'Allowed' : '—') }}</td>@endforeach</tr>@endforeach</tbody></table></section>
@endsection

<?php

namespace App\Http\Controllers;

use App\Support\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class OrganizationController extends Controller
{
    public function edit()
    {
        return view('developer.organization', ['settings'=>Organization::settings(), 'themes'=>Organization::THEMES]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'registered_name'=>'required|string|max:150', 'display_name'=>'required|string|max:80',
            'email'=>'nullable|email|max:255', 'phone'=>'nullable|string|max:40',
            'website'=>'nullable|url:http,https|max:255', 'address'=>'nullable|string|max:1000',
            'theme'=>['required', Rule::in(array_keys(Organization::THEMES))],
            'logo'=>'nullable|image|mimes:png,jpg,jpeg,webp|max:2048|dimensions:max_width=4096,max_height=4096',
            'remove_logo'=>'nullable|boolean',
        ]);
        $disk = Storage::disk('local');
        $new = null;
        if ($request->hasFile('logo')) {
            $new = $request->file('logo')->store('organization-logos', 'local');
            abort_unless($new, 500);
        }
        unset($data['logo'], $data['remove_logo']);
        try {
            $old = DB::transaction(function () use ($data, $new, $request) {
                $row = DB::table('organization_settings')->where('id', 1)->lockForUpdate()->first();
                abort_unless($row, 503);
                if ($new || $request->boolean('remove_logo')) {
                    $data['logo_path'] = $new;
                }
                DB::table('organization_settings')->where('id', 1)->update($data + ['updated_at'=>now()]);
                return array_key_exists('logo_path', $data) ? $row->logo_path : null;
            });
        } catch (\Throwable $e) {
            if ($new) { $disk->delete($new); }
            throw $e;
        }
        if ($old && $old !== $new) { $disk->delete($old); }
        return redirect()->route('developer.organization')->with('status', 'Organization settings saved.');
    }

    public function logo()
    {
        $path = Organization::settings()->logo_path;
        $disk = Storage::disk('local');
        abort_unless($path && $disk->exists($path), 404);
        $mime = $disk->mimeType($path);
        abort_unless(in_array($mime, ['image/png','image/jpeg','image/webp'], true), 404);
        return $disk->response($path, null, ['Content-Type'=>$mime, 'X-Content-Type-Options'=>'nosniff', 'Cache-Control'=>'no-store']);
    }
}

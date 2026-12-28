<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

final class Organization
{
    public const THEMES = ['electric-fusion' => 'Electric Fusion', 'cyber-mint' => 'Cyber Mint', 'neon-aurora' => 'Neon Aurora', 'solar-pulse' => 'Solar Pulse'];

    public static function settings(): object
    {
        try {
            $row = DB::table('organization_settings')->where('id', 1)->first();
        } catch (\Illuminate\Database\QueryException $e) {
            $row = null;
        }
        $settings = (object) array_merge(['registered_name'=>'DSMS', 'display_name'=>'DSMS', 'email'=>null, 'phone'=>null, 'website'=>null, 'address'=>null, 'theme'=>null, 'logo_path'=>null], (array) $row);
        $theme = $settings->theme ?? config('dsms.theme');
        $settings->theme = isset(self::THEMES[$theme]) ? $theme : 'electric-fusion';
        if ($settings->logo_path && !\Illuminate\Support\Facades\Storage::disk('local')->exists($settings->logo_path)) {
            $settings->logo_path = null;
        }
        return $settings;
    }
}

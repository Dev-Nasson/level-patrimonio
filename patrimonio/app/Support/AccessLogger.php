<?php

namespace App\Support;

use App\Models\AccessLog;
use Illuminate\Http\Request;

class AccessLogger
{
    public static function log(Request $request, string $action, ?string $description = null): void
    {
        try {
            $user = $request->user();
            if (!$user) {
                return;
            }

            $agent = (string) $request->userAgent();

            AccessLog::create([
                'user_id' => $user->id,
                'action' => $action,
                'description' => $description,
                'route_name' => optional($request->route())->getName(),
                'method' => $request->method(),
                'path' => '/' . ltrim($request->path(), '/'),
                'ip_address' => $request->ip(),
                'device' => self::detectDevice($agent),
                'platform' => self::detectPlatform($agent),
                'browser' => self::detectBrowser($agent),
                'user_agent' => $agent,
                'session_id' => $request->session()->getId(),
            ]);
        } catch (\Throwable $e) {
            // não interrompe a aplicação
        }
    }

    protected static function detectDevice(string $agent): string
    {
        $a = strtolower($agent);

        if (str_contains($a, 'ipad') || str_contains($a, 'tablet')) {
            return 'Tablet';
        }

        if (str_contains($a, 'mobile') || str_contains($a, 'android') || str_contains($a, 'iphone')) {
            return 'Mobile';
        }

        return 'Desktop';
    }

    protected static function detectPlatform(string $agent): string
    {
        $a = strtolower($agent);

        return match (true) {
            str_contains($a, 'windows') => 'Windows',
            str_contains($a, 'android') => 'Android',
            str_contains($a, 'iphone'), str_contains($a, 'ipad'), str_contains($a, 'ios') => 'iOS',
            str_contains($a, 'mac os'), str_contains($a, 'macintosh') => 'macOS',
            str_contains($a, 'linux') => 'Linux',
            default => 'Desconhecido',
        };
    }

    protected static function detectBrowser(string $agent): string
    {
        $a = strtolower($agent);

        return match (true) {
            str_contains($a, 'edg/') => 'Edge',
            str_contains($a, 'opr/'), str_contains($a, 'opera') => 'Opera',
            str_contains($a, 'chrome/') && !str_contains($a, 'edg/') => 'Chrome',
            str_contains($a, 'firefox/') => 'Firefox',
            str_contains($a, 'safari/') && !str_contains($a, 'chrome/') => 'Safari',
            default => 'Desconhecido',
        };
    }
}

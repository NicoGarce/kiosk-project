<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class SettingsController extends Controller
{
    public function show()
    {
        if (! auth()->user() || ! auth()->user()->is_admin) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $row = AppSetting::where('key', 'openai_api_key')->first();
        $has = $row && $row->value;

        return response()->json([
            'has_api_key' => (bool) $has,
        ]);
    }

    public function store(Request $request)
    {
        if (! auth()->user() || ! auth()->user()->is_admin) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $request->validate(['api_key' => 'nullable|string']);
        $val = $request->input('api_key');
        $row = AppSetting::firstOrNew(['key' => 'openai_api_key']);
        if ($val) {
            $row->value = Crypt::encryptString($val);
        } else {
            $row->value = null;
        }
        $row->save();

        return response()->json(['ok' => true]);
    }

    // internal helper - not exposed via route
    public static function getDecryptedApiKey()
    {
        $row = AppSetting::where('key', 'openai_api_key')->first();
        if (! $row || ! $row->value) {
            return null;
        }
        try {
            return Crypt::decryptString($row->value);
        } catch (\Throwable $e) {
            return null;
        }
    }
}

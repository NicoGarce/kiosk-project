<?php

use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\AIController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\FAQController;
use App\Http\Middleware\ForceJson;
use App\Models\User;
use Illuminate\Http\Middleware\HandleCors;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| These routes are intended for the Vue kiosk frontend and admin panel.
| They are grouped so CORS and JSON response middleware are applied.
|
*/

Route::middleware([
    HandleCors::class,
    ForceJson::class,
])->group(function () {
    // Example health check for the frontend
    Route::get('/ping', function (Request $request) {
        return response()->json(['ok' => true]);
    });

    // Place future API routes here
    // FAQ endpoints
    Route::get('/faqs', [FAQController::class, 'index']);
    Route::post('/faqs', [FAQController::class, 'store']);
    Route::put('/faqs/{id}', [FAQController::class, 'update']);
    Route::delete('/faqs/{id}', [FAQController::class, 'destroy']);

    // Document endpoints
    Route::get('/documents', [DocumentController::class, 'index']);
    Route::post('/documents/upload', [DocumentController::class, 'upload']);
    Route::delete('/documents/{id}', [DocumentController::class, 'destroy']);

    // AI endpoint
    Route::post('/ask-ai', [AIController::class, 'query']);

    // Basic user management for admin UI (requires auth)
    Route::middleware('auth')->group(function () {
        Route::get('/users', function () {
            return User::select('id', 'name', 'email', 'is_admin', 'created_at')->get();
        });

        Route::post('/users', function (Request $r) {
            $data = $r->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|string|min:6',
                'is_admin' => 'sometimes|boolean',
            ]);

            $u = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'is_admin' => $data['is_admin'] ?? false,
            ]);

            return response()->json($u->only(['id', 'name', 'email', 'is_admin', 'created_at']));
        });

        Route::delete('/users/{id}', function ($id) {
            $actor = auth()->user();
            if (! $actor || ! $actor->is_admin) {
                return response()->json(['message' => 'Forbidden'], 403);
            }

            $u = User::findOrFail($id);
            // prevent deleting the current authenticated user
            if (auth()->id() === (int) $u->id) {
                return response()->json(['message' => 'Cannot delete yourself'], 422);
            }
            $u->delete();

            return response()->json(['ok' => true]);
        });

        Route::post('/users/{id}/toggle-admin', function ($id) {
            $actor = auth()->user();
            if (! $actor || ! $actor->is_admin) {
                return response()->json(['message' => 'Forbidden'], 403);
            }

            $u = User::findOrFail($id);
            $u->is_admin = ! $u->is_admin;
            $u->save();

            return response()->json($u);
        });
        // Admin settings (store / retrieve API keys)
        Route::get('/admin/settings', [SettingsController::class, 'show']);
        Route::post('/admin/settings', [SettingsController::class, 'store']);
    });
});

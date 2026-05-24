<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', [
            'settings' => AppSetting::allValues(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:100'],
            'site_description' => ['nullable', 'string', 'max:500'],
            'quiz_questions_per_quiz' => ['required', 'integer', 'min:1', 'max:50'],
            'quiz_time_limit_seconds' => ['nullable', 'integer', 'min:0', 'max:7200'],
        ]);

        $validated['quiz_time_limit_seconds'] ??= 0;

        AppSetting::setMany($validated);

        return back()->with('status', 'Settings updated.');
    }
}

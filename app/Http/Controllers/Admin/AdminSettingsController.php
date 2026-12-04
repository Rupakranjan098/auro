<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\AdminAuditLog;
use Illuminate\Http\Request;

class AdminSettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        $auditLogs = AdminAuditLog::latest()->take(20)->get();

        return view('admin.settings.index', compact('settings', 'auditLogs'));
    }

    public function update(Request $request)
    {
        $data = $request->except(['_token']);

        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        AdminAuditLog::record('updated_settings', 'settings', ['keys' => array_keys($data)]);

        return redirect()->back()->with('success', 'Restaurant and SEO settings updated successfully.');
    }

    public function auditLogs()
    {
        $logs = AdminAuditLog::latest()->paginate(25);
        return view('admin.settings.audit-logs', compact('logs'));
    }
}


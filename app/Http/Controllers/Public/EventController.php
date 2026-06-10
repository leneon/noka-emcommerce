<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\VisitEvent;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function visit(Request $request)
    {
        $data = $request->validate([
            'sessionId' => 'nullable|string',
            'path'      => 'nullable|string',
        ]);

        VisitEvent::create([
            'session_id' => $data['sessionId'] ?? null,
            'path'       => $data['path'] ?? null,
            'user_agent' => $request->userAgent(),
            'ip'         => $request->ip(),
        ]);

        return response()->json(['ok' => true], 201);
    }
}

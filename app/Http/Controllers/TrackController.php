<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\StockOut;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrackController extends Controller
{
    /**
     * Tampilkan daftar seluruh aktivitas foreman/mandor,
     * terbaru di atas, bisa difilter per user.
     */
    public function index(Request $request): View
    {
        $logs = ActivityLog::with('user')
            ->when($request->filled('user_id'), fn ($q) => $q->where('user_id', $request->user_id))
            ->when($request->filled('action'), fn ($q) => $q->where('action', $request->action))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $users = User::whereIn('id',
            ActivityLog::distinct()->pluck('user_id')
        )->orderBy('name')->get(['id', 'name']);

        // Kumpulkan stock_out_id yang ada di deskripsi log untuk eager-load foto sampai
        $stockOutIds = $logs->map(function ($log) {
            $decoded = json_decode($log->description, true);

            return is_array($decoded) && isset($decoded['stock_out_id'])
                ? (int) $decoded['stock_out_id']
                : null;
        })->filter()->unique()->values()->all();

        $arrivalPhotos = StockOut::with('arrivalPhotographer')
            ->whereIn('id', $stockOutIds)
            ->whereNotNull('arrival_photo')
            ->get(['id', 'arrival_photo', 'arrival_photo_at', 'arrival_photo_by'])
            ->keyBy('id');

        return view('dash.track.index', [
            'logs' => $logs,
            'users' => $users,
            'arrivalPhotos' => $arrivalPhotos,
        ]);
    }
}

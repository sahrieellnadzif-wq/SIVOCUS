<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $filter = $request->query('filter') === 'unread' ? 'unread' : 'all';

        $baseQuery = $filter === 'unread'
            ? $user->unreadNotifications()
            : $user->notifications();

        $notifications = $baseQuery->latest()->paginate(15)->withQueryString();
        $totalCount = $user->notifications()->count();
        $unreadCount = $user->unreadNotifications()->count();

        return view('notifications.index', compact(
            'user',
            'notifications',
            'filter',
            'totalCount',
            'unreadCount'
        ));
    }

    public function markAsRead(Request $request, string $id): RedirectResponse
    {
        $notification = Auth::user()->notifications()->findOrFail($id);

        if ($notification->unread()) {
            $notification->markAsRead();
        }

        if ($request->boolean('stay')) {
            return back()->with('success', 'Notifikasi ditandai sudah dibaca.');
        }

        $targetUrl = $notification->data['action_url'] ?? null;

        if (is_string($targetUrl) && str_starts_with($targetUrl, '/')) {
            return redirect($targetUrl);
        }

        return redirect()->route('notifications.index');
    }

    public function markAllAsRead(): RedirectResponse
    {
        Auth::user()->unreadNotifications()->update(['read_at' => now()]);

        return back()->with('success', 'Semua notifikasi berhasil ditandai sudah dibaca.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->delete();

        return back()->with('success', 'Notifikasi berhasil dihapus.');
    }
}

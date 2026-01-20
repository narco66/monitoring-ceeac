<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Str;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(): View
    {
        $user = request()->user();
        $notifications = $user
            ? $this->applyFilters($user->notifications()->latest())->paginate(20)->withQueryString()
            : collect();

        return view('notifications.index', compact('notifications'));
    }

    public function export()
    {
        $user = request()->user();
        if (!$user) {
            abort(403);
        }

        $query = $this->applyFilters($user->notifications()->latest());

        $filename = 'notifications_'.now()->format('Ymd_His').'.csv';

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Statut', 'Priorite', 'Etape', 'Action', 'Message', 'Lien', 'Date']);

            $query->chunk(200, function ($notifications) use ($handle) {
                foreach ($notifications as $notification) {
                    $data = $notification->data ?? [];
                    $row = [
                        $notification->read_at ? 'Lue' : 'Non lue',
                        $data['priorite'] ?? 'normal',
                        $data['etat'] ?? 'N/A',
                        $data['action'] ?? 'Action',
                        $data['message'] ?? '',
                        $data['lien'] ?? '',
                        optional($notification->created_at)->format('d/m/Y H:i'),
                    ];

                    fputcsv($handle, array_map([$this, 'sanitizeCsvValue'], $row));
                }
            });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function markRead(DatabaseNotification $notification): RedirectResponse
    {
        $user = request()->user();
        if (!$user || (int) $notification->notifiable_id !== (int) $user->id) {
            abort(403);
        }

        $notification->markAsRead();

        $redirect = request('redirect');
        if ($this->isSafeRedirect($redirect)) {
            return redirect()->to($redirect);
        }

        return back();
    }

    public function markAllRead(): RedirectResponse
    {
        $user = request()->user();
        if ($user) {
            $user->unreadNotifications->markAsRead();
        }

        return back();
    }

    private function applyFilters($query)
    {
        $status = request('status');
        $priorite = request('priorite');

        if ($status === 'unread') {
            $query->whereNull('read_at');
        } elseif ($status === 'read') {
            $query->whereNotNull('read_at');
        }

        if (in_array($priorite, ['critique', 'normal'], true)) {
            $query->where('data->priorite', $priorite);
        }

        return $query;
    }

    private function sanitizeCsvValue($value): string
    {
        $string = (string) $value;
        if (Str::startsWith($string, ['=', '+', '-', '@'])) {
            return "'".$string;
        }

        return $string;
    }

    private function isSafeRedirect(?string $redirect): bool
    {
        if (!$redirect || !is_string($redirect)) {
            return false;
        }

        if (!Str::startsWith($redirect, '/')) {
            return false;
        }

        return !Str::startsWith($redirect, ['//', '/\\']);
    }
}

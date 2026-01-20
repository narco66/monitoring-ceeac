<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Notifications
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="dashboard-hero">
                    <div>
                        <div class="dashboard-eyebrow">SUIVI</div>
                        <div class="dashboard-title">Historique des notifications</div>
                        <div class="dashboard-subtitle">Toutes les notifications in-app, lues et non lues.</div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="chip">Total: {{ $notifications->total() }}</span>
                        <span class="chip">MAJ: {{ now()->format('d/m/Y') }}</span>
                    </div>
                </div>

                <div class="panel p-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                    <div class="text-sm text-slate-600">
                        {{ $notifications->total() }} notification(s)
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <form method="GET" action="{{ route('notifications.index') }}" class="flex flex-wrap items-center gap-2">
                            <select name="status" class="rounded border-slate-300 text-sm">
                                <option value="">Toutes</option>
                                <option value="unread" @selected(request('status') === 'unread')>Non lues</option>
                                <option value="read" @selected(request('status') === 'read')>Lues</option>
                            </select>
                            <select name="priorite" class="rounded border-slate-300 text-sm">
                                <option value="">Toutes priorites</option>
                                <option value="critique" @selected(request('priorite') === 'critique')>Critique</option>
                                <option value="normal" @selected(request('priorite') === 'normal')>Normal</option>
                            </select>
                            <button type="submit" class="px-3 py-2 rounded bg-slate-100 text-sm text-slate-700">Filtrer</button>
                            @if (request()->has('status') || request()->has('priorite'))
                                <a href="{{ route('notifications.index') }}" class="text-sm text-slate-500">Reinitialiser</a>
                            @endif
                        </form>
                        <a href="{{ route('notifications.export', request()->query()) }}" class="text-sm text-slate-700">Exporter CSV</a>
                        <form method="POST" action="{{ route('notifications.read-all') }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-sm text-blue-600">Tout marquer lu</button>
                        </form>
                    </div>
                </div>

                <div class="panel overflow-hidden">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Statut</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Message</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Priorite</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Etape</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Date</th>
                                <th class="px-4 py-3 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($notifications as $notification)
                                @php
                                    $data = $notification->data ?? [];
                                    $isCritical = ($data['priorite'] ?? null) === 'critique';
                                @endphp
                                <tr class="{{ $notification->read_at ? '' : 'bg-blue-50/30' }}">
                                    <td class="px-4 py-3">
                                        <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-semibold {{ $notification->read_at ? 'bg-slate-100 text-slate-600' : 'bg-blue-100 text-blue-700' }}">
                                            {{ $notification->read_at ? 'Lue' : 'Non lue' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="font-semibold text-slate-800">{{ $data['title'] ?? 'Action requise' }}</div>
                                        <div class="text-xs text-slate-600">{{ $data['message'] ?? 'Une action est requise.' }}</div>
                                    </td>
                                    <td class="px-4 py-3">
                                        @if ($isCritical)
                                            <span class="inline-flex items-center rounded-full bg-rose-100 text-rose-700 px-2 py-1 text-xs font-semibold">Critique</span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-slate-100 text-slate-600 px-2 py-1 text-xs font-semibold">Normal</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-slate-600">
                                        {{ $data['etat'] ?? 'N/A' }} • {{ $data['action'] ?? 'Action' }}
                                    </td>
                                    <td class="px-4 py-3 text-slate-600">{{ $notification->created_at?->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 py-3 text-right">
                                        <div class="inline-flex items-center gap-3">
                                            @if (!empty($data['lien']))
                                                <a href="{{ $data['lien'] }}" class="text-blue-600">Ouvrir</a>
                                            @endif
                                            @if (!$notification->read_at)
                                                <form method="POST" action="{{ route('notifications.read', $notification) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="text-slate-600">Marquer lu</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">
                                        Aucune notification.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="pt-2">
                    {{ $notifications->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

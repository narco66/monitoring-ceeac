<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Administration - Roles & permissions
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
                @php
                    $groupedPermissions = $permissions
                        ->groupBy(function ($permission) {
                            $parts = explode('.', $permission->name);
                            return strtoupper($parts[0] ?? 'AUTRES');
                        })
                        ->sortKeys();
                    $totalPermissions = $permissions->count();
                @endphp
                <div class="dashboard-hero">
                    <div>
                        <div class="dashboard-eyebrow">ADMINISTRATION</div>
                        <div class="dashboard-title">Roles & permissions</div>
                        <div class="dashboard-subtitle">Inventaire des roles et droits associes.</div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="chip">Roles: {{ $roles->count() }}</span>
                        <span class="chip">Permissions: {{ $permissions->count() }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <div class="panel p-4">
                        <div class="text-sm font-semibold text-slate-700 mb-3">Roles (edition)</div>
                        <div class="space-y-4">
                            @forelse ($roles as $role)
                                @php
                                    $assignedCount = $role->permissions->count();
                                @endphp
                                <form method="POST" action="{{ route('admin.roles.update', $role) }}" class="rounded-lg border border-slate-100 p-3 space-y-3" data-role-form>
                                    @csrf
                                    @method('PATCH')

                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div>
                                            <div class="text-sm font-semibold text-slate-800">{{ $role->name }}</div>
                                            <div class="text-xs text-slate-500">{{ $assignedCount }} / {{ $totalPermissions }} permissions actives</div>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <button type="button" class="px-2 py-1 text-xs border border-slate-200 rounded text-slate-600" data-action="select-all">
                                                Tout cocher
                                            </button>
                                            <button type="button" class="px-2 py-1 text-xs border border-slate-200 rounded text-slate-600" data-action="select-none">
                                                Tout decocher
                                            </button>
                                            <button type="submit" class="px-3 py-1 text-xs bg-slate-900 text-white rounded">
                                                Enregistrer
                                            </button>
                                        </div>
                                    </div>

                                    <div class="space-y-2">
                                        @foreach ($groupedPermissions as $group => $items)
                                            <details class="rounded border border-slate-100 bg-slate-50/60" @if ($loop->first) open @endif>
                                                <summary class="cursor-pointer px-3 py-2 text-xs font-semibold text-slate-700 uppercase tracking-wide flex items-center justify-between">
                                                    <span>{{ $group }}</span>
                                                    <span class="text-[11px] text-slate-500">{{ $items->count() }}</span>
                                                </summary>
                                                <div class="px-3 pb-3 pt-2 grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-slate-600">
                                                    @foreach ($items as $permission)
                                                        <label class="flex items-center gap-2 rounded bg-white border border-slate-100 px-2 py-1">
                                                            <input
                                                                type="checkbox"
                                                                name="permissions[]"
                                                                value="{{ $permission->name }}"
                                                                @checked($role->permissions->contains('name', $permission->name))
                                                            >
                                                            <span>{{ $permission->name }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </details>
                                        @endforeach
                                    </div>
                                </form>
                            @empty
                                <div class="text-sm text-slate-500">Aucun role.</div>
                            @endforelse
                        </div>
                    </div>

                    <div class="panel p-4">
                        <div class="text-sm font-semibold text-slate-700 mb-3">Permissions (referentiel)</div>
                        <div class="space-y-2">
                            @forelse ($groupedPermissions as $group => $items)
                                <div class="rounded border border-slate-100 bg-slate-50/60">
                                    <div class="px-3 py-2 text-xs font-semibold text-slate-700 uppercase tracking-wide flex items-center justify-between">
                                        <span>{{ $group }}</span>
                                        <span class="text-[11px] text-slate-500">{{ $items->count() }}</span>
                                    </div>
                                    <div class="px-3 pb-3 pt-1 grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-slate-600">
                                        @foreach ($items as $permission)
                                            <span class="px-2 py-1 rounded bg-white border border-slate-100">
                                                {{ $permission->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @empty
                                <div class="text-sm text-slate-500">Aucune permission.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script>
            document.querySelectorAll('[data-role-form]').forEach((form) => {
                form.addEventListener('click', (event) => {
                    const action = event.target?.getAttribute('data-action');
                    if (!action) return;
                    const checkboxes = form.querySelectorAll('input[type="checkbox"][name="permissions[]"]');
                    checkboxes.forEach((checkbox) => {
                        checkbox.checked = action === 'select-all';
                    });
                });
            });
        </script>
    @endpush
</x-app-layout>

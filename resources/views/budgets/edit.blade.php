<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editer budget
        </h2>
    </x-slot>

    <div class="ceeac-dashboard">
        <div class="dashboard-shell py-8">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div class="dashboard-hero">
                    <div>
                        <div class="dashboard-eyebrow">BUDGETS & FINANCES</div>
                        <div class="dashboard-title">Editer un budget</div>
                        <div class="dashboard-subtitle">Mettez a jour les enveloppes et la devise.</div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="chip">Element: {{ $budgetLigne->papElement?->code }}</span>
                        <span class="chip">Annee: {{ $budgetLigne->annee }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('budgets.update', $budgetLigne) }}" class="panel p-6 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Element PAP</label>
                        <select name="pap_element_id" class="mt-1 block w-full rounded border-gray-300">
                            @foreach ($elements as $element)
                                <option value="{{ $element->id }}" @selected(old('pap_element_id', $budgetLigne->pap_element_id) == $element->id)>
                                    {{ $element->code }} - {{ $element->libelle }}
                                </option>
                            @endforeach
                        </select>
                        @error('pap_element_id') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4" data-budget-calc>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Budget CEEAC</label>
                            <input type="number" step="0.01" name="budget_ceeac" value="{{ old('budget_ceeac', $budgetLigne->budget_ceeac) }}" class="mt-1 block w-full rounded border-gray-300" data-budget-ceeac>
                            @error('budget_ceeac') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Budget Partenaires</label>
                            <input type="number" step="0.01" name="budget_partenaires" value="{{ old('budget_partenaires', $budgetLigne->budget_partenaires) }}" class="mt-1 block w-full rounded border-gray-300" data-budget-partenaires>
                            @error('budget_partenaires') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Budget Total</label>
                            <input type="number" step="0.01" name="budget_total" value="{{ old('budget_total', $budgetLigne->budget_total) }}" readonly class="mt-1 block w-full rounded border-gray-300 bg-gray-50" data-budget-total>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Devise</label>
                            <input type="text" name="devise" value="{{ old('devise', $budgetLigne->devise) }}" class="mt-1 block w-full rounded border-gray-300">
                            @error('devise') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Annee budgetaire</label>
                            <input type="number" name="annee" value="{{ old('annee', $budgetLigne->annee) }}" class="mt-1 block w-full rounded border-gray-300">
                            @error('annee') <div class="text-sm text-red-600">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('budgets.show', $budgetLigne) }}" class="px-4 py-2 bg-gray-100 rounded">Annuler</a>
                        <button type="submit" class="px-4 py-2 bg-[#1E4ED8] text-white rounded">Mettre a jour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        (function () {
            const wrap = document.querySelector('[data-budget-calc]');
            if (!wrap) return;
            const ceeac = wrap.querySelector('[data-budget-ceeac]');
            const partenaires = wrap.querySelector('[data-budget-partenaires]');
            const total = wrap.querySelector('[data-budget-total]');

            function compute() {
                const a = parseFloat(ceeac.value || 0);
                const b = parseFloat(partenaires.value || 0);
                total.value = (a + b).toFixed(2);
            }

            ceeac.addEventListener('input', compute);
            partenaires.addEventListener('input', compute);
            compute();
        })();
    </script>
    @endpush
</x-app-layout>

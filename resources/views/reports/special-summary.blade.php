<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Relatório Especial de Pontos
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="GET" action="{{ route('reports.special-summary') }}" class="mb-6">
                        </form>

                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID Reg.</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Funcionário</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cargo</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Idade</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Gestor</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Data e Hora</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($records as $record)
                                <tr>
                                    <td class="px-6 py-4">{{ $record->record_id }}</td>
                                    <td class="px-6 py-4">{{ $record->employee_name }}</td>
                                    <td class="px-6 py-4">{{ $record->employee_role }}</td>
                                    <td class="px-6 py-4">{{ $record->employee_age }}</td>
                                    <td class="px-6 py-4">{{ $record->manager_name ?? 'N/A' }}</td>
                                    <td class="px-6 py-4">{{ \Carbon\Carbon::parse($record->recorded_at)->format('d/m/Y H:i:s') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">Nenhum registro encontrado para o período.</td>
                                </tr>
                            @forelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Cadastrar Novo Funcionário
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form method="POST" action="{{ isset($employee) ? route('employees.update', $employee->id) : route('employees.store') }}">
                        @if(isset($employee))
                        @method('PATCH')
                        @endif
                        @csrf

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block font-medium text-sm text-gray-700">Nome Completo</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $employee->name ?? '') }}" required class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @error('name')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="cpf" class="block font-medium text-sm text-gray-700">CPF</label>
                                <input type="text" name="cpf" id="cpf" value="{{ old('cpf', $employee->cpf ?? '') }}" placeholder="000.000.000-00" required class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @error('cpf')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block font-medium text-sm text-gray-700">Email</label>
                                <input type="email" name="email" id="email" value="{{ old('email', $employee->email ?? '') }}" required class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @error('email')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="born_at" class="block font-medium text-sm text-gray-700">Data de Nascimento</label>
                                <input type="date" name="born_at" id="born_at" value="{{ old('born_at', $employee->born_at ?? '') }}" required class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @error('born_at')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="password" class="block font-medium text-sm text-gray-700">Senha</label>
                                <input type="password" name="password" id="password" required class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                @error('password')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="password_confirmation" class="block font-medium text-sm text-gray-700">Confirmar Senha</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" required class="block mt-1 w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            <div>
                                <label for="cep" class="block font-medium text-sm text-gray-700">CEP</label>
                                <input type="text" name="cep" id="cep" value="{{ old('cep') }}" placeholder="00000-000" required class="block mt-1 w-full ...">
                                @error('cep') ... @enderror
                            </div>

                            <div class="md:col-span-3">
                                <label for="address_display" class="block font-medium text-sm text-gray-700">Endereço</label>
                                <input type="text" id="address_display" disabled class="block mt-1 w-full bg-gray-100 ...">
                                <input type="hidden" name="address" id="address">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mt-4">
                            <div>
                                <label for="number" class="block font-medium text-sm text-gray-700">Número</label>
                                <input type="text" name="number" id="number" value="{{ old('number') }}" required class="block mt-1 w-full ...">
                                @error('number') ... @enderror
                            </div>

                            <div>
                                <label for="complement" class="block font-medium text-sm text-gray-700">Complemento</label>
                                <input type="text" name="complement" id="complement" value="{{ old('complement') }}" class="block mt-1 w-full ...">
                            </div>

                            <div class="md:col-span-2">
                                <label for="neighborhood_display" class="block font-medium text-sm text-gray-700">Bairro</label>
                                <input type="text" id="neighborhood_display" disabled class="block mt-1 w-full bg-gray-100 ...">
                                <input type="hidden" name="neighborhood" id="neighborhood">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                            <div>
                                <label for="city_display" class="block font-medium text-sm text-gray-700">Cidade</label>
                                <input type="text" id="city_display" disabled class="block mt-1 w-full bg-gray-100 ...">
                                <input type="hidden" name="city" id="city">
                            </div>

                            <div>
                                <label for="state_display" class="block font-medium text-sm text-gray-700">Estado</label>
                                <input type="text" id="state_display" disabled class="block mt-1 w-full bg-gray-100 ...">
                                <input type="hidden" name="state" id="state">
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
                                Cadastrar Funcionário
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.getElementById('cep').addEventListener('blur', function() {
            const cep = this.value.replace(/\D/g, '');

            if (cep.length === 8) {
                setAddressFields('...');

                fetch(`https://viacep.com.br/ws/${cep}/json/`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.erro) {
                            setAddressFields('');
                            alert('CEP não encontrado.');
                        } else {
                            document.getElementById('address_display').value = data.logradouro;
                            document.getElementById('neighborhood_display').value = data.bairro;
                            document.getElementById('city_display').value = data.localidade;
                            document.getElementById('state_display').value = data.uf;

                            document.getElementById('address').value = data.logradouro;
                            document.getElementById('neighborhood').value = data.bairro;
                            document.getElementById('city').value = data.localidade;
                            document.getElementById('state').value = data.uf;

                            document.getElementById('number').focus();
                        }
                    })
                    .catch(error => {
                        console.error('Erro ao consultar o CEP:', error);
                        setAddressFields('');
                    });
            } else {
                setAddressFields('');
            }
        });

        function setAddressFields(value) {
            document.getElementById('address_display').value = value;
            document.getElementById('neighborhood_display').value = value;
            document.getElementById('city_display').value = value;
            document.getElementById('state_display').value = value;

            document.getElementById('address').value = value;
            document.getElementById('neighborhood').value = value;
            document.getElementById('city').value = value;
            document.getElementById('state').value = value;
        }
    </script>
    @endpush
</x-app-layout>

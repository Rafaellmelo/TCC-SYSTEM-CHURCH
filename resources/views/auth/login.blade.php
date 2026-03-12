<x-guest-layout>
    <div class="min-h-screen flex flex-col items-center justify-center bg-gradient-to-r from-indigo-500 to-blue-600">
        <div class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md">
            <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
                Acesso ao Sistema
            </h2>

            <!-- Mensagem de status da sessão -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- E-mail -->
                <div class="mb-4">
                    <x-input-label for="email" :value="__('E-mail')" />
                    <x-text-input id="email"
                                  class="block mt-1 w-full"
                                  type="email"
                                  name="email"
                                  :value="old('email')"
                                  required autofocus
                                  autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Senha -->
                <div class="mb-4">
                    <x-input-label for="password" :value="__('Senha')" />
                    <x-text-input id="password"
                                  class="block mt-1 w-full"
                                  type="password"
                                  name="password"
                                  required
                                  autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Lembrar-me -->
                <div class="flex items-center mb-4">
                    <input id="remember_me"
                           type="checkbox"
                           class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                           name="remember">
                    <label for="remember_me" class="ms-2 text-sm text-gray-600">
                        {{ __('Lembrar-me') }}
                    </label>
                </div>

                <!-- Botão e link -->
                <div class="flex items-center justify-between">
                    @if (Route::has('password.request'))
                        <a class="text-sm text-indigo-600 hover:text-indigo-800"
                           href="{{ route('password.request') }}">
                            {{ __('Esqueceu sua senha?') }}
                        </a>
                    @endif

                    <x-primary-button class="ms-3">
                        {{ __('Entrar') }}
                    </x-primary-button>
                    
                </div>

                <div class="text-center mt-6">
    <p class="text-sm text-gray-600">
        Não tem uma conta?
        <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-800 font-semibold">
            Criar conta
        </a>
    </p>
</div>

            </form>
        </div>
    </div>
</x-guest-layout>

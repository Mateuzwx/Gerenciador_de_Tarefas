<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Larabrary - Login</title>
    <script src="https://kit.fontawesome.com/84f304a498.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="{{ asset('images/logo_site.png') }}" type="image/x-icon">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 flex flex-col min-h-screen font-inter">
    <header class="h-28 bg-white shadow-lg p-4 md:px-12 flex justify-center items-center">
        <div class="flex items-center gap-10">
            <img src="{{ asset('images/logo_site.png') }}" alt="Logo do Larabrary" class="h-16">
            <span class="text-red-600 text-3xl font-extrabold">Larabrary</span>
        </div>
    </header>

    <main class="flex-grow flex flex-col items-center justify-center py-12 px-4">
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg shadow"
                role="alert">
                <p>{{ session('success') }}</p>
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-lg shadow" role="alert">
                <p>{{ session('error') }}</p>
            </div>
        @endif
        @if ($errors->any())
            <div class="bg-orange-100 border-l-4 border-orange-500 text-orange-700 p-4 mb-6 rounded-lg shadow" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="bg-white p-8 md:p-12 rounded-3xl shadow-xl w-full max-w-xl mx-auto text-center">
            <h1 class="text-4xl font-bold text-red-900 mb-6">Acessar sua conta</h1>
            <form action="#" method="POST" class="flex flex-col gap-y-6">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2 text-left">Email</label>
                    <input type="email" id="email" name="email"
                        class="w-full border border-gray-300 p-3 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-300"
                        placeholder="seu@email.com" required>
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2 text-left">Senha</label>
                    <input type="password" id="password" name="password"
                        class="w-full border border-gray-300 p-3 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-300"
                        placeholder="********" required>
                </div>
                <button type="submit"
                    class="mt-4 bg-red-600 text-white font-semibold py-3 px-8 rounded-full shadow-lg hover:bg-red-700 transition-colors duration-300 cursor-pointer">
                    <i class="fas fa-sign-in-alt mr-2"></i> Acessar
                </button>
            </form>
            <p class="mt-6 text-sm text-gray-600">
                Ainda não tem uma conta? <a href="#" class="text-red-600 font-semibold hover:underline">Cadastre-se</a>
            </p>
        </div>
    </main>

    <footer class="h-14 bg-red-600 flex items-center justify-center w-full shadow-inner">
        <p class="text-white text-xs font-medium">Desenvolvido por Prof. Esp. Anderson Choren - 2025</p>
    </footer>
</body>
</html>
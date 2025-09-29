<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Larabrary - Cadastro de Usuário</title>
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
    <div class="bg-orange-100 border-l-4 border-orange-500 text-orange-700 p-4 mt-6 mx-4 rounded-lg shadow" role="alert">
        <ul>
            @foreach ($errors->all() as $error)
                <li>Mensagem de erro</li>
            @endforeach
        </ul>
    </div>
    <main class="flex-grow flex items-center justify-center py-12 px-4">
        <div class="bg-white p-8 md:p-12 rounded-3xl shadow-xl w-full max-w-xl mx-auto text-center">
            <h1 class="text-4xl font-bold text-red-900 mb-6">Cadastrar novo usuário</h1>
            <form action="#" method="POST" class="flex flex-col gap-y-6">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2 text-left">Nome</label>
                    <input type="text" id="name" name="name"
                        class="w-full border border-gray-300 p-3 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-300"
                        placeholder="Seu nome completo">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2 text-left">Email</label>
                    <input type="email" id="email" name="email"
                        class="w-full border border-gray-300 p-3 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-300"
                        placeholder="seu@email.com">
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2 text-left">Senha</label>
                    <input type="password" id="password" name="password"
                        class="w-full border border-gray-300 p-3 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-300"
                        placeholder="********">
                </div>
                <div>
                    <label for="password_confirmation"
                        class="block text-sm font-medium text-gray-700 mb-2 text-left">Repetir Senha</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                        class="w-full border border-gray-300 p-3 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-300"
                        placeholder="********">
                </div>
                <button type="submit"
                    class="mt-4 bg-red-600 text-white font-semibold py-3 px-8 rounded-full shadow-lg hover:bg-red-700 transition-colors duration-300">
                    <i class="fas fa-user-plus mr-2"></i> Cadastrar
                </button>
            </form>
            <p class="mt-6 text-sm text-gray-600">
                Já tem uma conta? <a href="#" class="text-red-600 font-semibold hover:underline">Faça login</a>
            </p>
        </div>
    </main>

    <footer class="h-14 bg-red-600 flex items-center justify-center w-full shadow-inner">
        <p class="text-white text-xs font-medium">Desenvolvido por Prof. Esp. Anderson Choren - 2025</p>
    </footer>
</body>

</html>

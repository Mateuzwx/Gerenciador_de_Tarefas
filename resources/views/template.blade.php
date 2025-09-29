<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Larabrary - @yield('title')</title>
    <script src="https://kit.fontawesome.com/84f304a498.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="shortcut icon" href="{{ asset('images/logo_site.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('build/assets/app-xd7Q30eo.css') }}">
    <script src="{{ asset('build/assets/app-DNxiirP_.js') }}"></script>
</head>

<body class="bg-gray-100 flex flex-col min-h-screen font-inter">

    <header class="h-28 bg-white shadow-lg p-4 md:px-12 flex justify-between items-center z-10">
        <a href="#" class="flex items-center gap-4">
            <img src="{{ asset('images/logo_site.png') }}" alt="Logo do Larabrary" class="h-16">
            <span class="text-red-600 text-3xl font-extrabold">Larabrary</span>
        </a>

        <nav class="flex gap-8 text-gray-700 text-sm font-medium">
            <a href="{{ route('books.index') }}"
                class="relative after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-red-600 hover:after:w-full after:transition-all after:duration-300">
                Dashboard
            </a>
            <a href="{{ route('books.create') }}"
                class="relative after:absolute after:bottom-0 after:left-0 after:w-0 after:h-0.5 after:bg-red-600 hover:after:w-full after:transition-all after:duration-300">
                Cadastrar Novo Livro
            </a>
        </nav>

        <div class="flex items-center gap-3 text-red-600 text-sm font-semibold">
            <i class="fas fa-user-circle fa-2x"></i>
            <span>Olá, Visitante, <a href="#" class="font-bold">Sair</a></span>
        </div>
    </header>

    <main class="flex-grow container mx-auto px-4 py-12">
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

        @yield('content')
    </main>

    <footer class="h-14 bg-red-600 flex items-center justify-center w-full shadow-inner">
        <p class="text-white text-xs font-medium">Desenvolvido por Prof. Esp. Anderson Choren - 2025</p>
    </footer>
    @stack('scripts')
</body>

</html>
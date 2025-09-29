@extends('template')
@section('title', 'Dashboard')
@section('content')
    <div class="flex flex-col items-center mb-10 w-full">
        <form action="#" method="GET" class="w-full flex gap-4 items-center max-w-xl">
            <input type="text" name="filter" placeholder="Buscar por título ou autor..."
                class="flex-grow p-3 rounded-full bg-white border border-gray-300 focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-300">
            <button type="submit"
                class="bg-red-600 text-white font-semibold py-3 px-8 rounded-full shadow-lg hover:bg-red-700 transition-colors duration-300 cursor-pointer">
                <i class="fas fa-search mr-2"></i> Buscar
            </button>
        </form>
    </div>
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 w-full">
        <div class="bg-white p-6 rounded-2xl shadow-lg hover:shadow-xl transition-shadow duration-300">
            <div class="flex justify-center mb-4">
                <img src="https://m.media-amazon.com/images/I/41+v+OkpeEL._SL1000_.jpg" alt="Capa do livro"
                    class="rounded-lg shadow-md w-full max-w-[150px]">
            </div>
            <div>
                <h2 class="text-xl font-bold text-red-800">Laravel 12: Criando Aplicações Web</h2>
                <p class="text-gray-700 mt-2">Autor: <span class="font-medium">Nanderson Castro</span></p>
            </div>
            <div class="mt-4 flex justify-end items-center">
                <a href="#"
                    class="bg-red-600 text-white font-semibold py-2 px-6 rounded-full shadow-md hover:bg-red-700 transition-colors duration-300">
                    <i class="fas fa-eye mr-2"></i> Detalhes
                </a>
            </div>
        </div>
    </section>
    <div class="bg-orange-100 border-l-4 border-orange-500 text-center text-orange-700 p-4 mb-6 rounded-lg shadow"
        role="alert">
        <p>Nenhum livro encontrado. Tente ajustar o filtro de busca ou <a class="font-bold" href="#">cadastre um novo livro</a>.</p>
    </div>
@endsection

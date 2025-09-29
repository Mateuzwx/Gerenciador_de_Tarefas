@extends('template')
@section('title', 'Detalhes do Livro')
@section('content')
    <div class="flex flex-col items-center w-full">
        <div class="bg-white p-8 md:p-12 rounded-3xl shadow-xl w-full max-w-4xl">
            <div class="mb-8">
                <p class="text-xs font-semibold uppercase text-gray-500">Título</p>
                <p class="text-4xl font-bold text-red-800 mt-1 break-words">Laravel 12: Criando Aplicações Web</p>
            </div>

            <div class="flex flex-col md:flex-row gap-8 items-start">
                <div class="flex-shrink-0 w-full md:w-1/3 flex justify-center">
                    <img src="https://m.media-amazon.com/images/I/41+v+OkpeEL._SL1000_.jpg" alt="Capa do livro"
                        class="rounded-lg shadow-lg w-full max-w-xs">
                </div>

                <div class="flex-grow w-full">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-6 gap-x-12">
                        <div class="border-b border-gray-200 pb-4">
                            <p class="text-xs font-semibold uppercase text-gray-500">ISBN</p>
                            <p class="text-2xl font-bold text-red-800 mt-1">B0821QWBP2</p>
                        </div>
                        <div class="border-b border-gray-200 pb-4">
                            <p class="text-xs font-semibold uppercase text-gray-500">Autor</p>
                            <p class="text-2xl font-bold text-red-800 mt-1">Nanderson Castro</p>
                        </div>
                        <div class="border-b border-gray-200 pb-4">
                            <p class="text-xs font-semibold uppercase text-gray-500">Ano de Publicação</p>
                            <p class="text-2xl font-bold text-red-800 mt-1">2019</p>
                        </div>
                        <div class="border-b border-gray-200 pb-4">
                            <p class="text-xs font-semibold uppercase text-gray-500">Gênero</p>
                            <p class="text-2xl font-bold text-red-800 mt-1">Tecnologia / Programação</p>
                        </div>
                        <div class="border-b border-gray-200 pb-4">
                            <p class="text-xs font-semibold uppercase text-gray-500">Páginas</p>
                            <p class="text-2xl font-bold text-red-800 mt-1">453</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8">
                <p class="text-xs font-semibold uppercase text-gray-500">Sinopse</p>
                <p class="text-lg text-gray-700 mt-1 leading-relaxed">Laravel é um fullstack framework criado por Taylor Otwell e tornou-se bem popular desde sua criação no mercado de desenvolvimento web com PHP, sua popularidade se dá pela facilidade de utilização e de sua facilidade em entregar uma aplicação sem muitos problemas e demora o que favorece a produtividade e entrega de novos softwares para o mercado.O Laravel é um framework largamente utilizado e requisitado em diversas vagas de emprego Brasil a fora e mundo! Seguir estudando e focando no framework com toda a certeza te trará mais oportunidades tanto empregatícias quanto na entrega e desenvolvimento de novos projetos pessoais e de negócios!</p>
            </div>

            <div class="mt-10 flex justify-center gap-4">
                <a href="#"
                    class="bg-red-600 text-white font-semibold py-3 px-8 rounded-full shadow-lg hover:bg-red-700 transition-colors duration-300">
                    <i class="fas fa-pencil-alt mr-2"></i> Editar
                </a>
                <form id="delete-form" action="#" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="confirmDelete()"
                        class="bg-gray-400 text-white font-semibold py-3 px-8 rounded-full shadow-lg hover:bg-gray-500 transition-colors duration-300 cursor-pointer">
                        <i class="fas fa-trash-alt mr-2"></i> Deletar
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete() {
            Swal.fire({
                title: 'Tem certeza?',
                text: "Você não poderá reverter isso!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sim, deletar!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form').submit();
                }
            });
        }
    </script>
@endpush

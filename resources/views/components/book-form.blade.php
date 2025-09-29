@props(['book' => null, 'action' => '#', 'isEdit' => false])

<form action="{{ $action }}" method="POST" class="bg-white p-10 md:p-16 rounded-3xl shadow-xl w-full max-w-4xl mx-auto">
    @csrf
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12">
        <div>
            <label for="isbn" class="block text-sm font-medium text-gray-700 mb-2">ISBN <span class="text-red-600">*</span></label>
            <input type="text" id="isbn" name="isbn" value="{{ $book->isbn ?? '' }}"
                class="w-full border border-gray-300 p-3 rounded-xl @if($isEdit) bg-gray-100 cursor-not-allowed @else focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-300 @endif"
                placeholder="Ex: 978-3-16-148410-0" @if($isEdit) readonly @endif required>
        </div>
        <div>
            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Título <span class="text-red-600">*</span></label>
            <input type="text" id="title" name="title" value="{{ $book->title ?? '' }}"
                class="w-full border border-gray-300 p-3 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-300"
                placeholder="Ex: O Senhor dos Anéis" required>
        </div>
        <div>
            <label for="author" class="block text-sm font-medium text-gray-700 mb-2">Autor <span class="text-red-600">*</span></label>
            <input type="text" id="author" name="author" value="{{ $book->author ?? '' }}"
                class="w-full border border-gray-300 p-3 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-300"
                placeholder="Ex: J.R.R. Tolkien" required>
        </div>
        <div>
            <label for="publishedYear" class="block text-sm font-medium text-gray-700 mb-2">Ano de Publicação <span class="text-red-600">*</span></label>
            <input type="number" id="publishedYear" name="publishedYear" value="{{ $book->publishedYear ?? '' }}"
                class="w-full border border-gray-300 p-3 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-300"
                placeholder="Ex: 1954" required>
        </div>
        <div>
            <label for="genre" class="block text-sm font-medium text-gray-700 mb-2">Gênero <span class="text-red-600">*</span></label>
            <select id="genre" name="genre" class="w-full border border-gray-300 p-3 rounded-xl bg-white focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-300" required>
                <option value="">Selecione um gênero</option>
                <option value="Ficção Científica" {{ ($book->genre ?? '') == 'Ficção Científica' ? 'selected' : '' }}>Ficção Científica</option>
                <option value="Fantasia" {{ ($book->genre ?? '') == 'Fantasia' ? 'selected' : '' }}>Fantasia</option>
                <option value="Mistério / Suspense" {{ ($book->genre ?? '') == 'Mistério / Suspense' ? 'selected' : '' }}>Mistério / Suspense</option>
                <option value="Romance" {{ ($book->genre ?? '') == 'Romance' ? 'selected' : '' }}>Romance</option>
                <option value="Terror / Horror" {{ ($book->genre ?? '') == 'Terror / Horror' ? 'selected' : '' }}>Terror / Horror</option>
                <option value="Aventura" {{ ($book->genre ?? '') == 'Aventura' ? 'selected' : '' }}>Aventura</option>
                <option value="Biografia" {{ ($book->genre ?? '') == 'Biografia' ? 'selected' : '' }}>Biografia</option>
                <option value="História" {{ ($book->genre ?? '') == 'História' ? 'selected' : '' }}>História</option>
                <option value="Infanto-Juvenil" {{ ($book->genre ?? '') == 'Infanto-Juvenil' ? 'selected' : '' }}>Infanto-Juvenil</option>
                <option value="Poesia" {{ ($book->genre ?? '') == 'Poesia' ? 'selected' : '' }}>Poesia</option>
                <option value="Autoajuda" {{ ($book->genre ?? '') == 'Autoajuda' ? 'selected' : '' }}>Autoajuda</option>
                <option value="Tecnologia / Programação" {{ ($book->genre ?? '') == 'Tecnologia / Programação' ? 'selected' : '' }}>Tecnologia / Programação</option>
            </select>
        </div>
        <div>
            <label for="numberOfPages" class="block text-sm font-medium text-gray-700 mb-2">Páginas <span class="text-red-600">*</span></label>
            <input type="number" id="numberOfPages" name="numberOfPages" value="{{ $book->numberOfPages ?? '' }}"
                class="w-full border border-gray-300 p-3 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-300"
                placeholder="Ex: 1178" required>
        </div>
        <div class="md:col-span-2">
            <label for="cover_url" class="block text-sm font-medium text-gray-700 mb-2">URL da Capa <span class="text-red-600">*</span></label>
            <input type="url" id="cover_url" name="cover_url" value="{{ $book->cover_url ?? '' }}"
                class="w-full border border-gray-300 p-3 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-300"
                placeholder="Ex: https://exemplo.com/capa.jpg" required>
        </div>
        <div class="md:col-span-2">
            <label for="synopsis" class="block text-sm font-medium text-gray-700 mb-2">Sinopse <span class="text-red-600">*</span></label>
            <textarea id="synopsis" name="synopsis" rows="4"
                class="w-full border border-gray-300 p-3 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-300"
                placeholder="Breve resumo sobre o livro..." required>{{ $book->synopsis ?? '' }}</textarea>
        </div>
    </div>
    <div class="mt-10 flex justify-end gap-4">
        @if ($isEdit)
            <a href="#" class="bg-gray-400 text-white font-semibold py-3 px-8 rounded-full shadow-lg hover:bg-gray-500 transition-colors duration-300">
                <i class="fas fa-times-circle mr-2"></i> Cancelar
            </a>
            @method('put')
            <button type="submit" class="bg-red-600 text-white font-semibold py-3 px-8 rounded-full shadow-lg hover:bg-red-700 transition-colors duration-300 cursor-pointer">
                <i class="fas fa-save mr-2"></i> Salvar Alterações
            </button>
        @else
            <button type="submit" class="bg-red-600 text-white font-semibold py-3 px-8 rounded-full shadow-lg hover:bg-red-700 transition-colors duration-300 cursor-pointer">
                <i class="fas fa-plus-circle mr-2"></i> Cadastrar Livro
            </button>
        @endif
    </div>
</form>
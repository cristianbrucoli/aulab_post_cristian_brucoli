<x-layout>
    <div class="container-fluid p-5 bg-whiteC text-center">
        <div class="row justify-content-center">
            <div class="col-12">
                <h1 class="display-1 ">Modifica l'articolo</h1>
            </div>
        </div>
    </div>
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8">
                <form action="{{route('article.update', $article)}}" method="POST" class="bg-whiteC p-5 shadow" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="title" class="form-label">Titolo</label>
                        <input type="text" class="form-control" id="title" name="title" value="{{$article->title}}" >
                        @error('title')
                        <span class="text-accentC">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="subtitle" class="form-label">Sottotitolo</label>
                        <input type="text" class="form-control" id="subtitle" name="subtitle" value="{{$article->subtitle}}">
                        @error('subtitle')
                        <span class="text-accentC">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label>immagine attuale</label>
                        <img src="{{Storage::url($article->image)}}" alt="{{$article->title}}" class="w-50 d-flex">
                    </div>
                    <div class="mb-3">
                        <label for="image" class="form-label">Nuova immagine</label>
                        <input type="file" class="form-control" id="image" name="image">
                        @error('image')
                        <span class="text-accentC">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="category" class="form-label">Categoria</label>
                        <select name="category" id="category" class="form-control">
                            <option selected disabled>Seleziona una categoria</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @if($article->category_id == $category->id) selected @endif >{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category')
                        <span class="text-accentC">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="tags" class="form-label">Tags</label>
                        <input type="text" class="form-control" id="tags" name="tags" value="{{$article->tags->implode('name', ', ')}}">
                        <span class="small text-muted fst-italic">dividi ogni tag con una virgola</span>
                        @error('tags')
                        <span class="text-accentC">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="body" class="form-label">Corpo del testo</label>
                        <textarea name="body" id="body" cols="30" rows="7" class="form-control">{{$article->body}}</textarea>
                        @error('body')
                        <span class="text-accentC">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="mt-3 d-flex justify-content-center flex-column align-items-center">
                        <button type="submit" class="btn bg-main">Modifica articolo</button>
                        <a href="{{ route('homepage') }}" class="text-accentC mt-2">torna alla home</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layout>
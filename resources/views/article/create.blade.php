<x-layout>
    <div class="container-fluid p-5 bg-whiteC text-center">
        <div class="row justify-content-center">
            <div class="col-12">
            <h1 class="display-1 ">INSERISCI UN ARTICOLO</h1>
            </div>
        </div>
    </div>

    <div class="container my-5">
     <div class="row justify-content-center">
        <div class="col-12 col-md-8">
            <form action="{{ route('article.store') }}" method="POST" class="card p-5 shadow bg-whiteC"  enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="title" class="form-label">Titolo</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}">
                    @error('title')
                    <span class="text-accentC">{{$message}}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="subtitle" class="form-label">Sottotitolo</label>
                    <input type="text" class="form-control" id="subtitle" name="subtitle" value="{{ old('subtitle') }}">
                    @error('subtitle')
                    <span class="text-accentC">{{$message}}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">Immagine</label>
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
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category')
                    <span class="text-accentC">{{$message}}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="body" class="form-label">Corpo del testo</label>
                    <textarea name="body" id="body" cols="30" rows="7" class="form-control">{{ old('body') }}</textarea>
                    @error('body')
                    <span class="text-accentC">{{$message}}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="tags" class="form-label">Tags</label>
                    <input type="text" class="form-control" id="tags" name="tags" value="{{ old('tags') }}">
                    <span class="small text-muted fst-italic">dividi ogni tag con una virgola</span>
                    @error('tags')
                    <span class="text-accentC">{{$message}}</span>
                    @enderror
                </div>
                <div class="mt-3 d-flex justify-content-center flex-column align-items-center">
                    <button type="submit" class="btn bg-main">inserisci articolo</button>
                    <a href="{{ route('homepage') }}" class="text-accentC mt-2">torna alla home</a>
                </div>
            </form>
        </div>
     </div>
    </div>
</x-layout>
                
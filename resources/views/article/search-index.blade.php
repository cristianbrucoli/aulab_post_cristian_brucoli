<x-layout>
    <div class="container-fluid p-5 bg-whiteC text-center">
        <div class="row justify-content-center">
            <div class="col-12">
                <h1 class="display-1 ">Tutti gli articoli trovati per {{$query}}</h1>
            </div>
        </div>
    </div>
    <div class="container my-5">
        <div class="row justify-content-evenly">
            @foreach ($articles as $article)
            <div class="col-12 col-md-3">
                <div class="card bg-whiteC" style="width: 18rem;">
                    <img src="{{ Storage::url($article->image)}}" class="card-img-top" alt="immagine dell'articolo: {{$article->title}}">
                    <div class="card-body">
                        <h5 class="card-title">{{$article->title}}</h5>
                        <p class="card-subtitle">{{$article->subtitle}}</p>
                        @if ($article->category)
                        <p class="small text-muted">categoria:
                            <a href="{{route('article.byCategory', $article->category)}}" class="text-capitalize text-muted">{{$article->category->name}}</a>
                        </p>
                        @else
                        <p class="small text-muted">nessuna categoria</p>
                        @endif
                        <p class="small text-muted my-0">
                            @foreach ($article->tags as $tag)
                            #{{$tag->name}}
                            @endforeach
                        </p>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center bg-main">
                        <p> redatto il {{$article->created_at->format('d/m/Y')}} <br>
                            da <a href="{{route('article.byUser', $article->user)}}" class="text-capitalize text-muted">{{$article->user->name}}</a> </p>
                        <a href="{{route('article.show', $article)}}" class="btn bg-whiteC">leggi</a>
                    </div>
                </div>
            </div>
            @endforeach
            
                
            
        </div>
    </div>
</x-layout>
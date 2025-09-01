<x-layout>
    <div class="container-fluid p-5 bg-whiteC text-center">
        <div class="row justify-content-center">
            <div class="col-12">
                <h1 class="display-1 ">CAREERS</h1>
            </div>
        </div>
    </div>
    <div class="container my-5">
        <div class="row">
            <div class="col-12 col-md-6">
                <form action="{{route('careers.submit')}}"  method="POST" class="card p-5 shadow bg-whiteC">
                    @csrf
                    <div class="mb-3">
                        <label for="role" class="form-label">per quale ruolo ti stai candidando?</label>
                        <select name="role" id="role" class="form-control">
                            
                            <option  value="" selected disabled>Seleziona il ruolo</option>
                            @if (!Auth::user()->is_admin)
                            <option class="bg-whiteC" value="admin">Amministratore</option>
                            @endif
                            @if (!Auth::user()->is_revisor)
                            <option class="bg-whiteC" value="revisor">Revisore</option>
                            @endif
                            @if (!Auth::user()->is_writer)
                            <option class="bg-whiteC" value="writer">Redattore</option>
                            @endif
                        </select>
                        @error('role')
                        <span class="text-accentC">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{Auth::user()->email}}" >
                        @error('email')
                        <span class="text-accentC">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">perchè vuoi candidarti per questo ruolo? raccontacelo</label>
                        <textarea name="message" id="message" cols="30" rows="7" class="form-control">{{ old('message') }} </textarea>
                        @error('message')
                        <span class="text-accentC">{{$message}}</span>
                        @enderror
                    </div>
                    <div class="mt-3 d-flex justify-content-center">
                    <button type="submit" class="btn bg-main">invia candidatura</button>
                    </div>
                </form>
            </div>
            <div class="col-12 col-md-6 p-5 bg-main">
                <h2>lavora come amministratore</h2>
                <p>scegliendo di lavorare come amministratore, ti occuperai di gestire le richieste di lavoro e di aggiungere e modificare le categorie</p>
                <h2>lavora come revisore</h2>
                <p>scegliendo di lavorare come revisore, deciderai se un articolo può essere pubblicato o meno in piattaforma</p>
                <h2>lavora come redattore</h2>
                <p>scegliendo di lavorare come redattore, potrai scrivere gli articoli che saranno pubblicati</p>
            </div>
        </div>
    </div>
                
</x-layout>
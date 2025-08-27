<x-layout>
  <div class="container-fluid p-5 bg-whiteC text-center">
    <div class="row justify-content-center">
        <div class="col-12 ">
            <h1 class="display-1 ">THE AULAB POST</h1>

      </div>
    </div>
  </div>
  
  @if(session('message'))
  <div class="alert alert-success">
      {{ session('message') }}
  </div>
  @endif
</x-layout>

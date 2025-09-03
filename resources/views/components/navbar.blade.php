 <nav class="navbar navbar-expand-lg bg-main">
  <div class="container-fluid">
     <a class="navbar-brand" href="{{ route('homepage') }}">
      <img class="logo" src="/iconaCucina.png" alt="">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{ route('homepage') }}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{ route('article.index') }}">tutti gli articoli</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{ route('careers') }}">lavora con noi</a>
        </li>
        @auth
        <li class="nav-item">
          <a class="nav-link active" href="{{route('article.create')}}">inserisci un articolo</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle active" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            ciao {{ Auth::user()->name }}
          </a>
          <ul class="dropdown-menu bg-whiteC">
            <li>
               <a class="dropdown-item " href="#" onclick="event.preventDefault(); document.querySelector('#form-logout').submit();">logout</a>
            </li>
            <form action="{{ route('logout') }}" method="POST" id="form-logout" class="d-none">
              @csrf
            </form>
            @if (Auth::user()->is_admin)
              <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}">dashboard admin</a></li>
            @endif

            @if (Auth::user()->is_revisor)
              <li><a class="dropdown-item" href="{{ route('revisor.dashboard') }}">dashboard revisor</a></li>
            @endif

            @if (Auth::user()->is_writer)
              <li><a class="dropdown-item" href="{{ route('writer.dashboard') }}">dashboard writer</a></li>
            @endif
          </ul>
        </li>

        @endauth

    @guest
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">benvenuto ospite</a>
          <ul class="dropdown-menu bg-whiteC">
            <li><a class="dropdown-item" href="{{ route('login') }}">accedi</a></li>
            <li><a class="dropdown-item" href="{{ route('register') }}">registrati</a></li>
          </ul>
        </li>
    @endguest
        </ul>
      <form action="{{route('article.search')}}" method="GET" class="d-flex" role="search">
        <input class="form-control me-2" type="search" name="query" placeholder="cerca tra gli articoli..." aria-label="Search">
        <button class="btn btn-outline bg-whiteC" type="submit">cerca</button>
      </form>
    </div>
  </div>
</nav>
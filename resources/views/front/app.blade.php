<!doctype html>
<html lang="en">
  <head>
      <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
     <title>Ecommerce App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  </head>
  <body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ url('/') }}">EC-APP</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
      aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">

   
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link @if(!Request::segment(1)) active @endif" href="{{ url('/') }}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link @if(Request::segment(1)=="product") active @endif" href="{{ url('/product') }}">Products</a>
        </li>
        <li class="nav-item">
          <a class="nav-link @if(Request::segment(1)=="contact") active @endif" href="{{ url('/contact') }}">Contact</a>
        </li>
@if(auth()->user()?->role == 'admin')
<li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
      Manage Products
    </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{route('products.create')}}">Add New</a></li>
            <li><a class="dropdown-item" href="{{route('products.index')}}">View Products</a></li>
           
          </ul>
        </li>

@endif





        @if (!auth()->check())
          <li class="nav-item">
            <a class="nav-link @if(Request::segment(1) == 'register') active @endif" href="{{ route('auth.register') }}" >Register</a>
          </li>
          <li class="nav-item">
            <a class="nav-link @if(Request::segment(1) == 'login') active @endif" href="{{ route('auth.login') }}">Login</a>
          </li>
        @else
          <li class="nav-item">
            <form action="{{ route('auth.logout') }}" method="POST" class="d-inline">
              @csrf
              <button type="submit" class="btn btn-danger">Logout</button>
            </form>
          </li>
        @endif
      </ul>

    
      <form class="d-flex ms-auto" role="search">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>

    </div>
  </div>
</nav>


@yield ('content')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
  </body>
</html>
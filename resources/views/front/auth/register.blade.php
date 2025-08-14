@extends('front.app')
@section('content')

<div class="container">
    <div class="row">
        <div class="col-8-mx-auto">
            <h1>Create User Page</h1>
            <form action="{{ route('auth.create.user') }}" class="from border p-3" method="post">
                @csrf 

                @if($errors->any())
                    @foreach($errors->all() as $error)
                        <div class="alert alert-danger p-1">
                            {{ $error }}
                        </div>
                    @endforeach
                @endif

                @if(session('success') != null)
                    <div class="alert alert-success p-1">
                        {{ session('success') }}
                    </div>
                @endif

               
                 <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name">
               
                 @error('name')
                    <div class="alert alert-danger m-1 p-1">{{ $message }}</div>
                @enderror
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" id="email">
               
                 @error('email')
                    <div class="alert alert-danger m-1 p-1">{{ $message }}</div>
                @enderror
                 </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id="password">
                     @error('password')
                    <div class="alert alert-danger m-1 p-1">{{ $message }}</div>
                @enderror
                </div>
                

                <button type="submit" class="btn btn-primary">Send Message</button>
                <!-- <a href="{{ route('auth.register') }}" class="btn btn-secondary">Register</a> -->
            </form>
        </div>
    </div>
</div>

@endsection


@extends('front.app') 
@section('content')

<div class="container">
    <div class="row">
        <div class="col-8 mx-auto">
            <h1>Contact Page</h1>

            <form action="{{ url('send-message') }}" method="POST" class="form border p-3">
                @csrf
                @if($errors->any())
                @foreach($errors->all() as $error)
                <div class="alert alert-danger p-1">{{ $error }}</div>
                @endforeach
                @endif

                @if(session('success')!=null)
                <div class="alert alert-success p-1">{{ session('success') }}</div>
                @endisset

                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email">
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea name="message" class="form-control" id="message"></textarea>
                </div>

                <div class="mb-3">
                    <input type="submit" value="Send Message" class="form-control btn btn-primary">
                </div>
            </form>

        </div>
    </div>
</div>

@endsection

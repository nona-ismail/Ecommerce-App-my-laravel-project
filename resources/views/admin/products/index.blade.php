@extends('front.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <h1>All Products</h1>

            @if (session('success') != null)
                {{ session('success') }}
            @endif

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Code</th>
                        <th>Description</th>
                        <th>Edit</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $product->title }}</td>
                            <td>{{ $product->price }}</td>
                            <td>{{ $product->code }}</td>
                            <td>{{ \Str::limit($product->description, 30) }}</td>
                            <td>
                                <a href="{{ route('products.edit', $product->id) }}" 
                                   class="btn btn-info">Edit</a>
                            </td>
                            <td>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection

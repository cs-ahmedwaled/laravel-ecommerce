@extends('dashboard.layout.main')


@section('content')

    
    <form class="w-50 m-auto" action="{{ route('product.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        
        @error('name')
            <div class="alert alert-danger"> {{ $message }} </div>
        @enderror
        <label class="form-label" for="name">Name</label>
        <input class="form-control" type="text" name="name" id="name" value="{{ old('name') }}">

    

        @error('price')
            <div class="alert alert-danger"> {{ $message }} </div>
        @enderror
        <label class="form-label" for="price">Price</label>
        <input class="form-control" type="text" name="price" id="price" value="{{ old('price') }}">
    

        @error('sale')
            <div class="alert alert-danger"> {{ $message }} </div>
        @enderror
        <label class="form-label" for="sale">Sale</label>
        <input class="form-control" type="text" name="sale" id="sale" value="{{ old('sale') }}">
    

        @error('img')
            <div class="alert alert-danger"> {{ $message }} </div>
        @enderror
        @error('img.*')
            <div class="alert alert-danger"> {{ $message }} </div>
        @enderror
        <label class="form-label btn btn-dark d-block w-50 mt-3" for="img">Choose Images</label>
        <input class="form-control d-none" type="file" name="img[]" multiple id="img">
    

        @error('category')
            <div class="alert alert-danger"> {{ $message }} </div>
        @enderror
        <label class="form-label" for="category">Category</label>
        <input class="form-control" type="text" name="category" id="category" value="{{ old('category') }}">
    

        @error('count')
            <div class="alert alert-danger"> {{ $message }} </div>
        @enderror
        <label class="form-label" for="count">Count</label>
        <input class="form-control" type="text" name="count" id="count" value="{{ old('count') }}">
        

     

        <input class="btn btn-primary w-25 mt-3" type="submit" value="add product">

    </form>

@endsection
@extends('dashboard.layout.main')


    @section('content')

        <form class="w-50 m-auto" action="{{ route('admin.store') }}" method="post">
            @csrf
            
            @error('name')
                <div class="alert alert-danger"> {{ $message }} </div>
            @enderror
                <label class="form-label" for="name">Name</label>
                <input class="form-control" type="text" name="name" id="name" value="{{ old('name') }}">

            
 
            @error('email')
                <div class="alert alert-danger"> {{ $message }} </div>
            @enderror
                <label class="form-label" for="email">Email</label>
                <input class="form-control" type="text" name="email" id="email" value="{{ old('email') }}">
            

            @error('password')
                <div class="alert alert-danger"> {{ $message }} </div>
            @enderror
                <label class="form-label" for="password">Password</label>
                <input class="form-control" type="text" name="password" id="password">
                

            @error('gender')
                <div class="alert alert-danger"> {{ $message }} </div>
            @enderror
                <label class="form-label" for="gender">Gender</label>
                <select name="gender" id="gender" class="form-control">
                    <option @selected( old('gender') == 'male' ) value="male">male</option>
                    <option @selected( old('gender') == 'female' ) value="female">female</option>
                </select>

            <input class="btn btn-primary w-25 mt-3" type="submit" value="add">

        </form>
        
    @endsection
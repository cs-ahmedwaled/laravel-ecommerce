@extends('dashboard.layout.main')


    @section('content')

        <form class="w-50 m-auto" action="{{ route('admin.update' , $admin->id) }}" method="post">
            @csrf
            @method('put')
            
            @error('name')
                <div class="alert alert-danger"> {{ $message }} </div>
            @enderror
                <label class="form-label" for="name">Name</label>
                <input class="form-control" type="text" name="name" id="name" value="{{ $admin->name }}">

            
 
            @error('email')
                <div class="alert alert-danger"> {{ $message }} </div>
            @enderror
                <label class="form-label" for="email">Email</label>
                <input class="form-control" type="text" name="email" id="email" value="{{ $admin->email }}">
            

                           

            @error('gender')
                <div class="alert alert-danger"> {{ $message }} </div>
            @enderror
                <label class="form-label" for="gender">Gender</label>
                <select name="gender" id="gender" class="form-control">
                    <option @selected( $admin->gender == 'male' ) value="male">male</option>
                    <option @selected( $admin->gender == 'female' ) value="female">female</option>
                </select>

            <input class="btn btn-warning w-25 mt-3" type="submit" value="update">

        </form>
        
    @endsection
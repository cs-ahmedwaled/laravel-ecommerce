@extends('dashboard.layout.main')


    @section('content')

        <a href="{{ route('admin.create') }}" class="btn btn-primary mb-2">add admin</a>

        <table style="border-radius:20px; overflow:hidden;" class="table table-dark w-100 m-auto">
        <tr class="text-center">
            <th>#</th>
            <th>Name</th>
            <th>E-mail</th>
            <th>Gender</th>
            <th>Edit / Delete</th>
        </tr>

        @forelse($admins as $key => $value)

            <tr class="text-center">
                <td> {{ ++$key }} </td>
                <td> {{ $value->name }} </td>
                <td> {{ $value->email }} </td>
                <td> {{ $value->gender }} </td>
                <td class="d-flex justify-content-center">
                    <a href=" {{ route('admin.edit', $value->id) }} " class="btn btn-primary">edit</a>
                    <form action="{{ route('admin.destroy' , $value->id) }}" method="post"> 
                        @csrf
                        @method('delete')
                        <input class="btn btn-danger" type="submit" value="delete">
                    </form>
                </td>
            </tr>
             
        @empty

        <div class=""> no admins </div>
        
        @endforelse
            
    </table>

    @endsection
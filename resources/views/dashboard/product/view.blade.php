@extends('dashboard.layout.main')



@section('content')

    <a href="{{ route('product.create') }}" class="btn btn-primary">Add Product</a>

    <table style="border-radius:20px; overflow:hidden;" class="table table-dark mt-3">
        <tr class="text-center">
            <th>#</th>
            <th>Name</th>
            <th>category</th>
            <th>Price</th>
            <th>Sale</th>
            <th>Count</th>
            <th>Imgs</th>
            <th>Edit / Delete</th>
        </tr>

        @foreach ($products as $key => $value)
        
            <tr class="text-center">
                <td> {{ ++$key }} </td>
                <td> {{ $value->name }} </td>
                <td> {{ $value->category }} </td>
                <td> ${{ $value->price }} </td>
                <td> %{{ $value->sale }} </td>
                <td> {{ $value->count }} </td>
                <td>
                    @foreach ($value->Image as $v )
                        <img style="width: 80px; border-radius:8px" src="{{ asset("storage/images/" . $v->name) }} " alt="">
                    @endforeach
                </td>
                <td class="d-flex">
                    <a href="{{ route('product.edit' , $value->id) }}" class="btn btn-primary"> edit </a>

                    <form action="{{ route('product.destroy' , $value->id) }}" method="post">
                        @csrf
                        @method('delete')
                        <input type="submit" value="delete" class="btn btn-danger">
                    </form>
                </td>
            </tr>

        @endforeach

    </table>

@endsection
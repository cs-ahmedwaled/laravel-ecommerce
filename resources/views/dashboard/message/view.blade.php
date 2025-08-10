@extends('dashboard.layout.main')


    @section('content')

        <table style="border-radius:20px; overflow:hidden;" class="table table-dark ">

            <tr class="text-center">
                <th>#</th>
                <th>Name</th>
                <th>E-mail</th>
                <th>Phone</th>
                <th>Message</th>
                <th>Status</th>
                <th>Delete</th>
            </tr>

            @foreach ($messages as $key => $value)
                <tr class="text-center">
                    <td> {{ ++$key }} </td>
                    <td> {{ $value->name }} </td>
                    <td> {{ $value->email }} </td>
                    <td> {{ $value->phone }} </td>
                    <td ms_id="{{ $value->id }}" class="_active"> @include('dashboard.layout.modal') </td>
                    <td class="text-primary _done"> {{ ($value->status == 0)?'Unread':'Read' }} </td>
                    <td>
                        <form action="{{ route('message.destroy' , $value->id) }}" method="post">
                            @method('delete')
                            @csrf
                            <button class="btn btn-danger">delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach

        </table>

    @endsection
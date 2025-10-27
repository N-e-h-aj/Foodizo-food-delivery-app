@extends('layouts.base')
@section('content')
    @if (isset($datas))
        <div class="table-container">
            <table>
                <caption>
                    <caption>
                        @if (session('success'))
                            <div class="alert-success">{{ session('success') }}</div>
                        @endif
                    </caption>
                </caption>
                <caption>
                    <button class="card-button"> <a href="{{ Route('contact.create') }}">Add New Data</a></button>

                </caption>

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Created At</th>
                        <th>updated At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($datas as $data)
                        <tr>
                            <td>{{$data->id}}</td>
                            <td>{{$data->name}}</td>
                            <td>{{$data->email}}</td>
                            <td>{{$data->subject}}</td>
                            <td>{{$data->message}}</td>
                            <td>{{$data->created_at}}</td>
                            <td>{{$data->updated_at}}</td>
                            <td><a href="{{ Route("contact.edit", $data->id) }}"> Edit </a> |
                                <form action="{{ Route("contact.destroy", $data->id) }}" onsubmit="return confirm('Are You Sure ?')"
                                    method="post">
                                    @csrf
                                    @method('delete')
                                    <input type="Submit" class="danger-btn" value="Delete">
                            </td>
                            </form>
                        </tr>

                    @endforeach
                </tbody>
            </table>

    @else
            You Dont Have A Data Click Here To ADD
        @endif

        <table></table>
    </div>
@endsection
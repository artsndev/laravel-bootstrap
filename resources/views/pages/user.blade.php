@extends('layouts.sidebar')
@section('content')
    <h1>This is user page</h1>
    <table class="table">
        <thead>
            <tr>
            <th scope="col">#</th>
            <th scope="col">First</th>
            <th scope="col">Last</th>
            <th scope="col">Handle</th>
            </tr>
        </thead>
        <tbody>
            <tr>
      <th scope="col">#</th>
      <th scope="col">First</th>
      <th scope="col">Last</th>
      <th scope="col">Handle</th>
    </tr>
            {{-- @foreach ( $item as $data)
                <tr>
                    <th scope="row">{{ $item->id }}</th>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->name }}</td>
                    <td>@mdo</td>
                </tr>
            @endforeach --}}
        </tbody>
    </table>
@endsection

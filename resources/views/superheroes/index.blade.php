@extends('superheroes.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>All Superheroes</h2>
    <a href="{{ route('superheroes.create') }}" class="btn btn-primary">+ New Hero</a>
</div>

<table class="table table-bordered table-hover">
    <thead class="thead-dark">
        <tr>
            <th>Photo</th>
            <th>Hero Name</th>
            <th>Real Name</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @foreach($superheroes as $hero)
        <tr>
            <td><img src="{{ $hero->photo_url }}" height="50" style="border-radius:4px"></td>
            <td>{{ $hero->hero_name }}</td>
            <td>{{ $hero->real_name }}</td>
            <td>
                <a href="{{ route('superheroes.show', $hero) }}" class="btn btn-sm btn-info">View</a>
                <a href="{{ route('superheroes.edit', $hero) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('superheroes.destroy', $hero) }}" method="POST" style="display:inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger"
                            onclick="return confirm('Remove this hero?')">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
@endsection
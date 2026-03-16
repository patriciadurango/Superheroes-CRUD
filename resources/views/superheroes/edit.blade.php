@extends('superheroes.layout')

@section('content')
<h2>Edit Superhero</h2>
<form action="{{ route('superheroes.update', $superhero) }}" method="POST">
    @csrf @method('PUT')
    <div class="form-group">
        <label>Real Name</label>
        <input type="text" name="real_name" class="form-control" value="{{ $superhero->real_name }}">
    </div>
    <div class="form-group">
        <label>Hero Name</label>
        <input type="text" name="hero_name" class="form-control" value="{{ $superhero->hero_name }}">
    </div>
    <div class="form-group">
        <label>Photo URL</label>
        <input type="url" name="photo_url" class="form-control" value="{{ $superhero->photo_url }}">
    </div>
    <div class="form-group">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="4">{{ $superhero->description }}</textarea>
    </div>
    <a href="{{ route('superheroes.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-warning">Update Hero</button>
</form>
@endsection
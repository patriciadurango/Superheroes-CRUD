@extends('superheroes.layout')

@section('content')
<h2>Register New Superhero</h2>
<form action="{{ route('superheroes.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label>Real Name</label>
        <input type="text" name="real_name" class="form-control @error('real_name') is-invalid @enderror"
               value="{{ old('real_name') }}">
        @error('real_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label>Hero Name</label>
        <input type="text" name="hero_name" class="form-control @error('hero_name') is-invalid @enderror"
               value="{{ old('hero_name') }}">
        @error('hero_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label>Photo URL</label>
        <input type="url" name="photo_url" class="form-control @error('photo_url') is-invalid @enderror"
               value="{{ old('photo_url') }}">
        @error('photo_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="form-group">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
    </div>
    <a href="{{ route('superheroes.index') }}" class="btn btn-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary">Save Hero</button>
</form>
@endsection
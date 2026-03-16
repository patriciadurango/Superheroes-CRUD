@extends('superheroes.layout')

@section('content')
<div class="card" style="max-width:600px">
    <img src="{{ $superhero->photo_url }}" class="card-img-top" style="max-height:300px;object-fit:cover">
    <div class="card-body">
        <h3>{{ $superhero->hero_name }}</h3>
        <p><strong>Real name:</strong> {{ $superhero->real_name }}</p>
        <p>{{ $superhero->description }}</p>
        <a href="{{ route('superheroes.edit', $superhero) }}" class="btn btn-warning">Edit</a>
        <a href="{{ route('superheroes.index') }}" class="btn btn-secondary">Back</a>
    </div>
</div>
@endsection
```

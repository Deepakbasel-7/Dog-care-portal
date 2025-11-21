@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Health Status for {{ $dog->name }}</h2>
        <pre>
Prediction Value:
{{ var_dump($prediction) }}
</pre>
        <p><strong>Status:</strong> {{ $prediction }}</p>

        <a href="{{ route('dogprofile.index') }}" class="btn btn-primary">Back to Profiles</a>
    </div>
@endsection

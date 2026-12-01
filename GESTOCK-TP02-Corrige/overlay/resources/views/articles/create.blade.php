@extends('layouts.app')
@section('content')
<h1>Nouvel article</h1><form method="POST" action="{{ route('articles.store') }}">@include('articles._form')</form>@endsection
@extends('layouts.app')
@section('content')
<h1>Modifier article</h1><form method="POST" action="{{ route('articles.update',$article) }}">@method('PUT')@include('articles._form')</form>@endsection
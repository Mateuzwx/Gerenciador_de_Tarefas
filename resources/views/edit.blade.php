@extends('template')
@section('title', 'Editar Livro')
@section('content')
    <x-book-form :book="null" :isEdit="true" action="#" />
@endsection
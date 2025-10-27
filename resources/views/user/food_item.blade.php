@extends('layouts.base')
@section('title', 'Menu Page')
@section('content')
    {{request("menu_items")}}
    @if (!empty($Success))
    {{ $Success }}
    @endif
    
@endsection
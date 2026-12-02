@extends('base::layouts.master')
@section('content')
    @php
        $dataForm = [
            "action" => route("post.players.store"),
            "type" => "create",
         ];
    @endphp
    @include("products::pages.players.form", $dataForm)
@endsection

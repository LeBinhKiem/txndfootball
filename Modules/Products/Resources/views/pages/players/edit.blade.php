@extends('base::layouts.master')
@section('content')
    @php
        $dataForm = [
            "action" => route("post.players.update"),
            "type" => "update",
         ];
    @endphp
    @include("products::pages.players.form", $dataForm)
@endsection

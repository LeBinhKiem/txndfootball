@extends('base::layouts.master')
@section('content')
    @php
        $dataForm = [
            "action" => route("post.medias.store"),
            "type" => "create",
         ];
    @endphp
    @include("products::pages.medias.form", $dataForm)
@endsection

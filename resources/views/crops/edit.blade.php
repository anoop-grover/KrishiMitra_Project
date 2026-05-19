@extends('layouts.app')
@section('title','Edit Crop')
@section('content')
<div class="card"><h1>Edit crop</h1><form method="POST" action="{{ route('crops.update',$crop) }}" enctype="multipart/form-data">@csrf @method('PUT') @include('crops._form',['crop'=>$crop])<button class="btn">Update Crop</button></form></div>
@endsection

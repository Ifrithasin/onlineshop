@extends('admin.layouts.layout')
@section('admin_title_page')
@endsection
@section('admin_layout')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Update Attribute</h5>
</div>
<div class="card-body">
@if($errors->any())
<div class="alert alert-danger">
<ul>
    @foreach($errors->all() as $error)
   <li>{{$error}}</li>
    @endforeach
</ul>
</div>
@endif
@if(session('message'))
<div class="alert alert-success">
    {{session('message')}}
    @endif

<form action="{{route('update.attribute',$attri_info->id)}}" method="POST">
    @csrf
    @method('PUT')
  <div class="form-group">
    <label for="attribute_value" style="font-weight:bold;">Give Attribute name</label>
    <input type="text" class="form-control" name="attribute_value" value="{{$attri_info->attribute_value}}">
  </div>
 
  <button type="submit" class="btn btn-primary w-100 mt-2">Update Attribute</button>
</form>
</div>
</div>
@endsection    
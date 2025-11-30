@extends('admin.layouts.layout')
@section('admin_title_page')
@endsection
@section('admin_layout')
<h3>Create Attribute Page</h3>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Create Default Attribute</h5>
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

<form action="{{route('attribute.create')}}" method="POST">
    @csrf
  <div class="form-group">
    <label for="attribute_value" style="font-weight:bold;">Give Attribute name</label>
    <input type="text" class="form-control" name="attribute_value" placeholder="XL">
  </div>
 
  <button type="submit" class="btn btn-primary w-100 mt-2">Add Attribute</button>
</form>
</div>
</div>
@endsection
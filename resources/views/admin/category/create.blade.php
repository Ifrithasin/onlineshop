
@extends('admin.layouts.layout')
@section('admin_page_title')
Create Category
@endsection
@section('admin_layout')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Create Category</h5>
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

<form action="{{route('store.cat')}}" method="POST">
    @csrf
  <div class="form-group">
    <label for="category_name" style="font-weight:bold;">Give Category name</label>
    <input type="text" class="form-control" name="category_name" placeholder="">
  </div>
 
  <button type="submit" class="btn btn-primary w-100 mt-2">Add Category</button>
</form>
</div>
</div>
@endsection
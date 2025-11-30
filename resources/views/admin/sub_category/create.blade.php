
@extends('admin.layouts.layout')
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

<form action="{{route('store.subcat')}}" method="POST">
    @csrf
    
  <div class="form-group">
    <label for="subcategory_name" style="font-weight:bold;">Give SubCategory name</label>
    <input type="text" class="form-control" name="subcategory_name" placeholder="">
  </div>
  <div class="form-group">
    <label for="category_id" class="fw-bold mb-2">Select Category name</label>
    <select name="category_id"class="form-control" id="category_id">
        @foreach($categories as $category)
        <option value="{{$category->id}}">
            {{$category->category_name}}</option>
            @endforeach
</select>
  </div>
 
  <button type="submit" class="btn btn-primary w-100 mt-2">Add Category</button>
</form>
</div>
</div>
@endsection
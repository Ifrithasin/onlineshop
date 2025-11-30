@extends('admin.layouts.layout')
@section('admin_page_title')
Edit subcategory
@endsection
@section('admin_layout')

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
            <h3 style="float:left;margin-right:10px;">Edit Sub Category Page</h3>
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

<form action="{{route('update.subcat',$subcategory_info->id)}}" method="POST">
    @csrf
    @method('PUT')
  <div class="form-group">
    <label for="subcategory_name" style="font-weight:bold;">Give Category name</label>
    <input type="text" class="form-control" name="subcategory_name" value="{{$subcategory_info->subcategory_name}}">
  </div>
 
  <button type="submit" class="btn btn-primary w-100 mt-2">Update SubCategory</button>
</form>
</div>
</div>
@endsection
@extends('seller.layouts.layout');
@section('seller_page_title')
Update Store
@endsection
@section('seller_layout')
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

<form action="{{route('update.store',$show_store->id)}}" method="POST">
    @csrf
    @method('PUT')
  <div class="form-group">
    <label for="store_name" style="font-weight:bold;">Give Store name</label>
    <input type="text" class="form-control" name="store_name" value="{{$show_store->store_name}}">
    <label for="slug" style="font-weight:bold;">Give slug</label>
    <input type="text" class="form-control" name="slug" value="{{$show_store->slug}}">
    <label for="details" style="font-weight:bold;">Give details</label>
    <input type="text" class="form-control" name="details" value="{{$show_store->details}}">
  </div>
 
  <button type="submit" class="btn btn-primary w-100 mt-2">Update Category</button>
</form>
</div>
</div>
@endsection
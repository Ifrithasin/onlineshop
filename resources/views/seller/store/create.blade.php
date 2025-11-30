@extends('seller.layouts.layout');
@section('seller_page_title')
Create Store
@endsection
@section('seller_layout')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Create Store</h5>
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

<form action="{{route('create.store')}}" method="POST">
    @csrf
  <div class="form-group">
    <label for="store_name" style="font-weight:bold;">Give Store name</label>
    <input type="text" class="form-control" name="store_name" placeholder="Hasin Store">
    <textarea name="details" style="font-weight:bold;">Give Description of your store</textarea>
    <input type="text" class="form-control" name="details" placeholder="Hasin Store">
    <label for="slug" style="font-weight:bold;">Slug</label>
    <input type="text" class="form-control" name="slug" placeholder="Hasin Store">
  </div>
 
  <button type="submit" class="btn btn-primary w-100 mt-2">Create store</button>
</form>
</div>
</div>
@endsection
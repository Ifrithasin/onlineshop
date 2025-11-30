
@extends('admin.layouts.layout')
@section('admin_page_title')
Settings - Admin Panel
@endsection
@section('admin_layout')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Home admin_page_title Setting </h5>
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
@if(session('success'))
<div class="alert alert-success">
    {{session('success')}}
</div>
    @endif

<form action="{{route('admin.homepagesetting.update')}}" method="POST">
    @csrf
    @method('PUT')
  <div class="form-group">
    <label for="discounted_product_id" style="font-weight:bold;">Select Discounted Product</label>
   <select name="discounted_product_id" id="discounted_product_id" class="form-control">
@foreach($products as $product)
<option value="{{$product->id}}" {{$homepagesetting->discounted_product_id==$product->id ?'selected':''}}>{{$product->product_name}}</option>
@endforeach
</select>
  </div>

   <div class="form-group">
<label for="discount_percent" class="fw-bold my-2">Select Discount Percent</label>
<input type="number" class="form-control" value="{{$homepagesetting->discount_percent}}" name="discount_percent">
</div>

   <div class="form-group">
<label for="discount_heading" class="fw-bold my-2">Provide Discount Heading</label>
<input type="text" class="form-control" value="{{$homepagesetting->discount_heading}}" name="discount_heading">
</div>

<label for="discount_subheading" class="fw-bold my-2">Provide Discount SubHeading</label>
<input type="text" class="form-control" value="{{$homepagesetting->discount_subheading}}" name="discount_subheading">



<label for="featured_product_1_id" class="fw-bold mb-2">Select featured product 1</label>
   <select name="featured_product_1_id" id="featured_product_1_id" class="form-control">
@foreach($products as $product)
<option value="{{$product->id}}" {{$homepagesetting->featured_product_1_id == $product->id?'selected':''}}>{{$product->product_name}}</option>
@endforeach
</select>


<label for="featured_product_2_id" class="fw-bold mb-2">Select featured product 1</label>
   <select name="featured_product_2_id" id="featured_product_2_id" class="form-control">
@foreach($products as $product)
<option value="{{$product->id}}" {{$homepagesetting->featured_product_2_id==$product->id?'selected':''}}>{{$product->product_name}}</option>
@endforeach
</select>


 
  <button type="submit" class="btn btn-primary w-100 mt-2">Update home Page setting</button>
</form>
</div>
</div>
@endsection
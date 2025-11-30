@extends('seller.layouts.layout');
@section('seller_page_title')
Add product
@endsection
@section('seller_layout')
<div class="row">
    <div class="col-12" style="margin-top:30px;">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Add product</h5>
</div>
<div class="card-body" >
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

<form action="{{route('vendor.product.store')}}" method="POST" enctype="multipart/form-data">
    @csrf
  <div class="form-group">
    <label for="product_name" style="font-weight:bold;">Give Product name</label>
    <input type="text" class="form-control mb-2" name="product_name" placeholder="">

    <label for="description" style="font-weight:bold;">Description</label>
    <textarea name="description" class="form-control mb-2" cols="30" rows="10" required></textarea>

 <label for="images" class="fw-bold mb-2">Upload your product images</label>
 <input type="file" class="form-control mb-2" name="images[]" multiple>

    <label for="sku" style="font-weight:bold;">sku</label>
    <input type="text" class="form-control mb-2" name="sku" placeholder="LXD3402">

    <livewire:category-subcategory/> 
    <label for="store_id" style="font-weight:bold;">Select your store for your product</label>
   <select name="store_id" id="store_id" class="form-control mb-2">
  @foreach($stores as $store)
  <option value="{{$store->id}}">{{$store->store_name}}</option>
  @endforeach
</select>
    <label for="regular_price" style="font-weight:bold;">Give Price</label>
    <input type="number" class="form-control" name="regular_price" placeholder="">

    <label for="discounted_price" style="font-weight:bold;">Discounted price(if any)</label>
    <input type="number" class="form-control" name="discounted_price" placeholder="">
    
    <label for="tax_rate" style="font-weight:bold;">Tax</label>
    <input type="number" class="form-control" name="tax_rate" placeholder="">

<label for="stock_quantity" style="font-weight:bold;">Stock quantity</label>
<input type="number" class="form-control mb-2" name="stock_quantity">

<label for="slug" style="font-weight:bold;">slug</label>
<input type="text" class="form-control mb-2" name="slug">

<label for="meta_title" style="font-weight:bold;">Meta title</label>
<input type="text" class="form-control mb-2" name="meta_title">

<label for="meta_description" style="font-weight:bold;">Meta Description</label>
<input type="text" class="form-control mb-2" name="meta_description">


</div>
 
  <button type="submit" class="btn btn-primary w-100 mt-2">Add Product</button>
</form>
</div>
</div>
@endsection
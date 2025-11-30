@extends('seller.layouts.layout');
@section('seller_page_title')
Add product
@endsection
@section('seller_layout')

<div class="row">
    <div class="col-12" style="margin-top:60px;">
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
    </div>
<form action="{{route('update.product')}}" method="POST" enctype="multipart/form-data">
    @csrf
  <div class="form-group">
    <label for="product_name" style="font-weight:bold;">Give Product name</label>
    <input type="text" class="form-control mb-2" name="product_name" placeholder="">

    
    <label for="regular_price" style="font-weight:bold;">Give Price</label>
    <input type="number" class="form-control" name="regular_price" placeholder="">

  

<label for="stock-quantity" style="font-weight:bold;">Stock quantity</label>
<input type="number" class="form-control mb-2" name="stock-quantity">



 
  <button type="submit" class="btn btn-primary w-100 mt-2">Add Product</button>
</form>
</div>
</div>

@endsection
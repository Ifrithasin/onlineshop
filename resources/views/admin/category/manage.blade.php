@extends('admin.layouts.layout')
@section('admin_page_title')
Manage Category
@endsection

@section('admin_layout')

@if(session('message'))
<div class="alert alert-success">
{{session('message')}}
</div>
@endif
<div class="row">
@if($errors->any())
    <div class="alert alert-warning">
<ul>
@foreach($errors->all() as $error)
<li>{{$error}}</li>
@endforeach
@endif
</div>
</ul>

    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>All Product added by you</h5>
</div>
<div class="card-body">
  


<div class="table-responsive">
    <table class="table">
<thead>
<tr>
<th>#</th>
<th>Product Name</th>
<th>Quantity</th>
<th>Price</th>
<th>Action</th>
</tr>
</thead>


<tbody>
    @foreach($products as $product)
  
<tr>
<td>{{$product->id}}</td>
<td>{{$product->product_name}}</td>
<td>{{$product->stock_quantity}}</td>
<td>{{$product->regular_price}}</td>
<td><a href="{{route('show.cat',$product->id)}}" class="btn btn-info">Edit</a>             

<form action="{{route('delete.cat',$cat->id)}}" method="POST">
    @csrf
    @method('DELETE')
    <input type="submit" value="Delete" class="btn btn-danger">

</form>
</tr>
@endforeach
</tbody>
</table>

</div>

</div>
</div>
@endsection
@extends('seller.layouts.layout');
@section('seller_page_title')
Manage Store
@endsection
@section('seller_layout')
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
                <h5>All Store Created By You</h5>
</div>
<div class="card-body">
  


<div class="table-responsive">
    <table class="table">
<thead>
<tr>
<th>ID</th>
<th>Store Name</th>
<th>Slug</th>
<th>Description</th>
<th>Action</th>
</tr>

</thead>


<tbody>
    @foreach($stores as $store)
  
<tr>
<td>{{$store->id}}</td>
<td>{{$store->store_name}}</td>
<td>{{$store->slug}}</td>
<td>{{$store->details}}</td>
<td><a href="{{route('show.store',$store->id)}}" class="btn btn-info">Edit</a>             

<form action="{{route('delete.store',$store->id)}}" method="POST">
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
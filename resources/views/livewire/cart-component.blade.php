<div class="cart">
     <h5 style="padding-left:20px;">Cart</h5>
     <div class="dropdown-item cart-container position:relative;">
    
      <table class="table">
    <thead>
        <tr>
 
    <th>product name</th>

    <th>qty</th>
    <th>Price</th>
</tr>
</thead>
<tbody>
     @forelse($cartItems as $productId => $item)
<tr>
 
<td>{{$item['name']}}</td>


<td><a href="#" wire:click.prevent="increasedQuantity({{$productId}})" class="item-plus" style="color:black;">
  <i class="fas fa-plus"></i></a>
{{$item['quantity']}}
<a href="#" wire:click.prevent="decreasedQuantity({{$productId}})" class="item-minus" style="color:black;">
  <i class="fas fa-minus"></i></a>
</td>

<td>${{number_format($item['price'],2)}}=<strong>${{number_format($item['price'] * $item['quantity'],2)}}</strong>
</td>


<div>
  <td>
<a wire:click.prevent="removeItem({{$productId}})"><i class="fas fa-trash-alt"></i></a>
</td>
</div>
</div>
@empty
<p>
    Your cart is empty
</p>
@endforelse
</tbody>
</table>

     @if(count($cartItems))  
    <div style="position:absolute;top:320px;padding-left:120px"> 
    <span>total:</span><span>${{number_format($total,2)}}</span></div>
     </div> 
     @endif
   </div>
</div>















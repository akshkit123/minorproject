@include('header')

<section>
<br>
<br>
    <div class="container">
        <h1 class="bg-danger">Shopping Cart</h1>
        <hr>

        <div class="row justify-content-between">
            <div class="col-7">
                <table class="table table-striped">
                    <thead class="bg-dark">
                        <tr>
                            <th>
                                Name
                            </th>
                            <th>
                                Price
                            </th>
                            <th>
                                Pic
                            </th>
                            <th>
                                Quantity
                            </th>
                            <th>
                                Total
                            </th>
                            <th>
                                Remove
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        
                        @if(count($data) > 0)
                        @foreach ($data as $item)
                            <tr data-id="{{ $item->_id }}">
                                <td>{{ $item->pname }}</td>
                                <td>{{ $item->price }}</td>
                                <td><img src="{{ $item->ppic }}" height="100" width="100" /></td>
                                <td>
                                    <div class="d-inline">
                                        <button class="btn btn-danger d-inline minus-btn" data-id="{{ $item->_id }}">-</button>
                                        <input class="form-control d-inline" style="width: 40px" max="10" min="1" name="qty" value="{{ $item->qty }}" id="qty-{{ $item->_id }}" readonly>
                                        <button class="btn btn-danger d-inline plus-btn" data-id="{{ $item->_id }}">+</button>
                                    </div>
                                </td>
                                
                                
                                    <!-- Other columns -->
                                    <td class="total">{{ $item->total }}</td>
                                
                                <td><a href="/remove/{{ $item->_id }}" class="btn btn-danger">Remove</a></td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6" class="text-center">Your cart is empty.</td>
                        </tr>
                    @endif
                    

                    </tbody>
                </table>
            </div>

            <div class="col-3">
                <div class="card">

                    <div class="card bg-danger">
                        <h4 class="card-title text-white ms-2">Mobile no</h4>
                        <p class="card- text-black text-bold ms-2">{{ $mobileno }}</p>
                    </div>
                </div>

                <div class="card mt-3">

                    <div class="card-body bg-danger">
                        <p class="text-black">*only COD Avaliable</p>
                        <h4 class="card-title text-white">Total</h4>
                        <p class="card-text text-black text-bold" id="cart-total-display">₹ {{ $total }}</p>
                    </div>
                </div>
                @if(count($data) > 0)
                <a href="/confirm" class="btn btn-danger form-control mt-2 mb-5">Confirm Order</a>
                @endif
            </div>


        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if (Session::has('success'))
    
<script>
    Swal.fire({
        title: "Thank You!",
        text: "Order placed successfully!!!",
        imageUrl: "https://cdn.dribbble.com/users/583807/screenshots/5187139/v5.gif",
        imageWidth: 400,
        imageHeight: 200,
        imageAlt: "Custom image"
    });

</script>
@endif

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        // Handle increment
        $('.plus-btn').click(function () {
            var id = $(this).data('id');
            var qty = parseInt($('#qty-' + id).val());
            if (qty < 10) { // Max limit for the quantity
                updateQuantity(id, qty + 1);
            }
        });

        // Handle decrement
        $('.minus-btn').click(function () {
            var id = $(this).data('id');
            var qty = parseInt($('#qty-' + id).val());
            if (qty > 1) { // Min limit for the quantity
                updateQuantity(id, qty - 1);
            }
        });

        function updateQuantity(id, qty) {
            $.ajax({
                url: '/update-quantity', // Your route to update quantity
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}', // Include CSRF token
                    id: id,
                    qty: qty
                },
                success: function (response) {
                    // Update the quantity field
                    $('#qty-' + id).val(qty);
                    // Update the total for the item
                    $('tr[data-id="' + id + '"] td.total').text(response.itemTotal);
                    // Update the cart total
                    $('#cart-total-display').text('₹ ' + response.cartTotal);
                },
                error: function (error) {
                    console.log(error);
                }
            });
        }
    });
</script>

@include('footer')
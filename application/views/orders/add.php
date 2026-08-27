<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Create New Order</h4>
                <p class="card-description">Create a new customer order</p>
                
                <?php if(validation_errors()): ?>
                    <div class="alert alert-danger">
                        <?= validation_errors() ?>
                    </div>
                <?php endif; ?>
                
                <?= form_open('index.php/orders/add', ['class' => 'forms-sample', 'id' => 'orderForm']) ?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="customer_name">Customer Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Enter customer name" value="<?= set_value('customer_name') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="customer_phone">Phone</label>
                                <input type="text" class="form-control" id="customer_phone" name="customer_phone" placeholder="Phone number" value="<?= set_value('customer_phone') ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="customer_email">Email</label>
                                <input type="email" class="form-control" id="customer_email" name="customer_email" placeholder="Email address" value="<?= set_value('customer_email') ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="delivery_date">Delivery Date</label>
                                <input type="date" class="form-control" id="delivery_date" name="delivery_date" value="<?= set_value('delivery_date', date('Y-m-d', strtotime('+3 days'))) ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="customer_address">Delivery Address</label>
                        <textarea class="form-control" id="customer_address" name="customer_address" rows="2" placeholder="Delivery address"><?= set_value('customer_address') ?></textarea>
                    </div>
                    
                    <hr>
                    <h5 class="mt-3">Order Items</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered" id="orderItemsTable">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                    <th width="50">Action</th>
                                </tr>
                            </thead>
                            <tbody id="orderItemsBody">
                                <tr class="item-row">
                                    <td>
                                        <select name="product_id[]" class="form-control product-select" required>
                                            <option value="">Select Product</option>
                                            <?php if(!empty($products)): ?>
                                                <?php foreach($products as $product): ?>
                                                    <option value="<?= $product->id ?>" data-price="<?= $product->price_per_unit ?>">
                                                        <?= $product->product_name ?> (PKR <?= number_format($product->price_per_unit, 2) ?>)
                                                    </option>
                                                <?php endforeach; ?>
                                            <?php endif; ?>
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" name="quantity[]" class="form-control quantity-input" placeholder="Qty" min="1" value="1" required>
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" name="price[]" class="form-control price-input" placeholder="Price" required>
                                    </td>
                                    <td>
                                        <span class="item-total">0.00</span>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-danger btn-sm remove-item">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5">
                                        <button type="button" class="btn btn-success btn-sm" id="addItemBtn">
                                            <i class="fas fa-plus"></i> Add Item
                                        </button>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="discount">Discount</label>
                                <input type="number" step="0.01" class="form-control" id="discount" name="discount" placeholder="0.00" value="<?= set_value('discount', 0) ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="tax">Tax</label>
                                <input type="number" step="0.01" class="form-control" id="tax" name="tax" placeholder="0.00" value="<?= set_value('tax', 0) ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Total Amount</label>
                                <h3 class="text-primary" id="totalAmount">PKR 0.00</h3>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="payment_method">Payment Method</label>
                                <select class="form-control" id="payment_method" name="payment_method">
                                    <option value="cash" <?= set_select('payment_method', 'cash') ?>>Cash</option>
                                    <option value="bank_transfer" <?= set_select('payment_method', 'bank_transfer') ?>>Bank Transfer</option>
                                    <option value="online" <?= set_select('payment_method', 'online') ?>>Online</option>
                                    <option value="credit" <?= set_select('payment_method', 'credit') ?>>Credit</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="payment_status">Payment Status</label>
                                <select class="form-control" id="payment_status" name="payment_status">
                                    <option value="paid" <?= set_select('payment_status', 'paid') ?>>Paid</option>
                                    <option value="partial" <?= set_select('payment_status', 'partial') ?>>Partial</option>
                                    <option value="pending" <?= set_select('payment_status', 'pending') ?>>Pending</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="order_status">Order Status</label>
                                <select class="form-control" id="order_status" name="order_status">
                                    <option value="pending" <?= set_select('order_status', 'pending') ?>>Pending</option>
                                    <option value="processing" <?= set_select('order_status', 'processing') ?>>Processing</option>
                                    <option value="ready" <?= set_select('order_status', 'ready') ?>>Ready</option>
                                    <option value="delivered" <?= set_select('order_status', 'delivered') ?>>Delivered</option>
                                    <option value="cancelled" <?= set_select('order_status', 'cancelled') ?>>Cancelled</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Order Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2" placeholder="Additional notes"><?= set_value('notes') ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-save"></i> Create Order
                    </button>
                    <a href="<?= base_url('index.php/orders') ?>" class="btn btn-light">Cancel</a>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<script>
// Add item row
document.getElementById('addItemBtn').addEventListener('click', function() {
    var tbody = document.getElementById('orderItemsBody');
    var row = tbody.querySelector('.item-row').cloneNode(true);
    row.querySelectorAll('input').forEach(function(input) {
        if (input.type === 'number') {
            input.value = input.type === 'number' ? 1 : '';
        }
    });
    row.querySelector('.item-total').textContent = '0.00';
    tbody.appendChild(row);
    updateTotals();
});

// Remove item
document.addEventListener('click', function(e) {
    if (e.target.closest('.remove-item')) {
        var rows = document.querySelectorAll('#orderItemsBody .item-row');
        if (rows.length > 1) {
            e.target.closest('.item-row').remove();
            updateTotals();
        } else {
            alert('You need at least one item');
        }
    }
});

// Update totals on change
document.addEventListener('change', function(e) {
    if (e.target.closest('.product-select') || e.target.closest('.quantity-input') || e.target.closest('.price-input')) {
        updateTotals();
    }
});

document.addEventListener('input', function(e) {
    if (e.target.closest('.quantity-input') || e.target.closest('.price-input')) {
        updateTotals();
    }
});

// Auto-fill price when product selected
document.addEventListener('change', function(e) {
    if (e.target.classList.contains('product-select')) {
        var select = e.target;
        var price = select.options[select.selectedIndex].getAttribute('data-price');
        var row = select.closest('.item-row');
        var priceInput = row.querySelector('.price-input');
        if (price) {
            priceInput.value = price;
        }
        updateTotals();
    }
});

function updateTotals() {
    var rows = document.querySelectorAll('#orderItemsBody .item-row');
    var subtotal = 0;
    
    rows.forEach(function(row) {
        var quantity = parseFloat(row.querySelector('.quantity-input').value) || 0;
        var price = parseFloat(row.querySelector('.price-input').value) || 0;
        var total = quantity * price;
        row.querySelector('.item-total').textContent = total.toFixed(2);
        subtotal += total;
    });
    
    var discount = parseFloat(document.getElementById('discount').value) || 0;
    var tax = parseFloat(document.getElementById('tax').value) || 0;
    var grandTotal = subtotal - discount + tax;
    
    document.getElementById('totalAmount').textContent = 'PKR ' + grandTotal.toFixed(2);
}
</script>
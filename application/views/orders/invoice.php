<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Invoice - <?= $order->order_number ?></title>
    <style>
        body { font-family: Arial, sans-serif; padding: 30px; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #ddd; }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #4B49AC; padding-bottom: 20px; margin-bottom: 20px; }
        .header h1 { color: #4B49AC; margin: 0; }
        .header .company { color: #666; }
        .details { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .details .section { width: 45%; }
        .details .section h4 { margin-bottom: 10px; color: #4B49AC; }
        .details .section p { margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        table th { background: #4B49AC; color: #fff; padding: 10px; text-align: left; }
        table td { padding: 10px; border-bottom: 1px solid #ddd; }
        .totals { text-align: right; margin-top: 20px; }
        .totals p { margin: 5px 0; }
        .totals .grand-total { font-size: 20px; font-weight: bold; color: #4B49AC; }
        .footer { text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; color: #666; }
        .status { display: inline-block; padding: 5px 15px; border-radius: 4px; color: #fff; }
        .status-delivered { background: #28a745; }
        .status-processing { background: #ffc107; color: #333; }
        .status-pending { background: #6c757d; }
        .status-cancelled { background: #dc3545; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div class="header">
            <div>
                <h1>🐐 GUL GOATRY FARMING</h1>
                <p class="company">Goatry &amp; Sheep Farming</p>
                <p class="company">Phone: 0300-0000000 | Email: info@gulgoatry.com</p>
            </div>
            <div style="text-align: right;">
                <h2>INVOICE</h2>
                <p><strong>#<?= $order->order_number ?></strong></p>
                <p>Date: <?= date('d M Y', strtotime($order->order_date)) ?></p>
                <p>Status: <span class="status status-<?= $order->order_status ?>"><?= ucfirst($order->order_status) ?></span></p>
            </div>
        </div>
        
        <div class="details">
            <div class="section">
                <h4>Bill To:</h4>
                <p><strong><?= $order->customer_name ?></strong></p>
                <p><?= $order->customer_phone ?? '' ?></p>
                <p><?= $order->customer_email ?? '' ?></p>
                <p><?= $order->customer_address ?? '' ?></p>
            </div>
            <div class="section" style="text-align: right;">
                <h4>Order Details:</h4>
                <p><strong>Order Date:</strong> <?= date('d M Y', strtotime($order->order_date)) ?></p>
                <p><strong>Delivery Date:</strong> <?= $order->delivery_date ? date('d M Y', strtotime($order->delivery_date)) : 'Not specified' ?></p>
                <p><strong>Payment:</strong> <?= ucfirst(str_replace('_', ' ', $order->payment_method)) ?></p>
                <p><strong>Payment Status:</strong> <?= ucfirst($order->payment_status) ?></p>
            </div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Product</th>
                    <th style="text-align: center;">Quantity</th>
                    <th style="text-align: right;">Unit Price</th>
                    <th style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; ?>
                <?php if(!empty($order->items)): ?>
                    <?php foreach($order->items as $item): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= $item->product_name ?></td>
                            <td style="text-align: center;"><?= $item->quantity ?></td>
                            <td style="text-align: right;">PKR <?= number_format($item->unit_price, 2) ?></td>
                            <td style="text-align: right;">PKR <?= number_format($item->total_price, 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
        
        <div class="totals">
            <p><strong>Subtotal:</strong> PKR <?= number_format($order->subtotal, 2) ?></p>
            <p><strong>Discount:</strong> PKR <?= number_format($order->discount ?? 0, 2) ?></p>
            <p><strong>Tax:</strong> PKR <?= number_format($order->tax ?? 0, 2) ?></p>
            <p class="grand-total">Grand Total: PKR <?= number_format($order->total_amount, 2) ?></p>
        </div>
        
        <?php if($order->notes): ?>
            <div style="margin-top: 20px; padding: 10px; background: #f8f9fa; border-radius: 4px;">
                <strong>Notes:</strong> <?= nl2br($order->notes) ?>
            </div>
        <?php endif; ?>
        
        <div class="footer">
            <p>Thank you for your business!</p>
            <p>GUL GOATRY FARMING - <?= date('Y') ?> | All rights reserved.</p>
        </div>
    </div>
    
    <script>
        window.print();
    </script>
</body>
</html>
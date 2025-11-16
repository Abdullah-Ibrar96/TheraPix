<?php
session_start();

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    die('Your cart is empty.');
}

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>TheraPix Invoice</title>
    <style>
        :root {
            --primary-color: #4a6fa5;
            --secondary-color: #166088;
            --accent-color: #4fc3f7;
            --text-color: #333;
            --light-gray: #f5f5f5;
            --medium-gray: #e0e0e0;
            --dark-gray: #757575;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            color: var(--text-color);
            background-color: #f9f9f9;
            line-height: 1.6;
        }
        
        .invoice-container {
            max-width: 800px;
            margin: 30px auto;
            padding: 30px;
            background: white;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid var(--primary-color);
        }
        
        .brand {
            text-align: left;
        }
        
        .brand .title {
            font-size: 28px;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 5px;
        }
        
        .brand .subtitle {
            font-size: 14px;
            color: var(--dark-gray);
        }
        
        .invoice-info {
            text-align: right;
        }
        
        .invoice-info h2 {
            font-size: 24px;
            color: var(--secondary-color);
            margin: 0 0 10px 0;
        }
        
        .info-row {
            margin-bottom: 15px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0;
        }
        
        th {
            background-color: var(--primary-color);
            color: white;
            padding: 12px 15px;
            text-align: left;
            font-weight: 500;
        }
        
        td {
            padding: 12px 15px;
            border-bottom: 1px solid var(--medium-gray);
        }
        
        tr:last-child td {
            border-bottom: none;
        }
        
        .text-right {
            text-align: right;
        }
        
        .total-row {
            font-weight: bold;
            background-color: var(--light-gray);
        }
        
        .summary {
            margin-top: 30px;
            padding: 20px;
            background-color: var(--light-gray);
            border-radius: 6px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
        .grand-total {
            font-size: 18px;
            font-weight: bold;
            color: var(--secondary-color);
            border-top: 2px solid var(--medium-gray);
            padding-top: 10px;
            margin-top: 10px;
        }
        
        .thank-you {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px dashed var(--medium-gray);
            font-style: italic;
            color: var(--dark-gray);
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
            color: var(--dark-gray);
        }
        
        .no-print {
            margin-top: 30px;
            text-align: center;
        }
        
        .btn {
            padding: 10px 20px;
            margin: 0 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }
        
        .btn-secondary {
            background-color: var(--medium-gray);
            color: var(--text-color);
        }
        
        .btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }
        
        @media print {
            .no-print {
                display: none;
            }
            body {
                background: none;
                padding: 0;
            }
            .invoice-container {
                box-shadow: none;
                padding: 0;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="header">
            <div class="brand">
                <div class="title">TheraPix Clinic</div>
                <div class="subtitle">Your Mental Wellness Partner</div>
                <div style="margin-top: 10px;">
                    <div>123 Therapy Street, City</div>
                    <div>Phone: +123 456 7890</div>
                    <div>Email: contact@therapix.com</div>
                </div>
            </div>
            
            <div class="invoice-info">
                <h2>INVOICE</h2>
                <div class="info-row">
                    <strong>Invoice #:</strong> THP-<?= strtoupper(substr(uniqid(), -8)) ?>
                </div>
                <div class="info-row">
                    <strong>Date:</strong> <?= date('F j, Y') ?>
                </div>
                <div class="info-row">
                    <strong>Time:</strong> <?= date('g:i A') ?>
                </div>
                <div class="info-row">
                    <strong>Customer ID:</strong> GUEST-<?= substr(uniqid(), -6) ?>
                </div>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th class="text-right">Unit Price</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $subtotal = 0;
                foreach ($_SESSION['cart'] as $item) {
                    $total = $item['price'] * $item['quantity'];
                    $subtotal += $total;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td class="text-right">₹<?= number_format($item['price'], 2) ?></td>
                        <td class="text-right"><?= $item['quantity'] ?></td>
                        <td class="text-right">₹<?= number_format($total, 2) ?></td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>

        <div class="summary">
            <div class="summary-row">
                <span>Subtotal:</span>
                <span>₹<?= number_format($subtotal, 2) ?></span>
            </div>
            <div class="summary-row">
                <span>Shipping:</span>
                <span>FREE</span>
            </div>
            <div class="summary-row">
                <span>Tax (0%):</span>
                <span>₹0.00</span>
            </div>
            <div class="summary-row grand-total">
                <span>TOTAL:</span>
                <span>₹<?= number_format($subtotal, 2) ?></span>
            </div>
        </div>

        <div class="thank-you">
            <div>Thank you for choosing TheraPix Clinic!</div>
            <div style="margin-top: 5px;">This invoice is valid without signature</div>
        </div>

        <div class="footer">
            <div>If you have any questions about this invoice, please contact</div>
            <div>contact@therapix.com or call +123 456 7890</div>
        </div>

        <div class="no-print">
            <button class="btn btn-primary" onclick="window.print()">Print Invoice</button>
            <button class="btn btn-secondary" onclick="window.location.href='cart.php'">Back to Cart</button>
        </div>
    </div>
</body>
</html>
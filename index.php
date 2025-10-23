<?php
require_once 'config/config.php';
requireLogin();

$page_title = "Dashboard";

// Get connection
$conn = getConnection();

// Today's date
$today = date('Y-m-d');

// Get today's sales
$sales_query = "SELECT COALESCE(SUM(total_amount), 0) as total_sales, 
                       COALESCE(SUM(paid_amount), 0) as paid_sales 
                FROM sales WHERE DATE(sale_date) = '$today'";
$sales_result = $conn->query($sales_query);
$sales_data = $sales_result->fetch_assoc();
$today_sales = $sales_data['total_sales'];

// Get today's purchases
$purchase_query = "SELECT COALESCE(SUM(total_amount), 0) as total_purchases 
                   FROM purchases WHERE DATE(purchase_date) = '$today'";
$purchase_result = $conn->query($purchase_query);
$purchase_data = $purchase_result->fetch_assoc();
$today_purchases = $purchase_data['total_purchases'];

// Get today's expenses
$expense_query = "SELECT COALESCE(SUM(amount), 0) as total_expenses 
                  FROM expenses WHERE DATE(expense_date) = '$today'";
$expense_result = $conn->query($expense_query);
$expense_data = $expense_result->fetch_assoc();
$today_expenses = $expense_data['total_expenses'];

// Calculate profit/loss (simplified)
$today_profit = $today_sales - $today_purchases - $today_expenses;

// Get receivables (unpaid/partial sales)
$receivables_query = "SELECT COALESCE(SUM(total_amount - paid_amount), 0) as receivables 
                      FROM sales WHERE payment_status IN ('pending', 'partial')";
$receivables_result = $conn->query($receivables_query);
$receivables_data = $receivables_result->fetch_assoc();
$receivables = $receivables_data['receivables'];

// Get payables (unpaid/partial purchases)
$payables_query = "SELECT COALESCE(SUM(total_amount - paid_amount), 0) as payables 
                   FROM purchases WHERE payment_status IN ('pending', 'partial')";
$payables_result = $conn->query($payables_query);
$payables_data = $payables_result->fetch_assoc();
$payables = $payables_data['payables'];

// Get recent sales
$recent_sales_query = "SELECT s.*, c.name as client_name, u.full_name as user_name 
                       FROM sales s 
                       LEFT JOIN clients c ON s.client_id = c.id 
                       LEFT JOIN users u ON s.created_by = u.id 
                       ORDER BY s.created_at DESC LIMIT 10";
$recent_sales = $conn->query($recent_sales_query);

// Get low stock items
$low_stock_query = "SELECT * FROM stock_items 
                    WHERE current_quantity <= reorder_level AND status = 'active' 
                    ORDER BY current_quantity ASC LIMIT 10";
$low_stock = $conn->query($low_stock_query);

include 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2><i class="bi bi-calendar-date"></i> Today's Summary</h2>
        <p class="text-muted">Overview of today's business activities - <?php echo date('F d, Y'); ?></p>
    </div>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <!-- Sales -->
    <div class="col-md-6 col-lg-3">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Sales</p>
                    <h3 class="mb-0"><?php echo formatCurrency($today_sales); ?></h3>
                </div>
                <div class="stats-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <i class="bi bi-cash-stack"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Purchases -->
    <div class="col-md-6 col-lg-3">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Purchases</p>
                    <h3 class="mb-0"><?php echo formatCurrency($today_purchases); ?></h3>
                </div>
                <div class="stats-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <i class="bi bi-cart-plus"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Expenses -->
    <div class="col-md-6 col-lg-3">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Expenses</p>
                    <h3 class="mb-0"><?php echo formatCurrency($today_expenses); ?></h3>
                </div>
                <div class="stats-icon" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                    <i class="bi bi-receipt-cutoff"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Profit/Loss -->
    <div class="col-md-6 col-lg-3">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Profit/Loss</p>
                    <h3 class="mb-0 <?php echo $today_profit >= 0 ? 'text-success' : 'text-danger'; ?>">
                        <?php echo formatCurrency(abs($today_profit)); ?>
                    </h3>
                </div>
                <div class="stats-icon" style="background: linear-gradient(135deg, #30cfd0 0%, #330867 100%);">
                    <i class="bi bi-graph-up"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Receivables and Payables -->
<div class="row g-4 mb-4">
    <!-- Receivables -->
    <div class="col-md-6">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Receivables</p>
                    <h4 class="mb-0"><?php echo formatCurrency($receivables); ?></h4>
                    <small class="text-muted">Amount to be received from clients</small>
                </div>
                <div class="stats-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <i class="bi bi-arrow-down-circle"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Payables -->
    <div class="col-md-6">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Payables</p>
                    <h4 class="mb-0"><?php echo formatCurrency($payables); ?></h4>
                    <small class="text-muted">Amount to be paid to suppliers</small>
                </div>
                <div class="stats-icon" style="background: linear-gradient(135deg, #ff9a56 0%, #ff6a88 100%);">
                    <i class="bi bi-arrow-up-circle"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Sales -->
    <div class="col-lg-7">
        <div class="card card-custom">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-clock-history"></i> Recent Sales</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Invoice #</th>
                                <th>Client</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($recent_sales->num_rows > 0): ?>
                                <?php while($sale = $recent_sales->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $sale['invoice_number']; ?></td>
                                        <td><?php echo $sale['client_name'] ?? 'Walk-in Customer'; ?></td>
                                        <td><?php echo formatCurrency($sale['total_amount']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo $sale['payment_status'] == 'paid' ? 'success' : 
                                                    ($sale['payment_status'] == 'partial' ? 'warning' : 'danger'); 
                                            ?>">
                                                <?php echo ucfirst($sale['payment_status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($sale['sale_date'])); ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">No recent sales</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Low Stock Alert -->
    <div class="col-lg-5">
        <div class="card card-custom">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Low Stock Alert</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Qty</th>
                                <th>Reorder</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($low_stock->num_rows > 0): ?>
                                <?php while($item = $low_stock->fetch_assoc()): ?>
                                    <tr>
                                        <td>
                                            <?php echo $item['item_name']; ?>
                                            <br><small class="text-muted"><?php echo $item['item_code']; ?></small>
                                        </td>
                                        <td>
                                            <span class="badge bg-danger"><?php echo $item['current_quantity']; ?></span>
                                        </td>
                                        <td><?php echo $item['reorder_level']; ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center text-success">
                                        <i class="bi bi-check-circle"></i> All stock levels are good
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
include 'includes/footer.php';
?>

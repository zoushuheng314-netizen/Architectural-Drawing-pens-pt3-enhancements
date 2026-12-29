<?php
ob_start();
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Dashboard</h2>
        <p class="text-muted mb-0">Real-time store overview and AI-powered business insights</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="text-muted small">Total Products</div>
                <h3 class="fw-bold text-primary mb-0"><?= (int)($summary['total_products'] ?? 0) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="text-muted small">Total Customers</div>
                <h3 class="fw-bold text-success mb-0"><?= (int)($summary['total_customers'] ?? 0) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="text-muted small">Total Orders</div>
                <h3 class="fw-bold text-warning mb-0"><?= (int)($summary['total_orders'] ?? 0) ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body">
                <div class="text-muted small">Total Revenue</div>
                <h3 class="fw-bold text-danger mb-0">$<?= number_format((float)($summary['total_revenue'] ?? 0), 2) ?></h3>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-stars text-primary me-2"></i>
                    Gemini AI Business Analysis
                </h5>
                <small class="text-muted">Generate actionable insights from live database records</small>
            </div>
            <div class="col-auto">
                <form method="post" action="<?= BASE_URL ?>dashboardcontroller">
                    <button type="submit" name="generate_ai" class="btn btn-primary btn-sm">
                        <i class="bi bi-magic me-1"></i> Generate AI Insights
                    </button>
                </form>
            </div>
        </div>

        <hr>

        <?php if (!empty($aiError)): ?>
            <div class="alert alert-danger mb-0">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                <?= htmlspecialchars($aiError) ?>
            </div>
        <?php elseif (!empty($aiInsight)): ?>
            <div class="bg-light border rounded p-3" style="white-space: pre-line;">
                <?= htmlspecialchars($aiInsight) ?>
            </div>
        <?php else: ?>
            <p class="text-muted mb-0">Click <strong>Generate AI Insights</strong> to analyze your sales, top products, and low-stock items using Google Gemini API.</p>
        <?php endif; ?>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="mb-3"><i class="bi bi-trophy text-warning me-2"></i>Top Selling Products</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>Product</th>
                                <th>Brand</th>
                                <th>Sold</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($summary['top_products'])): ?>
                                <?php foreach ($summary['top_products'] as $item): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item['fld_product_name']) ?></td>
                                        <td><?= htmlspecialchars($item['fld_product_brand']) ?></td>
                                        <td><?= (int)$item['total_sold'] ?></td>
                                        <td>$<?= number_format((float)$item['revenue'], 2) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center text-muted">No sales data available</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5 class="mb-3"><i class="bi bi-exclamation-circle text-danger me-2"></i>Low Stock Alert (&le; 15)</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Product</th>
                                <th>Brand</th>
                                <th>Qty</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($summary['low_stock'])): ?>
                                <?php foreach ($summary['low_stock'] as $item): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item['fld_product_num']) ?></td>
                                        <td><?= htmlspecialchars($item['fld_product_name']) ?></td>
                                        <td><?= htmlspecialchars($item['fld_product_brand']) ?></td>
                                        <td><span class="badge bg-danger"><?= (int)$item['fld_product_quantity'] ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center text-muted">All products are well stocked</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
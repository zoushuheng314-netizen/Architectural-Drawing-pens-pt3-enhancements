<?php

class DashboardModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getSummary() {
        $summary = [
            'total_products' => 0,
            'total_customers' => 0,
            'total_staffs' => 0,
            'total_orders' => 0,
            'total_revenue' => 0.0,
            'low_stock' => [],
            'top_products' => []
        ];

        $summary['total_products'] = (int)$this->db->query("SELECT COUNT(*) FROM tbl_products_a215513")->fetchColumn();
        $summary['total_customers'] = (int)$this->db->query("SELECT COUNT(*) FROM tbl_customers_a215513")->fetchColumn();
        $summary['total_staffs'] = (int)$this->db->query("SELECT COUNT(*) FROM tbl_staffs_a215513")->fetchColumn();
        $summary['total_orders'] = (int)$this->db->query("SELECT COUNT(*) FROM tbl_orders_a215513")->fetchColumn();

        $revSql = "SELECT COALESCE(SUM(od.fld_order_detail_quantity * p.fld_product_price), 0)
                   FROM tbl_orders_details_a215513 od
                   JOIN tbl_products_a215513 p ON od.fld_product_num = p.fld_product_num";
        $summary['total_revenue'] = (float)$this->db->query($revSql)->fetchColumn();

        $lowSql = "SELECT fld_product_num, fld_product_name, fld_product_brand, fld_product_quantity
                   FROM tbl_products_a215513
                   WHERE fld_product_quantity <= 15
                   ORDER BY fld_product_quantity ASC
                   LIMIT 5";
        $summary['low_stock'] = $this->db->query($lowSql)->fetchAll(PDO::FETCH_ASSOC);

        $topSql = "SELECT p.fld_product_name, p.fld_product_brand,
                          SUM(od.fld_order_detail_quantity) AS total_sold,
                          SUM(od.fld_order_detail_quantity * p.fld_product_price) AS revenue
                   FROM tbl_orders_details_a215513 od
                   JOIN tbl_products_a215513 p ON od.fld_product_num = p.fld_product_num
                   GROUP BY p.fld_product_num, p.fld_product_name, p.fld_product_brand
                   ORDER BY total_sold DESC
                   LIMIT 5";
        $summary['top_products'] = $this->db->query($topSql)->fetchAll(PDO::FETCH_ASSOC);

        return $summary;
    }
}
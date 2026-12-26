# Database Architecture & ERD Plan

## Overview
Appan Pharmacy Management System uses MySQL 8+ / MariaDB with strict relational integrity, foreign key constraints, and InnoDB engine supporting ACID transactions.

## Core Entities & Relationships
1. **users**: System administrators and staff (`id`, `username`, `password_hash`, `role`, `status`, `created_at`, `updated_at`).
2. **suppliers**: Medicine and equipment suppliers (`id`, `name`, `contact_person`, `phone`, `email`, `address`, `pan_vat`, `status`, `created_at`).
3. **medicines**: Master medicine catalog (`id`, `code`, `name`, `generic_name`, `category_id`, `dosage_form`, `unit`, `hsn_code`, `vat_classification`, `rack_location`, `min_stock_level`).
4. **batches**: Inventory batches linked to medicines and purchase orders (`id`, `medicine_id`, `batch_number`, `purchase_price`, `mrp`, `quantity`, `manufacturing_date`, `expiry_date`, `status`).
5. **purchase_orders**: Supplier purchase orders (`id`, `supplier_id`, `order_date`, `status`, `total_amount`, `created_by`).
6. **purchase_order_items**: Line items for purchase orders.
7. **sales**: POS sales transactions (`id`, `invoice_number`, `customer_id`, `subtotal`, `discount`, `tax_amount`, `grand_total`, `payment_method`, `payment_status`, `created_by`, `created_at`).
8. **sale_items**: Line items for sales linked to specific batches.
9. **sales_returns**: Return records (`id`, `sale_id`, `reason`, `refund_amount`, `approved_by`, `created_at`).
10. **customers**: Customer registry (`id`, `name`, `phone`, `address`, `pan_vat`, `created_at`).
11. **ledger**: Unified financial income/expense/return transactions.
12. **audit_logs**: Security and administrative audit trail (`id`, `user_id`, `action`, `ip_address`, `details`, `created_at`).

## Transaction & Concurrency Strategy
- All inventory-deducting POS sales and purchase receiving workflows wrap operations in `START TRANSACTION`, use `SELECT ... FOR UPDATE` on batch stock rows, and `COMMIT` or `ROLLBACK` on error.
- Strict DECIMAL(10,2) precision for all pricing and monetary values.

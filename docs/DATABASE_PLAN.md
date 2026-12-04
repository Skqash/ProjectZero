# Brix Computer Trading — POS & Inventory System
## Complete Database Plan

---

## 1. Users & Roles

### `roles`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| name | varchar(50) | admin, manager, cashier |
| permissions | json | array of permission keys |
| created_at | timestamp | |
| updated_at | timestamp | |

### `users`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| role_id | bigint FK → roles | |
| name | varchar(100) | |
| username | varchar(50) unique | |
| password | varchar(255) | hashed |
| pin | varchar(10) | nullable, for quick POS login |
| station_id | bigint FK → stations nullable | default station |
| is_active | boolean | default true |
| last_login_at | timestamp nullable | |
| created_by | bigint FK → users nullable | |
| created_at | timestamp | |
| updated_at | timestamp | |
| deleted_at | timestamp nullable | soft delete |

---

## 2. Stations

### `stations`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| name | varchar(100) | e.g. Store, Warehouse |
| type | enum | store, warehouse |
| address | varchar(255) nullable | |
| is_active | boolean | default true |
| created_at | timestamp | |
| updated_at | timestamp | |

---

## 3. Products & Categories

### `categories`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| parent_id | bigint FK → categories nullable | for sub-categories |
| name | varchar(100) | |
| description | text nullable | |
| is_active | boolean | default true |
| created_at | timestamp | |
| updated_at | timestamp | |

**Sample categories:** Computer Products, Piso WiFi, Karaoke, Networking, Electronics Parts, Accessories, Others

### `units`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| name | varchar(50) | piece, box, set, meter, kg, lot, roll |
| abbreviation | varchar(10) | pc, bx, set, m, kg, lot, rl |
| created_at | timestamp | |
| updated_at | timestamp | |

### `products`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| category_id | bigint FK → categories | |
| unit_id | bigint FK → units | |
| sku | varchar(100) unique | auto-generated |
| name | varchar(255) | |
| description | text nullable | |
| cost_price | decimal(12,2) | default 0 |
| selling_price | decimal(12,2) | |
| vat_type | enum | vat_inclusive, vat_exclusive, vat_exempt |
| reorder_level | decimal(10,2) | default 0 |
| is_active | boolean | default true |
| has_variants | boolean | default false |
| created_by | bigint FK → users | |
| created_at | timestamp | |
| updated_at | timestamp | |
| deleted_at | timestamp nullable | soft delete |

### `product_variants`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| product_id | bigint FK → products | |
| name | varchar(255) | e.g. "Intel i5 / 8GB RAM / 256GB SSD" |
| sku | varchar(100) unique nullable | |
| cost_price | decimal(12,2) nullable | overrides product if set |
| selling_price | decimal(12,2) nullable | overrides product if set |
| is_active | boolean | default true |
| created_at | timestamp | |
| updated_at | timestamp | |

### `product_images`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| product_id | bigint FK → products | |
| path | varchar(500) | |
| is_primary | boolean | default false |
| created_at | timestamp | |

---

## 4. Inventory

### `stock_levels`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| product_id | bigint FK → products | |
| variant_id | bigint FK → product_variants nullable | |
| station_id | bigint FK → stations | |
| quantity | decimal(12,2) | current stock |
| updated_at | timestamp | |
| UNIQUE | | (product_id, variant_id, station_id) |

### `stock_movements`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| reference_type | varchar(50) | purchase, sale, transfer, adjustment, void, return |
| reference_id | bigint | polymorphic ID |
| product_id | bigint FK → products | |
| variant_id | bigint FK → product_variants nullable | |
| from_station_id | bigint FK → stations nullable | |
| to_station_id | bigint FK → stations nullable | |
| quantity | decimal(12,2) | positive = in, negative = out |
| quantity_before | decimal(12,2) | snapshot |
| quantity_after | decimal(12,2) | snapshot |
| notes | text nullable | |
| created_by | bigint FK → users | |
| created_at | timestamp | |

### `stock_transfers`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| transfer_number | varchar(50) unique | TRF-YYYYMMDD-XXXX |
| from_station_id | bigint FK → stations | |
| to_station_id | bigint FK → stations | |
| status | enum | pending, in_transit, received, cancelled |
| notes | text nullable | |
| requested_by | bigint FK → users | |
| approved_by | bigint FK → users nullable | |
| received_by | bigint FK → users nullable | |
| requested_at | timestamp | |
| approved_at | timestamp nullable | |
| received_at | timestamp nullable | |
| created_at | timestamp | |
| updated_at | timestamp | |

### `stock_transfer_items`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| transfer_id | bigint FK → stock_transfers | |
| product_id | bigint FK → products | |
| variant_id | bigint FK → product_variants nullable | |
| quantity_requested | decimal(12,2) | |
| quantity_received | decimal(12,2) nullable | |
| notes | text nullable | |

### `stock_adjustments`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| adjustment_number | varchar(50) unique | ADJ-YYYYMMDD-XXXX |
| station_id | bigint FK → stations | |
| reason | varchar(255) | damaged, expired, found, correction |
| notes | text nullable | |
| status | enum | pending, approved, rejected |
| requested_by | bigint FK → users | |
| approved_by | bigint FK → users nullable | |
| created_at | timestamp | |
| updated_at | timestamp | |

### `stock_adjustment_items`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| adjustment_id | bigint FK → stock_adjustments | |
| product_id | bigint FK → products | |
| variant_id | bigint FK → product_variants nullable | |
| quantity_before | decimal(12,2) | |
| quantity_change | decimal(12,2) | positive or negative |
| quantity_after | decimal(12,2) | |

---

## 5. Purchases (Receiving Stocks)

### `suppliers`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| name | varchar(255) | |
| contact_person | varchar(100) nullable | |
| phone | varchar(50) nullable | |
| email | varchar(100) nullable | |
| address | text nullable | |
| is_active | boolean | default true |
| created_at | timestamp | |
| updated_at | timestamp | |

### `purchase_orders`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| po_number | varchar(50) unique | PO-YYYYMMDD-XXXX |
| supplier_id | bigint FK → suppliers nullable | |
| station_id | bigint FK → stations | receiving station |
| status | enum | draft, ordered, partial, received, cancelled |
| subtotal | decimal(12,2) | |
| vat_amount | decimal(12,2) | |
| total_amount | decimal(12,2) | |
| notes | text nullable | |
| ordered_by | bigint FK → users | |
| received_by | bigint FK → users nullable | |
| ordered_at | timestamp nullable | |
| received_at | timestamp nullable | |
| created_at | timestamp | |
| updated_at | timestamp | |

### `purchase_order_items`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| po_id | bigint FK → purchase_orders | |
| product_id | bigint FK → products | |
| variant_id | bigint FK → product_variants nullable | |
| quantity_ordered | decimal(12,2) | |
| quantity_received | decimal(12,2) | default 0 |
| cost_price | decimal(12,2) | price at time of purchase |
| subtotal | decimal(12,2) | |

---

## 6. Customers

### `customers`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| customer_number | varchar(50) unique | CUST-XXXXX |
| first_name | varchar(100) | |
| last_name | varchar(100) | |
| phone | varchar(50) nullable unique | |
| email | varchar(100) nullable | |
| address | text nullable | |
| store_credit | decimal(12,2) | default 0 |
| notes | text nullable | |
| is_active | boolean | default true |
| created_by | bigint FK → users | |
| created_at | timestamp | |
| updated_at | timestamp | |

---

## 7. POS / Sales

### `sales`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| sale_number | varchar(50) unique | SALE-YYYYMMDD-XXXX |
| receipt_number | varchar(50) unique | OR-YYYYMMDD-XXXX |
| station_id | bigint FK → stations | |
| customer_id | bigint FK → customers nullable | walk-in allowed |
| cashier_id | bigint FK → users | |
| status | enum | pending, completed, voided, refunded |
| subtotal | decimal(12,2) | before VAT & discount |
| discount_amount | decimal(12,2) | default 0 |
| vat_amount | decimal(12,2) | |
| total_amount | decimal(12,2) | |
| amount_tendered | decimal(12,2) nullable | for cash |
| change_amount | decimal(12,2) | default 0 |
| notes | text nullable | |
| voided_by | bigint FK → users nullable | |
| voided_at | timestamp nullable | |
| void_reason | text nullable | |
| created_at | timestamp | |
| updated_at | timestamp | |

### `sale_items`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| sale_id | bigint FK → sales | |
| product_id | bigint FK → products | |
| variant_id | bigint FK → product_variants nullable | |
| quantity | decimal(12,2) | |
| unit_price | decimal(12,2) | price at time of sale |
| discount_amount | decimal(12,2) | default 0 |
| vat_amount | decimal(12,2) | |
| subtotal | decimal(12,2) | |
| total_amount | decimal(12,2) | |

### `sale_payments`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| sale_id | bigint FK → sales | |
| payment_method | enum | cash, gcash, bank_transfer, store_credit, card |
| reference_number | varchar(100) nullable | GCash ref, bank ref |
| amount | decimal(12,2) | |
| notes | text nullable | |
| created_at | timestamp | |

### `discounts`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| name | varchar(100) | e.g. Senior, PWD, Employee |
| type | enum | percentage, fixed |
| value | decimal(10,2) | |
| requires_approval | boolean | default false |
| is_active | boolean | default true |
| created_at | timestamp | |
| updated_at | timestamp | |

---

## 8. Refunds & Voids

### `refunds`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| refund_number | varchar(50) unique | REF-YYYYMMDD-XXXX |
| sale_id | bigint FK → sales | |
| reason | text | |
| subtotal | decimal(12,2) | |
| vat_amount | decimal(12,2) | |
| total_amount | decimal(12,2) | |
| refund_method | enum | cash, gcash, bank_transfer, store_credit |
| status | enum | pending, approved, rejected, completed |
| requested_by | bigint FK → users | |
| approved_by | bigint FK → users nullable | manager or admin |
| created_at | timestamp | |
| updated_at | timestamp | |

### `refund_items`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| refund_id | bigint FK → refunds | |
| sale_item_id | bigint FK → sale_items | |
| quantity | decimal(12,2) | |
| unit_price | decimal(12,2) | |
| total_amount | decimal(12,2) | |

---

## 9. Loans

### `loans`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| loan_number | varchar(50) unique | LOAN-XXXXXX |
| customer_id | bigint FK → customers | |
| principal_amount | decimal(12,2) | original loan |
| interest_rate | decimal(5,2) | percent, default 0 |
| total_amount | decimal(12,2) | principal + interest |
| balance | decimal(12,2) | remaining balance |
| payment_schedule | enum | weekly, bi-weekly, monthly |
| installment_amount | decimal(12,2) | fixed per schedule |
| status | enum | active, fully_paid, defaulted, cancelled |
| notes | text nullable | |
| approved_by | bigint FK → users | manager or admin |
| created_at | timestamp | |
| updated_at | timestamp | |

### `loan_payments`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| loan_id | bigint FK → loans | |
| payment_number | int | sequential per loan |
| amount | decimal(12,2) | |
| payment_method | enum | cash, gcash, bank_transfer |
| reference_number | varchar(100) nullable | |
| balance_before | decimal(12,2) | |
| balance_after | decimal(12,2) | |
| collected_by | bigint FK → users | |
| payment_date | date | |
| created_at | timestamp | |

### `loan_items`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| loan_id | bigint FK → loans | |
| product_id | bigint FK → products nullable | if loan is for a product |
| variant_id | bigint FK → product_variants nullable | |
| description | varchar(255) | |
| quantity | decimal(12,2) | default 1 |
| unit_price | decimal(12,2) | |
| total_price | decimal(12,2) | |

---

## 10. Internet Subscribers (Piso WiFi / Monthly Plans)

### `internet_plans`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| name | varchar(100) | e.g. 10Mbps Plan, 25Mbps Plan |
| speed_mbps | int nullable | |
| monthly_fee | decimal(10,2) | |
| description | text nullable | |
| is_active | boolean | default true |
| created_at | timestamp | |
| updated_at | timestamp | |

### `internet_subscribers`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| subscriber_number | varchar(50) unique | ISUB-XXXXX |
| customer_id | bigint FK → customers | |
| plan_id | bigint FK → internet_plans | |
| account_name | varchar(100) | |
| address | text nullable | |
| status | enum | active, suspended, terminated |
| connection_date | date | |
| billing_day | tinyint | 1-28, day of month bill is due |
| balance | decimal(10,2) | default 0 (credit balance) |
| notes | text nullable | |
| created_by | bigint FK → users | |
| created_at | timestamp | |
| updated_at | timestamp | |

### `subscriber_bills`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| bill_number | varchar(50) unique | BILL-YYYYMMDD-XXXX |
| subscriber_id | bigint FK → internet_subscribers | |
| billing_period_start | date | |
| billing_period_end | date | |
| amount_due | decimal(10,2) | |
| penalty_amount | decimal(10,2) | default 0 |
| total_amount | decimal(10,2) | |
| status | enum | unpaid, partial, paid, waived |
| due_date | date | |
| created_at | timestamp | |
| updated_at | timestamp | |

### `subscriber_payments`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| bill_id | bigint FK → subscriber_bills nullable | |
| subscriber_id | bigint FK → internet_subscribers | |
| amount | decimal(10,2) | |
| payment_method | enum | cash, gcash, bank_transfer |
| reference_number | varchar(100) nullable | |
| collected_by | bigint FK → users | |
| payment_date | date | |
| notes | text nullable | |
| created_at | timestamp | |

---

## 11. Repair Job Orders

### `repair_categories`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| name | varchar(100) | Computer Repair, Electronics Repair |
| description | text nullable | |
| is_active | boolean | default true |

### `repair_jobs`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| job_number | varchar(50) unique | JOB-YYYYMMDD-XXXX |
| repair_category_id | bigint FK → repair_categories | |
| customer_id | bigint FK → customers nullable | |
| customer_name | varchar(100) nullable | walk-in without account |
| customer_phone | varchar(50) nullable | |
| device_type | varchar(100) | e.g. Desktop PC, Laptop, TV Board |
| device_brand | varchar(100) nullable | |
| device_model | varchar(100) nullable | |
| serial_number | varchar(100) nullable | |
| problem_description | text | customer-reported issue |
| diagnosis | text nullable | technician findings |
| estimated_cost | decimal(10,2) nullable | |
| final_cost | decimal(10,2) nullable | |
| status | enum | received, diagnosing, waiting_parts, in_repair, for_pickup, released, cancelled |
| priority | enum | normal, urgent |
| received_by | bigint FK → users | |
| assigned_to | bigint FK → users nullable | technician |
| received_at | timestamp | |
| estimated_completion | date nullable | |
| completed_at | timestamp nullable | |
| released_at | timestamp nullable | |
| released_by | bigint FK → users nullable | |
| warranty_days | int | default 0 |
| notes | text nullable | |
| created_at | timestamp | |
| updated_at | timestamp | |

### `repair_job_parts`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| job_id | bigint FK → repair_jobs | |
| product_id | bigint FK → products nullable | from inventory |
| description | varchar(255) | part name if not from inventory |
| quantity | decimal(10,2) | default 1 |
| unit_cost | decimal(10,2) | |
| unit_price | decimal(10,2) | selling price to customer |
| total_price | decimal(10,2) | |

### `repair_job_payments`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| job_id | bigint FK → repair_jobs | |
| amount | decimal(10,2) | |
| payment_method | enum | cash, gcash, bank_transfer |
| reference_number | varchar(100) nullable | |
| collected_by | bigint FK → users | |
| payment_date | date | |
| notes | text nullable | |
| created_at | timestamp | |

### `repair_status_logs`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| job_id | bigint FK → repair_jobs | |
| from_status | varchar(50) nullable | |
| to_status | varchar(50) | |
| notes | text nullable | |
| changed_by | bigint FK → users | |
| created_at | timestamp | |

---

## 12. Activity & Audit Logs

### `activity_logs`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| user_id | bigint FK → users nullable | |
| action | varchar(100) | e.g. sale.created, void.approved |
| model_type | varchar(100) nullable | App\Models\Sale |
| model_id | bigint nullable | |
| description | text nullable | |
| old_values | json nullable | before state |
| new_values | json nullable | after state |
| ip_address | varchar(50) nullable | |
| user_agent | text nullable | |
| station_id | bigint FK → stations nullable | |
| created_at | timestamp | |

---

## 13. Settings

### `settings`
| Column | Type | Notes |
|---|---|---|
| id | bigint PK | |
| key | varchar(100) unique | |
| value | text nullable | |
| type | varchar(50) | string, integer, decimal, boolean, json |
| description | text nullable | |
| updated_by | bigint FK → users nullable | |
| updated_at | timestamp | |

**Default settings:**
- `company_name` = Brix Computer Trading
- `company_address` = (to fill)
- `company_phone` = (to fill)
- `vat_rate` = 12
- `vat_type` = exclusive (added on top)
- `receipt_prefix` = OR
- `currency` = PHP
- `currency_symbol` = ₱
- `backup_path` = (to configure)

---

## Repair Status Workflow

```
Received → Diagnosing → Waiting for Parts → In Repair → For Pickup → Released
                                                       ↘ Cancelled (any stage)
```

---

## Number Formats

| Document | Format | Example |
|---|---|---|
| Receipt | OR-YYYYMMDD-XXXX | OR-20261204-0001 |
| Sale | SALE-YYYYMMDD-XXXX | SALE-20261204-0001 |
| Purchase Order | PO-YYYYMMDD-XXXX | PO-20261204-0001 |
| Transfer | TRF-YYYYMMDD-XXXX | TRF-20261204-0001 |
| Loan | LOAN-XXXXXX | LOAN-000001 |
| Job Order | JOB-YYYYMMDD-XXXX | JOB-20261204-0001 |
| Subscriber | ISUB-XXXXX | ISUB-00001 |
| Customer | CUST-XXXXX | CUST-00001 |
| Bill | BILL-YYYYMMDD-XXXX | BILL-20261204-0001 |
| Refund | REF-YYYYMMDD-XXXX | REF-20261204-0001 |
| Adjustment | ADJ-YYYYMMDD-XXXX | ADJ-20261204-0001 |

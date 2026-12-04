# Brix Computer Trading — POS & Inventory System

A local web-based POS and inventory management system built with Laravel.

## Features

- **POS** — Sales, receipts, VAT (12% exclusive), split payments
- **Inventory** — Products, variants, stock levels per station, transfers, adjustments
- **Customers** — Accounts, store credit
- **Loans** — Fixed installment store loans
- **Internet Subscribers** — Monthly billing, payment collection
- **Repair Jobs** — Computer Repair and Electronics Repair tracks
- **Purchasing** — Supplier orders, stock receiving
- **Reports** — Sales, inventory, loans, subscriber reports
- **Roles** — Admin, Manager, Cashier
- **Audit** — Full activity log, stock movement history

## Stations

| Station | Type |
|---|---|
| Store | POS + sales |
| Warehouse | Stock storage |

## Payment Methods

- Cash
- GCash
- Bank Transfer
- Store Credit
- Card *(coming soon)*

## Quick Start

1. Install PHP 8.2+ and Composer (see `docs/SETUP.md`)
2. Run `install.bat`
3. Open http://localhost:8000

## Development Phases

| Phase | Module | Status |
|---|---|---|
| 1A | Foundation, Auth, Roles | 🔄 Ready to build |
| 2 | Products, Categories, Inventory | ⏳ Pending |
| 3 | Stations, Stock Transfers | ⏳ Pending |
| 4 | POS & Payments | ⏳ Pending |
| 5 | Customers & Store Credit | ⏳ Pending |
| 6 | Loans | ⏳ Pending |
| 7 | Internet Subscribers | ⏳ Pending |
| 8 | Repair Job Orders | ⏳ Pending |
| 9 | Reports, PDF, Excel | ⏳ Pending |
| 10 | Backups, Security | ⏳ Pending |

## Database

- **Development:** SQLite (zero config)
- **Production:** MySQL

See `docs/DATABASE_PLAN.md` for all tables and relationships.

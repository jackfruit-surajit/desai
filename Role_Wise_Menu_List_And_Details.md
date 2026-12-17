# Desai Distribution Management System (DDMS) — Role-Wise Menu List & Details

This document lists every navigation menu, submenu, route, controller, sub-page, and modal/pop-up available across the **Super Admin**, **Manufacturer**, and **Warehouse** panels.

---

## 1. Super Admin Panel (`/admin`)

- **Login URL:** `/admin/login` (Route: `admin-login`)
- **Menu Template:** [`resources/views/admin/layouts/menu-list.blade.php`](file:///c:/laragon/www/desai/resources/views/admin/layouts/menu-list.blade.php)

### Menu Summary

| # | Menu Item | Submenus / Sections | Route Name | URL |
| :-: | :--- | :--- | :--- | :--- |
| 1 | **Dashboard** | Main Overview | `admin-dashboard` | `/admin/dashboard` |
| 2 | **Staff Management** | Drivers | `drivers` | `/admin/drivers` |
| 2.1 | | Sales Executives | `sales-executives` | `/admin/sales-executives` |
| 2.2 | | Warehouse | `warehouses` | `/admin/warehouses` |
| 3 | **State Management** | States List & CRUD | `states` | `/admin/states` |
| 4 | **Area Management** | Areas List & CRUD | `areas` | `/admin/areas` |
| 5 | **Route Management** | Roads / Routes List & CRUD | `roads` | `/admin/roads` |
| 6 | **Customers / Shops** | Shops List & CRUD | `customer-list` | `/admin/customer-list` |
| 7 | **Vehicle Management** | Vehicles List & CRUD | `vehicles` | `/admin/vehicles` |
| 8 | **Fleet & Expenses** | Fuel Reports | `admin-fleet-fuel-reports` | `/admin/fleet/fuel-reports` |
| 8.1 | | Daily Expense Reports | `admin-fleet-daily-expenses` | `/admin/fleet/daily-expenses` |
| 8.2 | | Repair & Service Reports | `admin-fleet-repair-reports` | `/admin/fleet/repair-reports` |
| 9 | **Product Management** | Products Catalog & Pricing | `products` | `/admin/products` |
| 10 | **MIS & Reports** | Daily sales | `invoice-list` | `/admin/invoice-list` |
| 10.1 | | Driver Attendance | `driver-attendance` | `/admin/driver-attendance` |
| 10.2 | | Driver Route Logs | `driver-route-logs` | `/admin/driver-route-logs` |
| 10.3 | | Sales Executive Attendance | `sales-executive-attendance` | `/admin/sales-executive-attendance` |
| 10.4 | | Sales Executive Area Logs | `sales-executive-area-logs-list` | `/admin/sales-executive-area-logs-list` |
| 10.5 | | Shop Delivery History | `shop-delivery-history` | `/admin/shop-delivery-history` |
| 10.6 | | Sales Visit History | `sales-visit-history` | `/admin/sales-visit-history` |

---

### Detailed Breakdown — Super Admin

1. **Dashboard** (`Admin\DashboardController@index`)
   - Central KPI overview of staff, shops, products, warehouses, and daily operational metrics.

2. **Staff Management**
   - **Drivers** (`/admin/drivers` — `Admin\StaffController@driverList`):
     - View all drivers via DataTables (`driver-datatable`), toggle active status (`staff-status-change/{id}`), delete (`staff-delete/{id}`).
     - **Sub-pages:** Create Driver (`/admin/driver-create`), Edit Driver (`/admin/driver-edit/{id}`), Assign Location/Area & Road Arrangement (`/admin/driver-assign-location/{id}`), Assign Warehouse (`/admin/driver-warehouse/{id}`), Monthly Attendance (`/admin/user-monthly-attendance/{id}`), Monthly Route Log (`/admin/driver-monthly-route-log/{id}`).
   - **Sales Executives** (`/admin/sales-executives` — `Admin\SalesExecutiveController@salesExecutives`):
     - Manage field sales executives via DataTables (`sales-executive-datatable`).
     - **Sub-pages:** Create (`/admin/sales-executive-create`), Edit (`/admin/sales-executive-edit/{id}`), Assign Location (`/admin/sales-executive-assign-location/{id}`), Area Log Detail (`/admin/sales-executive-area-log/{id}`).
   - **Warehouse** (`/admin/warehouses` — `Admin\WarehouseController@warehouseList`):
     - Manage regional warehouse accounts (`warehouse-datatable`), Create (`/admin/warehouse-create`), Edit (`/admin/warehouse-edit/{id}`).

3. **State Management** (`/admin/states` — `Admin\StateManagementController`)
   - List (`states`), Add (`state-add`), Edit (`state-edit/{id}`), Status Change (`state-status-change/{id}`), Delete (`state-delete/{id}`).

4. **Area Management** (`/admin/areas` — `Admin\AreaManagementController`)
   - Manage operational areas/zones linked to states: List (`areas`), Add (`area-add`), Edit (`area-edit/{id}`), Status Change (`area-status-change/{id}`), Delete (`area-delete/{id}`).

5. **Route Management** (`/admin/roads` — `Admin\RoadManagementController`)
   - Manage delivery roads/beats under areas: List (`roads`), Add (`road-add`), Edit (`road-edit/{id}`), Status Change (`road-status-change/{id}`), Delete (`road-delete/{id}`).

6. **Customers / Shops** (`/admin/customer-list` — `Admin\CustomerController`)
   - Manage retail shops/customers assigned to roads & areas: List (`customer-list`), Add (`customer-add`), Edit (`customer-edit/{id}`), Status Change (`customer-status-change/{id}`), Delete (`customer-delete/{id}`).

7. **Vehicle Management** (`/admin/vehicles` — `Admin\VehicleManagement`)
   - Manage fleet vehicles & driver assignments: List (`vehicles`), Add (`vehicle-add`), Edit (`vehicle-edit/{id}`), Status Change (`vehicle-status-change/{id}`), Delete (`vehicle-delete/{id}`).

8. **Fleet & Expenses** (`Admin\FleetReportController` — View-only consolidated reports with Warehouse → Driver auto-filtering)
   - **Fuel Reports** (`/admin/fleet/fuel-reports`): Filter by Warehouse, Driver, Vehicle, and Date Range; includes `#imageModal` popup to preview uploaded fuel receipt slips.
   - **Daily Expense Reports** (`/admin/fleet/daily-expenses`): Filter by Warehouse, Driver, Vehicle, and Date Range; includes `#imageModal` popup to preview expense vouchers.
   - **Repair & Service Reports** (`/admin/fleet/repair-reports`): Filter by Warehouse, Driver, Vehicle, and Date Range; includes `#imageModal` popup to preview garage repair bills.

9. **Product Management** (`/admin/products` — `Admin\ProductController`)
   - Master product catalog: List (`products`), Create (`product-create`), Edit (`product-edit/{id}`), Status Change (`product-status-change/{id}`), Delete (`product-delete/{id}`).

10. **MIS & Reports**
    - **Daily sales** (`/admin/invoice-list` — `Admin\ProductController@invoiceList`): Field sales invoices list and invoice PDF download (`/admin/invoice`).
    - **Driver Attendance** (`/admin/driver-attendance` — `Admin\StaffController@driverAttendance`): Daily driver punch-in/out logs, GPS, and selfie audit.
    - **Driver Route Logs** (`/admin/driver-route-logs` — `Admin\StaffController@driverRouteLogs`): Daily route execution records.
    - **Sales Executive Attendance** (`/admin/sales-executive-attendance` — `Admin\SalesExecutiveController@salesExecutiveAttendance`): Daily sales executive attendance records.
    - **Sales Executive Area Logs** (`/admin/sales-executive-area-logs-list` — `Admin\SalesExecutiveController@salesExecutiveAreaLogsList`): Field area visit logs.
    - **Shop Delivery History** (`/admin/shop-delivery-history` — `Admin\ShopDeliveryHistoryController@index`): Completed/failed/pending shop delivery audit logs.
    - **Sales Visit History** (`/admin/sales-visit-history` — `Admin\SalesVisitHistoryController@index`): Shop visit logs and remarks.

11. **Topbar / Account & System**
    - **Profile** (`/admin/admin-profile`), **Change Password** (`admin-change-password`), **Settings** (`/admin/settings` — `Admin\SettingsController`), **Clear Cache** (`/admin/clear-cache`), **Logout** (`/admin/logout`).

---

## 2. Manufacturer Panel (`/manufacture`)

- **Login URL:** `/manufacture/login` (Route: `manufacture-login`)
- **Menu Template:** [`resources/views/manufacture/layouts/menu-list.blade.php`](file:///c:/laragon/www/desai/resources/views/manufacture/layouts/menu-list.blade.php)

### Menu Summary

| # | Menu Item | Submenus / Sections | Route Name | URL |
| :-: | :--- | :--- | :--- | :--- |
| 1 | **Dashboard** | Plant Overview | `manufacture-dashboard` | `/manufacture/dashboard` |
| 2 | **Product Management** | Products List & CRUD | `manufacture-products` | `/manufacture/products` |
| 3 | **Stock Management** | Factory Stock | `manufacture-stock` | `/manufacture/stock` |
| 3.1 | | Warehouse Stock View | `manufacture-warehouse-stock` | `/manufacture/warehouse-stock` |
| 3.2 | | Stock Movement Logs | `manufacture-stock-logs` | `/manufacture/stock-logs` |

---

### Detailed Breakdown — Manufacturer

1. **Dashboard** (`Manufacture\DashboardController@index`)
   - Factory production and stock overview.

2. **Product Management** (`/manufacture/products` — `Manufacture\ProductController`)
   - View manufactured products (`manufacture-product-datatable`), Create Product (`/manufacture/product-create`), Edit Product (`/manufacture/product-edit/{id}`), Delete Product (`/manufacture/product-delete/{id}`).

3. **Stock Management** (`Manufacture\StockController`)
   - **Factory Stock** (`/manufacture/stock`):
     - View current factory stock levels (`manufacture-stock-datatable`).
     - **Modals:** Quick Add Stock Modal (`#quickAddStockModal` → `manufacture-stock-quick-add`) and Edit Stock Modal (`#editStockModal` → `manufacture-stock-update`).
     - **Sub-pages:** Dispatch / Add Stock (`/manufacture/stock-create`), Edit Stock (`/manufacture/stock-edit/{id}`).
   - **Warehouse Stock View** (`/manufacture/warehouse-stock`):
     - Monitor live stock levels across regional warehouses (`manufacture-warehouse-stock-datatable`).
   - **Stock Movement Logs** (`/manufacture/stock-logs`):
     - Audit trail of factory stock additions, edits, and dispatches (`manufacture-stock-logs-datatable`).

4. **Topbar / Account**
   - **Profile** (`/manufacture/manufacture-profile`), **Change Password** (`manufacture-change-password`), **Clear Cache** (`/manufacture/clear-cache`), **Logout** (`/manufacture/logout`).

---

## 3. Warehouse Panel (`/warehouse`)

- **Login URL:** `/warehouse/login` (Route: `warehouse-login`)
- **Menu Template:** [`resources/views/warehouse/layouts/menu-list.blade.php`](file:///c:/laragon/www/desai/resources/views/warehouse/layouts/menu-list.blade.php)

### Menu Summary

| # | Menu Item | Submenus / Sections | Route Name | URL |
| :-: | :--- | :--- | :--- | :--- |
| 1 | **Dashboard** | Depot Overview | `warehouse-dashboard` | `/warehouse/dashboard` |
| 2 | **Product Management** | Products & Pricing | `warehouse-products` | `/warehouse/products` |
| 3 | **Stock Management** | Warehouse Stock | `warehouse-stock` | `/warehouse/stock` |
| 4 | **Driver Management** | Product Assign | `driver-product-create` | `/warehouse/driver-product-create` |
| 4.1 | | Report List | `driver-management-report` | `/warehouse/driver-management-report` |
| 5 | **Driver Daily Sales** | Driver-wise Daily Sales | `warehouse-daily-sales-report` | `/warehouse/daily-sales-report` |
| 6 | **Product Daily Sales** | Product-wise Daily Sales | `warehouse-product-daily-sales-report` | `/warehouse/product-daily-sales-report` |
| 7 | **Invoice Management** | Invoices List & Create | `warehouse-invoice` | `/warehouse/invoice` |
| 8 | **Fleet & Expenses** | Fuel Logs | `warehouse-vehicle-fuel-logs` | `/warehouse/vehicle/fuel-logs` |
| 8.1 | | Daily Expenses | `warehouse-vehicle-daily-expenses` | `/warehouse/vehicle/daily-expenses` |
| 8.2 | | Repair Costs | `warehouse-vehicle-repair-logs` | `/warehouse/vehicle/repair-logs` |

---

### Detailed Breakdown — Warehouse

1. **Dashboard** (`Warehouse\DashboardController@index`)
   - Warehouse inventory, driver dispatches, and daily sales summary.

2. **Product Management** (`/warehouse/products` — `Warehouse\ProductController`)
   - View product catalog (`warehouse-product-datatable`) and update product details (`/warehouse/product-details/{id}`).

3. **Stock Management** (`/warehouse/stock` — `Warehouse\StockController@index`)
   - View current available depot stock in cases and loose bottles (`warehouse-stock-datatable`).

4. **Driver Management** (`Warehouse\DriverManagementController`)
   - **Product Assign** (`/warehouse/driver-product-create`): Assign products (cases & loose bottles) to drivers with automatic carry-forward stock lookup (`warehouse-driver-carry-forward-stock/{driver_id}`) and warehouse stock deduction.
   - **Report List** (`/warehouse/driver-management-report`): View driver dispatch summary (`get-driver-management-report-datatable`), driver-specific assignment history (`/warehouse/driver-product-list/{id}`), and edit assignments (`/warehouse/driver-product-edit/{id}`).

5. **Driver Daily Sales** (`/warehouse/daily-sales-report` — `Warehouse\DailySalesReportController`)
   - Driver-wise daily summary of **Total Assigned**, **Carry Forward**, **Total Returned**, **Total Sold**, and **Total Sales (₹)** with date & driver filters.
   - **Modals:**
     - **Product Breakdown Modal** (`#breakdownModal` via `/warehouse/daily-sales-report-breakdown/{driver_id}/{date}`): Item-by-item breakdown for a driver.
     - **Record / Confirm Return Modal** (`#returnModal` via `/warehouse/driver-returns-data/{driver_id}/{date}` → `warehouse-driver-return-store`): Record returned or carry-forward quantities (including `0` returns when all assigned stock is sold).

6. **Product Daily Sales** (`/warehouse/product-daily-sales-report` — `Warehouse\ProductDailySalesReportController`)
   - Product-wise daily sales, assigned, returned, and current warehouse stock report with CSV export (`warehouse-product-daily-sales-report-export`).
   - **Modal:** **Driver Breakdown Modal** (`#driverBreakdownModal` via `/warehouse/product-daily-sales-report-breakdown/{product_id}/{date}`) showing per-driver breakdown for each product.

7. **Invoice Management** (`Warehouse\StockController`)
   - View warehouse B2B invoices (`/warehouse/invoice` — `warehouse-invoice-datatable`) and generate new invoices (`/warehouse/invoice-create`).

8. **Fleet & Expenses** (`Warehouse\VehicleManagementController`)
   - Automatically binds and locks a driver's assigned vehicle (`warehouse-vehicle-get-driver-vehicle/{driver_id}`) and fetches previous odometer readings (`warehouse-vehicle-get-odometer/{vehicle_id}`).
   - **Fuel Logs** (`/warehouse/vehicle/fuel-logs`): List, Create (`/warehouse/vehicle/fuel-logs/create`), Edit (`/warehouse/vehicle/fuel-logs/{id}/edit`), Delete, plus `#imageModal` receipt viewer.
   - **Daily Expenses** (`/warehouse/vehicle/daily-expenses`): List, Create (`/warehouse/vehicle/daily-expenses/create`), Edit (`/warehouse/vehicle/daily-expenses/{id}/edit`), Delete, plus `#imageModal` voucher viewer.
   - **Repair Costs** (`/warehouse/vehicle/repair-logs`): List, Create (`/warehouse/vehicle/repair-logs/create`), Edit (`/warehouse/vehicle/repair-logs/{id}/edit`), Delete, plus `#imageModal` bill viewer.

9. **Topbar / Account**
   - **Profile** (`/warehouse/warehouse-profile`), **Change Password** (`warehouse-change-password`), **Clear Cache** (`/warehouse/clear-cache`), **Logout** (`/warehouse/logout`).

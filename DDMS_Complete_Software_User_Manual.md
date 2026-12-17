# Desai Distribution Management System (DDMS)
## Complete Software User Manual (Version 1.0)
**Prepared For:** Desai Distribution Management  
**Prepared By:** RE infotech® (`updates@re-infotech.com` | `+91 8981365361` | https://re-infotech.com/)

---

## Table of Contents
- [1. Introduction](#1-introduction)
- [2. Login & Logout Instructions](#2-login-logout-instructions)
- [3. Super Admin Panel – Complete User Guide](#3-super-admin-panel-complete-user-guide)
- [4. Manufacturer Panel – Complete User Guide](#4-manufacturer-panel-complete-user-guide)
- [5. Warehouse Panel – Complete User Guide](#5-warehouse-panel-complete-user-guide)
- [6. Additional Documentation](#6-additional-documentation)
- [7. Screenshot Checklist](#7-screenshot-checklist)

---

## 1. Introduction

### 1.1 What is DDMS?

The Desai Distribution Management System (DDMS) is a web-based enterprise distribution and field operations platform designed to manage manufacturing stock, regional warehouse inventory, driver dispatches, retail shop deliveries, fleet expenses, and daily sales reporting in one centralized system.

### 1.2 Why is This Software Used?

Distribution businesses manage fast-moving products across factories, warehouses, delivery vans, and retail shops. Manual paper registers often lead to stock mismatches, delayed sales reconciliation, unverified field visits, and untracked vehicle expenses. DDMS replaces manual tracking with structured digital workflows and audit trails.

### 1.3 Main Objectives & Benefits

- Centralize master data management for staff, territories (states, areas, routes), shops, vehicles, and products.
- Track factory production stock, dispatches to regional warehouses, and stock movement logs.
- Manage daily warehouse-to-driver stock assignments in both cases and loose bottles, including overnight carry-forward stock.
- Reconcile daily driver sales, returns, and carry-forward quantities accurately.
- Monitor vehicle fuel refills, daily road expenses, and repair costs with uploaded receipt proofs.
- Provide Management Information System (MIS) reports covering invoices, attendance, route logs, and shop deliveries.

### 1.4 Overview of Role-Based Access

DDMS separates operational responsibilities into three dedicated web portals, accessible from the main landing page:

- Super Admin Panel (/admin): Full system administration, master data setup, territory and user management, consolidated fleet expense reports, and MIS surveillance reports.
- Manufacturer Panel (/manufacture): Factory product management, factory stock control, quick stock additions, dispatches to warehouses, warehouse stock monitoring, and stock movement logs.
- Warehouse Panel (/warehouse): Depot-level product and stock viewing, driver stock assignment, driver/product daily sales reconciliation, return recording, warehouse invoicing, and vehicle fleet expense logging.

**Figure 1.1 – DDMS Portal Selection Landing Page (Desktop View)**

![Figure 1.1 - DDMS Portal Selection Landing Page (Desktop View)](screenshots/00_Public_Landing/01_landing_desktop.png)

**Highlighted Elements:**
- 1. Desai Brand Header: Displays the official Desai logo and portal welcome title.
- 2. Admin Card: Redirects to the Super Admin login page (/admin/login).
- 3. Warehouse Card: Redirects to the Warehouse login page (/warehouse/login).
- 4. Manufacturer Card: Redirects to the Manufacturer login page (/manufacture/login).
- 5. Driver / Sales Executive Card: Dedicated card for field staff mobile app access.

**Explanation:** This is the entry screen of the Desai Distribution Management System. Authorized users select their assigned role card to proceed to their respective login portal.

**Figure 1.2 – DDMS Portal Selection Landing Page (Mobile Responsive View)**

![Figure 1.2 - DDMS Portal Selection Landing Page (Mobile Responsive View)](screenshots/00_Public_Landing/02_landing_mobile.png)

**Highlighted Elements:**
- 1. Responsive Header: Scales logo and title cleanly for small screens.
- 2. Stacked Portal Cards: Displays each role card in a full-width, touch-friendly vertical layout.

**Explanation:** On smartphones and tablets, the landing page automatically stacks all portal cards vertically with scrollable spacing so every option remains easy to tap.

## 2. Login & Logout Instructions

### 2.1 Role Login URLs

| Panel Role | Login URL | Required Credentials |
| :--- | :--- | :--- |
| Super Admin Panel | /admin/login | Authorized Email Address and Password |
| Manufacturer Panel | /manufacture/login | Authorized Email Address and Password |
| Warehouse Panel | /warehouse/login | Authorized Email Address and Password |

> **Important:** Important: Obtain your login email and password from your system administrator. Do not share your credentials with unauthorized personnel.

### 2.2 Step-by-Step Login Procedure

1. Open your web browser and navigate to the DDMS landing page, or enter your panel's direct login URL (/admin/login, /manufacture/login, or /warehouse/login).
2. Enter your registered Email Address in the Email field.
3. Enter your Password in the Password field.
4. Click the Login / Sign In button.
5. Upon successful authentication, the system redirects you directly to your role's Dashboard.

### 2.3 Logout Procedure

1. Click your profile avatar or account menu in the top-right corner of the top navigation bar.
2. Select Logout from the dropdown menu to safely end your session and return to the login screen.

**Figure 2.1 – Super Admin Login Page**

![Figure 2.1 - Super Admin Login Page](screenshots/01_Admin/01_Login/01_admin_login.png)

**Highlighted Elements:**
- 1. Email Input Field: Enter your authorized Super Admin email address.
- 2. Password Input Field: Enter your account password.
- 3. Login Button: Submits credentials to access the Super Admin Dashboard.

**Explanation:** This page allows the Super Admin to access the administration panel using authorized login credentials.

**Figure 2.2 – Manufacturer Login Page**

![Figure 2.2 - Manufacturer Login Page](screenshots/02_Manufacturer/01_Login/01_manufacture_login.png)

**Highlighted Elements:**
- 1. Email & Password Fields: Enter authorized Manufacturer account credentials.
- 2. Login Button: Authenticates and opens the Manufacturer Dashboard.

**Explanation:** Factory and plant managers use this screen to sign into the Manufacturer Panel.

**Figure 2.3 – Warehouse Login Page**

![Figure 2.3 - Warehouse Login Page](screenshots/03_Warehouse/01_Login/01_warehouse_login.png)

**Highlighted Elements:**
- 1. Email & Password Fields: Enter authorized Warehouse manager credentials.
- 2. Login Button: Authenticates and opens the Warehouse Dashboard.

**Explanation:** Regional warehouse and depot managers sign in here to manage local stock, driver dispatches, sales, and fleet logs.

## 3. Super Admin Panel – Complete User Guide

### 3.1 Dashboard

**Module Overview:** The Super Admin Dashboard is the central command screen displayed immediately after logging into /admin/login.

**Purpose:** Provides a quick visual summary of organization-wide operations, staff counts, and activity metrics.

**Available Features:**
- Summary KPI cards for key system entities.
- Left sidebar navigation with expandable submenus.
- Top bar with quick profile, cache clear, and logout options.

**Step-by-Step Instructions:**
1. Log in at /admin/login to open /admin/dashboard automatically.
2. Review the summary cards on the main canvas.
3. Use the left Navigation sidebar to open any management or reporting module.

**Expected Result:** The dashboard loads with up-to-date counts and clean navigation access to all Super Admin modules.

> **Important Note:** Click the Dashboard menu item at any time to return to this overview screen.

**Figure 3.1 – Super Admin Dashboard**

![Figure 3.1 - Super Admin Dashboard](screenshots/01_Admin/02_Dashboard/01_dashboard.png)

**Highlighted Elements:**
- 1. Left Navigation Sidebar: Lists all 10 Super Admin modules and expandable submenus.
- 2. Top Bar: Contains sidebar toggle, profile menu, and system controls.
- 3. Dashboard Content Area: Displays summary cards and operational overview.

**Explanation:** The dashboard provides an overview of the system's operational information and serves as the starting point for all administrative tasks.

### 3.2 Staff Management – Drivers

**Module Overview:** Located under Staff Management > Drivers (/admin/drivers). Manages all delivery drivers across the distribution network.

**Purpose:** Allows administrators to onboard drivers, edit profiles, assign territories/routes and warehouses, and monitor monthly attendance and route logs.

**Available Features:**
- Searchable and paginated Drivers DataTable.
- Add New Driver (/admin/driver-create) and Edit Driver (/admin/driver-edit/{id}).
- Status toggle switch (Active/Inactive) and Delete option.
- Assign Location & Road Arrangement (/admin/driver-assign-location/{id}).
- Assign Warehouse (/admin/driver-warehouse/{id}).
- View Monthly Attendance (/admin/user-monthly-attendance/{id}) and Monthly Route Logs (/admin/driver-monthly-route-log/{id}).

**Step-by-Step Instructions:**
1. Navigate to Staff Management > Drivers in the sidebar.
2. To Add: Click the Add Driver button, fill in name, email, phone, password, and details, then click Submit.
3. To Search/Filter: Type a driver's name, email, or phone in the DataTable Search box.
4. To Edit: Click the Edit button next to a driver, update details, and save.
5. To Change Status: Click the Status toggle/badge to activate or deactivate the driver.
6. To Assign Location or Warehouse: Click the respective action icon in the driver's row to assign areas, arrange road order, or link a warehouse.
7. To Delete: Click the Delete icon and confirm in the confirmation popup.

**Expected Result:** New or updated driver records appear immediately in the Drivers list and become available for warehouse and route assignments.

> **Important Note:** Deactivating a driver prevents unauthorized app access while preserving historical delivery records.

**Figure 3.2 – Drivers List Page**

![Figure 3.2 - Drivers List Page](screenshots/01_Admin/03_Staff_Management/01_drivers_list.png)

**Highlighted Elements:**
- 1. Add Driver Button: Opens the driver creation form.
- 2. Search & Pagination Controls: Filter driver records.
- 3. Action Buttons: Edit, Assign Location, Assign Warehouse, Attendance, Route Log, Status, Delete.

**Explanation:** Displays all registered drivers in a searchable table.

**Figure 3.3 – Add Driver Form**

![Figure 3.3 - Add Driver Form](screenshots/01_Admin/03_Staff_Management/02_driver_create.png)

**Highlighted Elements:**
- 1. Driver Details Inputs: Name, contact, credentials, and profile fields.
- 2. Submit Button: Saves the new driver.

**Explanation:** Used to register a new delivery driver into the system.

**Figure 3.4 – Edit Driver Form**

![Figure 3.4 - Edit Driver Form](screenshots/01_Admin/03_Staff_Management/03_driver_edit.png)

**Highlighted Elements:**
- 1. Pre-filled Driver Fields: Modify contact or account information.
- 2. Update Button: Saves changes.

**Explanation:** Allows updating an existing driver's details.

**Figure 3.5 – Driver Assign Location & Route Arrangement**

![Figure 3.5 - Driver Assign Location & Route Arrangement](screenshots/01_Admin/03_Staff_Management/04_driver_assign_location.png)

**Highlighted Elements:**
- 1. Area Dropdown: Select the operational area assigned to the driver.
- 2. Road / Route Arrangement List: Arrange delivery road sequence for the driver.
- 3. Save / Update Button: Saves the assigned location and route order.

**Explanation:** Allows the Super Admin to assign an area and arrange delivery roads for a driver.

**Figure 3.6 – Driver Warehouse Assignment**

![Figure 3.6 - Driver Warehouse Assignment](screenshots/01_Admin/03_Staff_Management/05_driver_warehouse.png)

**Highlighted Elements:**
- 1. Warehouse Dropdown: Select the regional warehouse that manages this driver.
- 2. Submit / Update Button: Links the driver to the chosen warehouse.

**Explanation:** Links the driver to a specific warehouse so the warehouse manager can assign daily stock and track sales.

### 3.3 Staff Management – Sales Executives

**Module Overview:** Located under Staff Management > Sales Executives (/admin/sales-executives). Manages field sales representatives.

**Purpose:** Enables onboarding and territory assignment for sales executives who visit retail shops and onboard new customers.

**Available Features:**
- DataTable listing all Sales Executives.
- Create (/admin/sales-executive-create) and Edit (/admin/sales-executive-edit/{id}).
- Status toggle and Delete actions.
- Assign Location (/admin/sales-executive-assign-location/{id}) and view Area Log (/admin/sales-executive-area-log/{id}).

**Step-by-Step Instructions:**
1. Open Staff Management > Sales Executives from the sidebar.
2. Click Add Sales Executive to register a new representative, fill in required fields, and submit.
3. Use the Search box to locate a specific executive.
4. Click Edit, Status, Assign Location, Area Log, or Delete in the Actions column as needed.

**Expected Result:** Sales Executive accounts are created, updated, or assigned to territories immediately.

> **Important Note:** Assigning areas ensures sales executives see the correct market territories in their mobile app.

**Figure 3.7 – Sales Executives List Page**

![Figure 3.7 - Sales Executives List Page](screenshots/01_Admin/03_Staff_Management/08_sales_executives_list.png)

**Highlighted Elements:**
- 1. Add Button: Opens creation form.
- 2. DataTable & Actions: Manage executive records and location assignments.

**Explanation:** Lists all Sales Executives with quick action controls.

**Figure 3.8 – Add Sales Executive Form**

![Figure 3.8 - Add Sales Executive Form](screenshots/01_Admin/03_Staff_Management/09_sales_executive_create.png)

**Highlighted Elements:**
- 1. Form Fields: Enter executive profile and login details.
- 2. Submit Button: Creates the account.

**Explanation:** Form to create a new Sales Executive.

**Figure 3.9 – Edit Sales Executive Form**

![Figure 3.9 - Edit Sales Executive Form](screenshots/01_Admin/03_Staff_Management/10_sales_executive_edit.png)

**Highlighted Elements:**
- 1. Editable Fields: Update profile or credentials.
- 2. Update Button: Applies changes.

**Explanation:** Form to modify an existing Sales Executive.

### 3.4 Staff Management – Warehouse

**Module Overview:** Located under Staff Management > Warehouse (/admin/warehouses). Manages regional warehouse/depot accounts.

**Purpose:** Creates and maintains login accounts and details for regional distribution warehouses.

**Available Features:**
- Warehouse listing DataTable.
- Create Warehouse (/admin/warehouse-create) and Edit Warehouse (/admin/warehouse-edit/{id}).
- Active/Inactive status control and Delete action.

**Step-by-Step Instructions:**
1. Open Staff Management > Warehouse.
2. Click Add Warehouse, enter warehouse name, email, phone, address, and password, then submit.
3. Use Edit to update warehouse information or Status to enable/disable portal access.

**Expected Result:** The warehouse account can immediately log into /warehouse/login and receive driver assignments and stock dispatches.

> **Important Note:** Drivers must be linked to a warehouse before warehouse managers can assign stock to them.

**Figure 3.10 – Warehouses List Page**

![Figure 3.10 - Warehouses List Page](screenshots/01_Admin/03_Staff_Management/13_warehouses_list.png)

**Highlighted Elements:**
- 1. Add Warehouse Button: Opens creation form.
- 2. Warehouse Table: Lists all depots with Edit, Status, and Delete actions.

**Explanation:** Displays all configured regional warehouses.

**Figure 3.11 – Create Warehouse Form**

![Figure 3.11 - Create Warehouse Form](screenshots/01_Admin/03_Staff_Management/14_warehouse_create.png)

**Highlighted Elements:**
- 1. Warehouse Inputs: Name, contact, and login credentials.
- 2. Submit Button: Saves the warehouse.

**Explanation:** Used to register a new regional warehouse.

**Figure 3.12 – Edit Warehouse Form**

![Figure 3.12 - Edit Warehouse Form](screenshots/01_Admin/03_Staff_Management/15_warehouse_edit.png)

**Highlighted Elements:**
- 1. Update Fields: Modify warehouse profile.
- 2. Update Button: Saves changes.

**Explanation:** Used to update existing warehouse details.

### 3.5 State Management

**Module Overview:** Located at State Management (/admin/states). Defines the top-level geographic states.

**Purpose:** Establishes the state hierarchy used by Areas, Routes, and Customers.

**Available Features:**
- State list DataTable
- Add State (/admin/state-add)
- Edit State (/admin/state-edit/{id})
- Status toggle & Delete

**Step-by-Step Instructions:**
1. Click State Management in the sidebar.
2. Click Add State, enter the state name, and save.
3. Use Search to find a state, Edit to rename it, Status switch to toggle availability, or Delete to remove unused states.

**Expected Result:** States are saved and appear in Area and Customer dropdowns.

> **Important Note:** Deactivate a state instead of deleting if areas or shops are already linked to it.

**Figure 3.13 – State Management List**

![Figure 3.13 - State Management List](screenshots/01_Admin/04_State_Management/01_states_list.png)

**Highlighted Elements:**
- 1. Add Button: Opens Add State form.
- 2. State Table: Shows state name, status, and actions.

**Explanation:** Lists all operational states.

**Figure 3.14 – Add State Form**

![Figure 3.14 - Add State Form](screenshots/01_Admin/04_State_Management/02_state_add.png)

**Highlighted Elements:**
- 1. State Name Field & Submit Button.

**Explanation:** Used to add a new state.

**Figure 3.15 – Edit State Form**

![Figure 3.15 - Edit State Form](screenshots/01_Admin/04_State_Management/03_state_edit.png)

**Highlighted Elements:**
- 1. State Name Field & Update Button.

**Explanation:** Used to edit an existing state.

### 3.6 Area Management

**Module Overview:** Located at Area Management (/admin/areas). Manages market areas and zones within states.

**Purpose:** Groups delivery routes and retail shops into manageable geographic zones.

**Available Features:**
- Areas DataTable
- Add Area (/admin/area-add)
- Edit Area (/admin/area-edit/{id})
- Status toggle & Delete

**Step-by-Step Instructions:**
1. Click Area Management in the sidebar.
2. Click Add Area, select the parent State, enter the Area name, and submit.
3. Use Edit, Status, or Delete controls in the table row as required.

**Expected Result:** Areas are linked to their parent state and available when creating routes or assigning staff territories.

> **Important Note:** Ensure the parent State is active before creating an Area.

**Figure 3.16 – Area Management List**

![Figure 3.16 - Area Management List](screenshots/01_Admin/05_Area_Management/01_areas_list.png)

**Highlighted Elements:**
- 1. Add Area Button.
- 2. Area DataTable with Status and Action buttons.

**Explanation:** Displays all operational areas.

**Figure 3.17 – Add Area Form**

![Figure 3.17 - Add Area Form](screenshots/01_Admin/05_Area_Management/02_area_add.png)

**Highlighted Elements:**
- 1. State Selector & Area Name Field.

**Explanation:** Used to create a new area.

**Figure 3.18 – Edit Area Form**

![Figure 3.18 - Edit Area Form](screenshots/01_Admin/05_Area_Management/03_area_edit.png)

**Highlighted Elements:**
- 1. Edit Area Fields & Update Button.

**Explanation:** Used to modify an existing area.

### 3.7 Route Management

**Module Overview:** Located at Route Management (/admin/roads). Manages individual delivery roads/beats under each Area.

**Purpose:** Defines exact delivery routes that drivers follow and to which retail shops belong.

**Available Features:**
- Routes DataTable
- Add Route (/admin/road-add)
- Edit Route (/admin/road-edit/{id})
- Status toggle & Delete

**Step-by-Step Instructions:**
1. Click Route Management in the sidebar.
2. Click Add Route, choose State/Area, enter the Route/Road name, and submit.
3. Edit, toggle status, or delete routes from the list view.

**Expected Result:** Routes appear in Driver Location Assignment and Customer/Shop registration forms.

> **Important Note:** Well-structured routes help drivers follow optimized daily delivery sequences.

**Figure 3.19 – Route Management List**

![Figure 3.19 - Route Management List](screenshots/01_Admin/06_Route_Management/01_roads_list.png)

**Highlighted Elements:**
- 1. Add Route Button.
- 2. Route Table with Status and Actions.

**Explanation:** Lists all delivery roads/routes.

**Figure 3.20 – Add Route Form**

![Figure 3.20 - Add Route Form](screenshots/01_Admin/06_Route_Management/02_road_add.png)

**Highlighted Elements:**
- 1. Area Selection & Route Name Input.

**Explanation:** Used to add a new delivery route.

**Figure 3.21 – Edit Route Form**

![Figure 3.21 - Edit Route Form](screenshots/01_Admin/06_Route_Management/03_road_edit.png)

**Highlighted Elements:**
- 1. Route Update Form.

**Explanation:** Used to update an existing route.

### 3.8 Customers / Shops

**Module Overview:** Located at Customers / Shops (/admin/customer-list). Central directory of all retail customers and shops.

**Purpose:** Maintains shop contact information, address, GST/business details, and territory mapping (Area/Route).

**Available Features:**
- Customers/Shops DataTable
- Add Customer (/admin/customer-add)
- Edit Customer (/admin/customer-edit/{id})
- Status toggle & Delete

**Step-by-Step Instructions:**
1. Open Customers / Shops from the sidebar.
2. Click Add Customer, fill in shop name, owner, mobile, address, and select State/Area/Route, then submit.
3. Use Search to find shops by name or phone, or click Edit/Status/Delete in the Actions column.

**Expected Result:** Registered shops become visible to assigned Drivers and Sales Executives for visits, deliveries, and invoicing.

> **Important Note:** Verify the assigned Route so the correct delivery driver sees the shop.

**Figure 3.22 – Customers / Shops List**

![Figure 3.22 - Customers / Shops List](screenshots/01_Admin/07_Customers_Shops/01_customers_list.png)

**Highlighted Elements:**
- 1. Add Customer Button.
- 2. Searchable Shops Table.

**Explanation:** Displays all registered retail shops.

**Figure 3.23 – Add Customer Form**

![Figure 3.23 - Add Customer Form](screenshots/01_Admin/07_Customers_Shops/02_customer_add.png)

**Highlighted Elements:**
- 1. Shop Information & Territory Fields.

**Explanation:** Form to onboard a new retail shop.

**Figure 3.24 – Edit Customer Form**

![Figure 3.24 - Edit Customer Form](screenshots/01_Admin/07_Customers_Shops/03_customer_edit.png)

**Highlighted Elements:**
- 1. Editable Shop Details & Update Button.

**Explanation:** Form to update an existing shop's details.

### 3.9 Vehicle Management

**Module Overview:** Located at Vehicle Management (/admin/vehicles). Manages the delivery vehicle fleet.

**Purpose:** Registers delivery vans/trucks and links them to drivers for fleet expense and repair tracking.

**Available Features:**
- Vehicles DataTable
- Add Vehicle (/admin/vehicle-add)
- Edit Vehicle (/admin/vehicle-edit/{id})
- Status toggle & Delete

**Step-by-Step Instructions:**
1. Open Vehicle Management in the sidebar.
2. Click Add Vehicle, enter vehicle number, model/type, assigned driver, and submit.
3. Use Edit, Status, or Delete controls to maintain accurate fleet records.

**Expected Result:** Active vehicles are available in Warehouse Fleet & Expenses forms and auto-lock when selecting a driver.

> **Important Note:** Ensure each active delivery driver is mapped to their primary vehicle.

**Figure 3.25 – Vehicles List Page**

![Figure 3.25 - Vehicles List Page](screenshots/01_Admin/08_Vehicle_Management/01_vehicles_list.png)

**Highlighted Elements:**
- 1. Add Vehicle Button.
- 2. Vehicle List Table.

**Explanation:** Lists all registered delivery vehicles.

**Figure 3.26 – Add Vehicle Form**

![Figure 3.26 - Add Vehicle Form](screenshots/01_Admin/08_Vehicle_Management/02_vehicle_add.png)

**Highlighted Elements:**
- 1. Vehicle Number, Model, and Driver Assignment Fields.

**Explanation:** Used to register a new vehicle.

**Figure 3.27 – Edit Vehicle Form**

![Figure 3.27 - Edit Vehicle Form](screenshots/01_Admin/08_Vehicle_Management/03_vehicle_edit.png)

**Highlighted Elements:**
- 1. Editable Vehicle Fields & Update Button.

**Explanation:** Used to update vehicle information.

### 3.10 Fleet & Expenses (Admin View-Only Reports)

**Module Overview:** Located under Fleet & Expenses with three submenus: Fuel Reports (/admin/fleet/fuel-reports), Daily Expense Reports (/admin/fleet/daily-expenses), and Repair & Service Reports (/admin/fleet/repair-reports).

**Purpose:** Provides Super Admins with consolidated, read-only visibility into all warehouse fleet costs, odometer logs, and uploaded receipt proofs.

**Available Features:**
- Warehouse, Driver, Vehicle, and Date Range filters (selecting a Warehouse automatically filters the Driver dropdown to that warehouse's drivers).
- Fuel Reports: Odometer readings, fuel liters, rate, total cost, station name, and receipt modal.
- Daily Expense Reports: Expense category, amount, remarks, and voucher modal.
- Repair & Service Reports: Workshop name, repair category, parts replaced, bill amount, and invoice modal.
- Image Preview Modal (#imageModal) for viewing uploaded receipts/bills.

**Step-by-Step Instructions:**
1. Expand Fleet & Expenses in the sidebar and choose Fuel Reports, Daily Expense Reports, or Repair & Service Reports.
2. Select a Warehouse to auto-filter the Driver dropdown, optionally select a Driver, Vehicle, or Date Range, and apply filters.
3. Click the Receipt / View Image button on any row to open the Image Preview Modal (#imageModal).

**Expected Result:** Filtered fleet expense records and summary totals appear in the table, and clicking a receipt button opens the full image popup.

> **Important Note:** Super Admin fleet reports are view-only; adding, editing, or deleting entries is performed in the Warehouse Panel.

**Figure 3.28 – Admin Fuel Reports Page**

![Figure 3.28 - Admin Fuel Reports Page](screenshots/01_Admin/09_Fleet_and_Expenses/01_fuel_reports.png)

**Highlighted Elements:**
- 1. Filter Section (Warehouse -> Driver auto-filter, Vehicle, Date).
- 2. Fuel Logs Table & View Receipt Button.

**Explanation:** Displays consolidated fuel refill logs across warehouses.

**Figure 3.29 – Admin Fuel Receipt Modal (#imageModal)**

![Figure 3.29 - Admin Fuel Receipt Modal (#imageModal)](screenshots/01_Admin/09_Fleet_and_Expenses/01_fuel_reports_modal_imageModal.png)

**Highlighted Elements:**
- 1. Modal Image Viewer showing uploaded fuel slip.
- 2. Close Button.

**Explanation:** Popup displaying the uploaded fuel receipt image.

**Figure 3.30 – Admin Daily Expense Reports Page**

![Figure 3.30 - Admin Daily Expense Reports Page](screenshots/01_Admin/09_Fleet_and_Expenses/02_daily_expenses.png)

**Highlighted Elements:**
- 1. Filter Bar.
- 2. Daily Expenses Table.

**Explanation:** Displays consolidated daily road expenses across warehouses.

**Figure 3.31 – Admin Daily Expense Voucher Modal (#imageModal)**

![Figure 3.31 - Admin Daily Expense Voucher Modal (#imageModal)](screenshots/01_Admin/09_Fleet_and_Expenses/02_daily_expenses_modal_imageModal.png)

**Highlighted Elements:**
- 1. Uploaded Expense Voucher Preview.

**Explanation:** Popup displaying the uploaded daily expense voucher.

**Figure 3.32 – Admin Repair & Service Reports Page**

![Figure 3.32 - Admin Repair & Service Reports Page](screenshots/01_Admin/09_Fleet_and_Expenses/03_repair_reports.png)

**Highlighted Elements:**
- 1. Filter Bar.
- 2. Repair & Service Table.

**Explanation:** Displays consolidated vehicle repair and service records.

**Figure 3.33 – Admin Repair Bill Modal (#imageModal)**

![Figure 3.33 - Admin Repair Bill Modal (#imageModal)](screenshots/01_Admin/09_Fleet_and_Expenses/03_repair_reports_modal_imageModal.png)

**Highlighted Elements:**
- 1. Uploaded Garage Bill Preview.

**Explanation:** Popup displaying the uploaded repair invoice.

### 3.11 Product Management

**Module Overview:** Located at Product Management (/admin/products). Manages the master product catalog.

**Purpose:** Defines products, packaging units (bottles per case), pricing, and tax/HSN details used across Manufacturer, Warehouse, and Mobile App billing.

**Available Features:**
- Products DataTable
- Create Product (/admin/product-create)
- Edit Product (/admin/product-edit/{id})
- Status toggle & Delete

**Step-by-Step Instructions:**
1. Click Product Management in the sidebar.
2. Click Add Product, fill in product name, per-case quantity, bottle/case pricing, HSN/GST details, and submit.
3. Use Edit, Status, or Delete actions to maintain the catalog.

**Expected Result:** Active products immediately appear in Manufacturer stock, Warehouse stock/invoices, and Driver assignments.

> **Important Note:** Double-check Per Case Quantity (BPC) because all case-to-bottle conversions depend on it.

**Figure 3.34 – Admin Product List**

![Figure 3.34 - Admin Product List](screenshots/01_Admin/10_Product_Management/01_products_list.png)

**Highlighted Elements:**
- 1. Add Product Button.
- 2. Product Catalog Table.

**Explanation:** Displays all master products with pricing and status.

**Figure 3.35 – Add Product Form**

![Figure 3.35 - Add Product Form](screenshots/01_Admin/10_Product_Management/02_product_create.png)

**Highlighted Elements:**
- 1. Product Specifications, BPC, Pricing, and Submit Button.

**Explanation:** Form to create a new product.

**Figure 3.36 – Edit Product Form**

![Figure 3.36 - Edit Product Form](screenshots/01_Admin/10_Product_Management/03_product_edit.png)

**Highlighted Elements:**
- 1. Editable Product Fields & Update Button.

**Explanation:** Form to update an existing product.

### 3.12 MIS & Reports

**Module Overview:** Located under MIS & Reports with 7 submenus: Daily sales, Driver Attendance, Driver Route Logs, Sales Executive Attendance, Sales Executive Area Logs, Shop Delivery History, and Sales Visit History.

**Purpose:** Centralized audit and surveillance suite for reviewing field sales invoices, staff attendance, route execution, and shop-level delivery/visit proofs.

**Available Features:**
- Daily sales (/admin/invoice-list): Master invoice ledger with PDF download (/admin/invoice).
- Driver Attendance (/admin/driver-attendance): Daily driver check-in/out records.
- Driver Route Logs (/admin/driver-route-logs): Daily route execution logs.
- Sales Executive Attendance (/admin/sales-executive-attendance): Daily executive check-in records.
- Sales Executive Area Logs (/admin/sales-executive-area-logs-list): Field area coverage logs.
- Shop Delivery History (/admin/shop-delivery-history): Shop-level delivery audit.
- Sales Visit History (/admin/sales-visit-history): Shop visit audit and remarks.

**Step-by-Step Instructions:**
1. Expand MIS & Reports in the sidebar and click the desired report submenu.
2. Use the Date/Staff filters and DataTable Search box to locate specific records.
3. On Daily sales, click the Invoice/Download action to download the PDF invoice.

**Expected Result:** Filtered report tables load accurately with export/print or PDF actions where supported.

> **Important Note:** All MIS reports are audit logs generated from live warehouse and mobile app operations.

**Figure 3.37 – Daily Sales (Invoices) Report**

![Figure 3.37 - Daily Sales (Invoices) Report](screenshots/01_Admin/11_MIS_and_Reports/01_daily_sales_invoices.png)

**Highlighted Elements:**
- 1. Date Filter & Search Box.
- 2. Invoice List & PDF Action.

**Explanation:** Lists all daily field invoices.

**Figure 3.38 – Driver Attendance Report**

![Figure 3.38 - Driver Attendance Report](screenshots/01_Admin/11_MIS_and_Reports/02_driver_attendance.png)

**Highlighted Elements:**
- 1. Attendance Records Table.

**Explanation:** Shows driver punch-in and punch-out logs.

**Figure 3.39 – Driver Route Logs**

![Figure 3.39 - Driver Route Logs](screenshots/01_Admin/11_MIS_and_Reports/03_driver_route_logs.png)

**Highlighted Elements:**
- 1. Route Execution Table.

**Explanation:** Tracks daily route logs for drivers.

**Figure 3.40 – Sales Executive Attendance**

![Figure 3.40 - Sales Executive Attendance](screenshots/01_Admin/11_MIS_and_Reports/04_sales_executive_attendance.png)

**Highlighted Elements:**
- 1. Executive Attendance Table.

**Explanation:** Displays sales executive attendance records.

**Figure 3.41 – Sales Executive Area Logs**

![Figure 3.41 - Sales Executive Area Logs](screenshots/01_Admin/11_MIS_and_Reports/05_sales_executive_area_logs.png)

**Highlighted Elements:**
- 1. Filter & Search Controls: Filter area visit logs by executive or date.
- 2. Area Logs Table: Displays recorded field area visits.

**Explanation:** Displays field area coverage logs recorded by Sales Executives.

**Figure 3.42 – Shop Delivery History**

![Figure 3.42 - Shop Delivery History](screenshots/01_Admin/11_MIS_and_Reports/06_shop_delivery_history.png)

**Highlighted Elements:**
- 1. Delivery History Table.

**Explanation:** Audits shop deliveries and delivery status.

**Figure 3.43 – Sales Visit History**

![Figure 3.43 - Sales Visit History](screenshots/01_Admin/11_MIS_and_Reports/07_sales_visit_history.png)

**Highlighted Elements:**
- 1. Sales Visit Table.

**Explanation:** Displays retail shop visit records and remarks.

### 3.13 Profile & Account Settings

**Module Overview:** Accessible from the top-right user menu: Profile (/admin/admin-profile), Settings (/admin/settings), Clear Cache (/admin/clear-cache), and Logout.

**Purpose:** Allows the Super Admin to update account details, change password, configure system settings, and clear application cache.

**Available Features:**
- Update Profile & Password
- Global Application Settings
- One-click Clear Cache

**Step-by-Step Instructions:**
1. Click your profile icon in the top-right corner.
2. Select Profile to update your name/email or submit the Change Password form.
3. Select Settings to update system-wide configuration and click Save.

**Expected Result:** Profile, password, or system settings are updated immediately.

> **Important Note:** Always use a strong password and log out when finished on shared computers.

**Figure 3.44 – Super Admin Profile Page**

![Figure 3.44 - Super Admin Profile Page](screenshots/01_Admin/02_Dashboard/02_profile.png)

**Highlighted Elements:**
- 1. Profile Details Form.
- 2. Change Password Section.

**Explanation:** Allows updating Super Admin profile and password.

**Figure 3.45 – Super Admin Settings Page**

![Figure 3.45 - Super Admin Settings Page](screenshots/01_Admin/02_Dashboard/03_settings.png)

**Highlighted Elements:**
- 1. System Configuration Form & Save Button.

**Explanation:** Global system settings screen.

## 4. Manufacturer Panel – Complete User Guide

### 4.1 Dashboard

**Module Overview:** The Manufacturer Dashboard (/manufacture/dashboard) is the home screen for plant and manufacturing managers.

**Purpose:** Provides an immediate overview of manufactured products and factory stock status.

**Available Features:**
- Plant KPI summary cards
- Left sidebar navigation (Dashboard, Product Management, Stock Management)

**Step-by-Step Instructions:**
1. Log in at /manufacture/login.
2. Review the Dashboard cards and select Product Management or Stock Management from the sidebar.

**Expected Result:** Displays the Manufacturer Dashboard with active plant navigation.

> **Important Note:** Use the sidebar to switch between factory stock and warehouse stock views.

**Figure 4.1 – Manufacturer Dashboard**

![Figure 4.1 - Manufacturer Dashboard](screenshots/02_Manufacturer/02_Dashboard/01_dashboard.png)

**Highlighted Elements:**
- 1. Manufacturer Sidebar Menu.
- 2. Plant Overview Area.

**Explanation:** Main landing screen after Manufacturer login.

### 4.2 Product Management

**Module Overview:** Located at Product Management (/manufacture/products). Manages products from the manufacturing portal.

**Purpose:** Allows plant teams to view, create, edit, and remove manufactured product entries.

**Available Features:**
- Products DataTable
- Create Product (/manufacture/product-create)
- Edit Product (/manufacture/product-edit/{id})
- Delete Product

**Step-by-Step Instructions:**
1. Click Product Management in the sidebar.
2. Click Add Product, enter product details and packaging quantities, and submit.
3. Click Edit to modify an existing product or Delete to remove it.

**Expected Result:** Products are updated in the catalog and available for factory stock logging.

> **Important Note:** Verify packaging quantities before logging factory production stock.

**Figure 4.2 – Manufacturer Products List**

![Figure 4.2 - Manufacturer Products List](screenshots/02_Manufacturer/03_Product_Management/01_products_list.png)

**Highlighted Elements:**
- 1. Add Product Button.
- 2. Products Table.

**Explanation:** Lists all products managed in the Manufacturer Panel.

**Figure 4.3 – Manufacturer Create Product**

![Figure 4.3 - Manufacturer Create Product](screenshots/02_Manufacturer/03_Product_Management/02_product_create.png)

**Highlighted Elements:**
- 1. Product Creation Form.

**Explanation:** Used to add a new product.

**Figure 4.4 – Manufacturer Edit Product**

![Figure 4.4 - Manufacturer Edit Product](screenshots/02_Manufacturer/03_Product_Management/03_product_edit.png)

**Highlighted Elements:**
- 1. Product Edit Form.

**Explanation:** Used to update product information.

### 4.3 Stock Management – Factory Stock, Quick Add, Edit & Dispatch

**Module Overview:** Located under Stock Management > Factory Stock (/manufacture/stock) and Dispatch / Add Stock (/manufacture/stock-create).

**Purpose:** Tracks finished goods at the factory and dispatches stock to regional warehouses.

**Available Features:**
- Factory Stock table showing available cases and bottles.
- Quick Add Stock Modal (#quickAddStockModal) to rapidly add production output.
- Edit Stock Modal (#editStockModal) to adjust existing stock counts.
- Dispatch / Add Stock page (/manufacture/stock-create) to transfer stock to warehouses.

**Step-by-Step Instructions:**
1. Go to Stock Management > Factory Stock.
2. To quickly add production stock: Click Quick Add Stock to open #quickAddStockModal, select the product, enter cases/bottles, and submit.
3. To adjust stock: Click Edit on a stock row to open #editStockModal, update quantities, and save.
4. To dispatch to a warehouse: Click Add / Dispatch Stock (/manufacture/stock-create), select the target warehouse and product quantities, and submit.

**Expected Result:** Factory stock updates immediately, warehouse stock increases on dispatch, and all changes are recorded in Stock Movement Logs.

> **Important Note:** Every Quick Add, Edit, and Dispatch action creates a permanent audit entry in Stock Movement Logs.

**Figure 4.5 – Factory Stock List**

![Figure 4.5 - Factory Stock List](screenshots/02_Manufacturer/04_Stock_Management/01_factory_stock.png)

**Highlighted Elements:**
- 1. Quick Add / Dispatch Buttons.
- 2. Factory Stock Table.

**Explanation:** Displays live factory stock levels.

**Figure 4.6 – Quick Add Stock Modal (#quickAddStockModal)**

![Figure 4.6 - Quick Add Stock Modal (#quickAddStockModal)](screenshots/02_Manufacturer/04_Stock_Management/01_factory_stock_modal_quickAddStockModal.png)

**Highlighted Elements:**
- 1. Product & Quantity Inputs.
- 2. Save Stock Button.

**Explanation:** Popup modal for quickly adding production stock.

**Figure 4.7 – Edit Stock Modal (#editStockModal)**

![Figure 4.7 - Edit Stock Modal (#editStockModal)](screenshots/02_Manufacturer/04_Stock_Management/01_factory_stock_modal_editStockModal.png)

**Highlighted Elements:**
- 1. Stock Adjustment Inputs.
- 2. Update Button.

**Explanation:** Popup modal for correcting or editing factory stock.

**Figure 4.8 – Dispatch / Add Stock Page**

![Figure 4.8 - Dispatch / Add Stock Page](screenshots/02_Manufacturer/04_Stock_Management/02_stock_create.png)

**Highlighted Elements:**
- 1. Warehouse & Product Dispatch Form.

**Explanation:** Dedicated page to add or dispatch stock to regional warehouses.

### 4.4 Stock Management – Warehouse Stock View & Stock Movement Logs

**Module Overview:** Includes Warehouse Stock View (/manufacture/warehouse-stock) and Stock Movement Logs (/manufacture/stock-logs).

**Purpose:** Allows plant managers to monitor regional depot stock levels and audit every factory stock transaction.

**Available Features:**
- Warehouse Stock View: Live inventory across all regional warehouses.
- Stock Movement Logs: Chronological audit trail of additions, edits, and dispatches.

**Step-by-Step Instructions:**
1. Click Stock Management > Warehouse Stock View to inspect depot stock levels and identify low-stock warehouses.
2. Click Stock Management > Stock Movement Logs to filter and audit historical stock movements.

**Expected Result:** Displays accurate depot stock levels and immutable stock movement history.

> **Important Note:** Use Warehouse Stock View before planning the next truck dispatch.

**Figure 4.9 – Warehouse Stock View**

![Figure 4.9 - Warehouse Stock View](screenshots/02_Manufacturer/04_Stock_Management/03_warehouse_stock_view.png)

**Highlighted Elements:**
- 1. Warehouse Stock DataTable.

**Explanation:** Shows live stock across regional warehouses.

**Figure 4.10 – Stock Movement Logs**

![Figure 4.10 - Stock Movement Logs](screenshots/02_Manufacturer/04_Stock_Management/04_stock_movement_logs.png)

**Highlighted Elements:**
- 1. Movement Audit Table.

**Explanation:** Logs every factory stock addition, edit, and dispatch.

### 4.5 Profile & Account Settings

**Module Overview:** Accessible from the top-right menu: Profile (/manufacture/manufacture-profile), Clear Cache (/manufacture/clear-cache), and Logout.

**Purpose:** Allows Manufacturer users to update their profile details and change their password.

**Available Features:**
- Profile Update Form
- Change Password Form
- Clear Cache & Logout

**Step-by-Step Instructions:**
1. Click the top-right profile icon and select Profile.
2. Update profile fields or change your password and save.

**Expected Result:** Profile information or password updates are saved immediately.

> **Important Note:** Log out after completing plant operations.

**Figure 4.11 – Manufacturer Profile Page**

![Figure 4.11 - Manufacturer Profile Page](screenshots/02_Manufacturer/02_Dashboard/02_profile.png)

**Highlighted Elements:**
- 1. Profile Form & Password Change Section.

**Explanation:** Allows Manufacturer users to manage their account.

## 5. Warehouse Panel – Complete User Guide

### 5.1 Dashboard

**Module Overview:** The Warehouse Dashboard (/warehouse/dashboard) is the primary screen for depot managers.

**Purpose:** Summarizes depot stock, driver dispatches, and daily sales performance.

**Available Features:**
- Warehouse KPI cards
- Sidebar navigation to Products, Stock, Driver Management, Daily Sales, Invoices, and Fleet & Expenses

**Step-by-Step Instructions:**
1. Log in at /warehouse/login.
2. Review dashboard metrics and select the required operational module from the sidebar.

**Expected Result:** Displays live depot metrics and quick access to all warehouse tools.

> **Important Note:** Check Driver Daily Sales at the end of each shift to reconcile driver stock.

**Figure 5.1 – Warehouse Dashboard**

![Figure 5.1 - Warehouse Dashboard](screenshots/03_Warehouse/02_Dashboard/01_dashboard.png)

**Highlighted Elements:**
- 1. Warehouse Navigation Sidebar.
- 2. Depot Overview Cards.

**Explanation:** Main screen displayed after logging into the Warehouse Panel.

### 5.2 Product Management

**Module Overview:** Located at Product Management (/warehouse/products) and Product Details (/warehouse/product-details/{id}).

**Purpose:** Enables warehouse managers to view catalog products and update warehouse-level product details.

**Available Features:**
- Products DataTable
- Product Details / Edit page (/warehouse/product-details/{id})

**Step-by-Step Instructions:**
1. Click Product Management in the sidebar.
2. Search for a product and click the Details/Edit button to view or update its details.

**Expected Result:** Displays product catalog information and saves any allowed updates.

> **Important Note:** Product packaging (bottles per case) determines how cases and loose bottles are calculated.

**Figure 5.2 – Warehouse Product List**

![Figure 5.2 - Warehouse Product List](screenshots/03_Warehouse/03_Product_Management/01_products_list.png)

**Highlighted Elements:**
- 1. Product List DataTable & Action Button.

**Explanation:** Lists products available to the warehouse.

**Figure 5.3 – Warehouse Product Details Page**

![Figure 5.3 - Warehouse Product Details Page](screenshots/03_Warehouse/03_Product_Management/02_product_details.png)

**Highlighted Elements:**
- 1. Product Detail & Update Form.

**Explanation:** Displays and edits product details.

### 5.3 Stock Management

**Module Overview:** Located at Stock Management (/warehouse/stock).

**Purpose:** Shows current physical stock held in the warehouse in both full cases and loose bottles.

**Available Features:**
- Live Warehouse Stock DataTable
- Search and pagination controls

**Step-by-Step Instructions:**
1. Click Stock Management in the sidebar.
2. Review available Cases and Loose Bottles for each product.

**Expected Result:** Displays accurate live depot stock; stock automatically decreases when assigned to drivers and increases when drivers physically return unsold goods or when the manufacturer dispatches stock.

> **Important Note:** Carry-forward stock retained in a driver's van does not deduct warehouse stock twice.

**Figure 5.4 – Warehouse Stock List**

![Figure 5.4 - Warehouse Stock List](screenshots/03_Warehouse/04_Stock_Management/01_stock_list.png)

**Highlighted Elements:**
- 1. Warehouse Stock Table showing Cases and Bottles.

**Explanation:** Displays live depot stock quantities.

### 5.4 Driver Management (Product Assign & Report List)

**Module Overview:** Located under Driver Management with two submenus: Product Assign (/warehouse/driver-product-create) and Report List (/warehouse/driver-management-report).

**Purpose:** Assigns daily product loads to delivery drivers and tracks historical dispatch records.

**Available Features:**
- Driver selection dropdown (strictly filtered to drivers assigned to this warehouse).
- Automatic Carry-Forward Stock lookup when selecting a driver.
- Product selection rows with Case and Loose Bottle quantity inputs.
- Automatic warehouse stock deduction for newly added quantities.
- Report List, Driver Product History (/warehouse/driver-product-list/{id}), and Edit Assignment (/warehouse/driver-product-edit/{id}).

**Step-by-Step Instructions:**
1. Open Driver Management > Product Assign.
2. Select a Driver from the dropdown. Any carry-forward stock from the previous day is automatically loaded.
3. Select each Product and enter the Case quantity and Loose Bottle quantity.
4. Click Submit / Assign to save. The warehouse stock is automatically deducted by the net newly assigned quantity.
5. To review or edit past dispatches, open Driver Management > Report List, view a driver's list, and click Edit.

**Expected Result:** The driver's assigned load is saved for the selected date and immediately reflected in Driver Daily Sales and Warehouse Stock.

> **Important Note:** When a driver already has carry-forward stock on the van, only the net additional difference is deducted from warehouse stock.

**Figure 5.5 – Driver Product Assign Page**

![Figure 5.5 - Driver Product Assign Page](screenshots/03_Warehouse/05_Driver_Management/01_product_assign.png)

**Highlighted Elements:**
- 1. Driver Selector.
- 2. Product, Cases & Loose Bottles Inputs.
- 3. Submit Button.

**Explanation:** Assigns daily product quantities to a delivery driver.

**Figure 5.6 – Driver Management Report List**

![Figure 5.6 - Driver Management Report List](screenshots/03_Warehouse/05_Driver_Management/02_report_list.png)

**Highlighted Elements:**
- 1. Driver Dispatch Summary Table.

**Explanation:** Lists drivers and links to their assignment history.

**Figure 5.7 – Driver Product Assignment History**

![Figure 5.7 - Driver Product Assignment History](screenshots/03_Warehouse/05_Driver_Management/03_driver_product_list.png)

**Highlighted Elements:**
- 1. Assignment Records & Edit Action.

**Explanation:** Shows all assignment batches for a selected driver.

**Figure 5.8 – Edit Driver Product Assignment**

![Figure 5.8 - Edit Driver Product Assignment](screenshots/03_Warehouse/05_Driver_Management/04_driver_product_edit.png)

**Highlighted Elements:**
- 1. Editable Case/Bottle Quantities & Update Button.

**Explanation:** Allows updating an existing driver stock assignment.

### 5.5 Driver Daily Sales

**Module Overview:** Located at Driver Daily Sales (/warehouse/daily-sales-report). Reconciles each driver's daily assigned, carry-forward, returned, and sold stock.

**Purpose:** Provides end-of-day accounting per driver, including product-by-product breakdowns and manual return/carry-forward confirmation.

**Available Features:**
- Top KPI Summary Cards: Overall Total Sales (₹), Total Assigned, Carry Forward, Total Returned, and Total Cases Sold.
- Date Filter (with Today / Yesterday quick buttons) and Driver Filter.
- Driver Summary Table showing Total Assigned, Carry Forward, Total Returned, Total Sold, and Total Sales (₹).
- Product Breakdown Modal (#breakdownModal) showing item-wise quantities and revenue.
- Record / Confirm Return Modal (#returnModal) supporting Carry Forward, Physical Return (restocks warehouse), and Zero-Return (0 cases, 0 bottles) when all stock is sold.

**Step-by-Step Instructions:**
1. Click Driver Daily Sales in the sidebar.
2. Select the Report Date (or click Today / Yesterday) and optionally filter by Driver, then click View Report.
3. Click Breakdown on any driver's row to open #breakdownModal and inspect product-by-product Assigned, Carry Forward, Returned, Sold, and Revenue figures.
4. Click Return on a driver's row to open #returnModal.
5. In #returnModal, enter returned Cases and Bottles for each product. Check Carry Forward (keeps stock on van for next day without updating warehouse stock) OR Return (restocks items back into warehouse inventory).
6. If the driver sold 100% of their assigned stock, leave Cases = 0 and Bottles = 0 and click Save Return. The system records the zero return and automatically calculates Sold = Assigned.

**Expected Result:** Both the outer summary table and the Breakdown Modal display matching Totals for Assigned, Carry Forward, Returned, Sold, and Sales Amount (₹).

> **Important Note:** Saving Return = 0 is required when a driver sells all assigned cases without generating mobile app invoices, so the Sold column updates to match Total Assigned.

**Figure 5.9 – Driver Daily Sales Summary Page**

![Figure 5.9 - Driver Daily Sales Summary Page](screenshots/03_Warehouse/06_Driver_Daily_Sales/01_driver_daily_sales.png)

**Highlighted Elements:**
- 1. Date & Driver Filters.
- 2. Overall KPI Cards.
- 3. Driver Summary Table with Breakdown & Return Buttons.

**Explanation:** Main reconciliation screen for driver-wise daily sales.

**Figure 5.10 – Driver Product Breakdown Modal (#breakdownModal)**

![Figure 5.10 - Driver Product Breakdown Modal (#breakdownModal)](screenshots/03_Warehouse/06_Driver_Daily_Sales/01_driver_daily_sales_modal_breakdownModal.png)

**Highlighted Elements:**
- 1. Product-by-Product Assigned, Carry Forward, Returned, Sold & Revenue.
- 2. Modal Totals Row.

**Explanation:** Shows itemized product quantities for the selected driver and date.

**Figure 5.11 – Record / Confirm Return Modal (#returnModal)**

![Figure 5.11 - Record / Confirm Return Modal (#returnModal)](screenshots/03_Warehouse/06_Driver_Daily_Sales/01_driver_daily_sales_modal_returnModal.png)

**Highlighted Elements:**
- 1. Product Selector & Assigned Badge.
- 2. Cases & Bottles Inputs.
- 3. Carry Forward / Return Checkboxes & Save Button.

**Explanation:** Used to record driver returns, carry-forward stock, or zero-return confirmations.

### 5.6 Product Daily Sales

**Module Overview:** Located at Product Daily Sales (/warehouse/product-daily-sales-report). Displays daily sales performance grouped by product.

**Purpose:** Helps warehouse managers see which products sold fastest, how much was assigned/returned, current warehouse stock, and export reports to CSV.

**Available Features:**
- Product-wise summary of Assigned, Sold, Returned, Revenue, and Current Warehouse Stock.
- Date, Product, and View Mode (Active vs All) filters.
- CSV Export button (/warehouse/product-daily-sales-report-export).
- Driver Breakdown Modal (#driverBreakdownModal) showing which drivers sold each product.

**Step-by-Step Instructions:**
1. Click Product Daily Sales in the sidebar.
2. Select the Report Date and optional Product filter, then view the report.
3. Click the Driver Breakdown button on any product row to open #driverBreakdownModal.
4. Click Export CSV to download the report as a spreadsheet.

**Expected Result:** Displays accurate product-level totals matching Driver Daily Sales, and downloads a clean CSV file on export.

> **Important Note:** Both Driver Daily Sales and Product Daily Sales share the same underlying return and sales rules.

**Figure 5.12 – Product Daily Sales Report Page**

![Figure 5.12 - Product Daily Sales Report Page](screenshots/03_Warehouse/07_Product_Daily_Sales/01_product_daily_sales.png)

**Highlighted Elements:**
- 1. Filter Bar & Export CSV Button.
- 2. Product Sales Table & Driver Breakdown Button.

**Explanation:** Displays product-wise daily assigned, sold, returned, and stock figures.

**Figure 5.13 – Product Driver Breakdown Modal (#driverBreakdownModal)**

![Figure 5.13 - Product Driver Breakdown Modal (#driverBreakdownModal)](screenshots/03_Warehouse/07_Product_Daily_Sales/01_product_daily_sales_modal_driverBreakdownModal.png)

**Highlighted Elements:**
- 1. Driver-by-Driver Quantities & Revenue for Selected Product.

**Explanation:** Shows which drivers handled and sold the selected product.

### 5.7 Invoice Management

**Module Overview:** Located at Invoice Management (/warehouse/invoice) and Create Invoice (/warehouse/invoice-create).

**Purpose:** Allows warehouse managers to view issued invoices and generate new warehouse-level invoices.

**Available Features:**
- Invoices DataTable (/warehouse/get-invoice-datatable)
- Create Invoice page (/warehouse/invoice-create)

**Step-by-Step Instructions:**
1. Click Invoice Management in the sidebar to view existing invoices.
2. Use the Search box to find invoices by number or customer.
3. Click Create Invoice, select customer/products/quantities, and submit to generate a new invoice.

**Expected Result:** New invoices are saved and listed immediately in Invoice Management.

> **Important Note:** Verify customer and product quantities before submitting an invoice.

**Figure 5.14 – Warehouse Invoice List**

![Figure 5.14 - Warehouse Invoice List](screenshots/03_Warehouse/08_Invoice_Management/01_invoice_list.png)

**Highlighted Elements:**
- 1. Create Invoice Button.
- 2. Invoices Table.

**Explanation:** Lists all warehouse invoices.

**Figure 5.15 – Warehouse Create Invoice Page**

![Figure 5.15 - Warehouse Create Invoice Page](screenshots/03_Warehouse/08_Invoice_Management/02_invoice_create.png)

**Highlighted Elements:**
- 1. Customer, Product & Quantity Form.

**Explanation:** Used to create a new warehouse invoice.

### 5.8 Fleet & Expenses (Fuel Logs, Daily Expenses, Repair Costs)

**Module Overview:** Located under Fleet & Expenses with three submenus: Fuel Logs (/warehouse/vehicle/fuel-logs), Daily Expenses (/warehouse/vehicle/daily-expenses), and Repair Costs (/warehouse/vehicle/repair-logs).

**Purpose:** Allows warehouse managers to record, edit, delete, and audit all delivery vehicle operating expenses.

**Available Features:**
- Driver-to-Vehicle Auto-Locking: Selecting a Driver automatically binds their assigned vehicle.
- Auto-Odometer Fetch on Fuel Logs: Loads the vehicle's previous odometer reading automatically.
- Full Create, Edit, and Delete support for Fuel Logs, Daily Expenses, and Repair Costs.
- Image Preview Modal (#imageModal) to inspect uploaded fuel slips, expense vouchers, and repair bills.

**Step-by-Step Instructions:**
1. Expand Fleet & Expenses and select Fuel Logs, Daily Expenses, or Repair Costs.
2. Click Add New to open the creation form.
3. Select the Driver (Vehicle auto-fills). Enter date, odometer/liters/rate (for fuel) or category/amount/workshop details, upload the receipt photo, and save.
4. On the list page, click the Receipt icon to preview the uploaded image in #imageModal, or use Edit / Delete buttons to modify or remove a record.

**Expected Result:** Saved entries appear in both the Warehouse Fleet list and the Super Admin Fleet & Expenses reports.

> **Important Note:** Always upload clear receipt/voucher photos for Super Admin audit verification.

**Figure 5.16 – Warehouse Fuel Logs List**

![Figure 5.16 - Warehouse Fuel Logs List](screenshots/03_Warehouse/09_Fleet_and_Expenses/01_fuel_logs.png)

**Highlighted Elements:**
- 1. Add Fuel Log Button.
- 2. Fuel Logs Table & Actions.

**Explanation:** Lists all fuel refills for warehouse drivers.

**Figure 5.17 – Fuel Log Receipt Modal (#imageModal)**

![Figure 5.17 - Fuel Log Receipt Modal (#imageModal)](screenshots/03_Warehouse/09_Fleet_and_Expenses/01_fuel_logs_modal_imageModal.png)

**Highlighted Elements:**
- 1. Fuel Receipt Preview.

**Explanation:** Displays uploaded fuel receipt image.

**Figure 5.18 – Create Fuel Log Form**

![Figure 5.18 - Create Fuel Log Form](screenshots/03_Warehouse/09_Fleet_and_Expenses/02_fuel_log_create.png)

**Highlighted Elements:**
- 1. Driver -> Auto Vehicle Binding, Odometer, Liters, Rate & Receipt Upload.

**Explanation:** Form to record a new fuel refill.

**Figure 5.19 – Edit Fuel Log Form**

![Figure 5.19 - Edit Fuel Log Form](screenshots/03_Warehouse/09_Fleet_and_Expenses/03_fuel_log_edit.png)

**Highlighted Elements:**
- 1. Editable Fuel Log Fields.

**Explanation:** Form to update an existing fuel log.

**Figure 5.20 – Warehouse Daily Expenses List**

![Figure 5.20 - Warehouse Daily Expenses List](screenshots/03_Warehouse/09_Fleet_and_Expenses/04_daily_expenses.png)

**Highlighted Elements:**
- 1. Add Expense Button & Expenses Table.

**Explanation:** Lists daily road/van expenses.

**Figure 5.21 – Daily Expense Voucher Modal (#imageModal)**

![Figure 5.21 - Daily Expense Voucher Modal (#imageModal)](screenshots/03_Warehouse/09_Fleet_and_Expenses/04_daily_expenses_modal_imageModal.png)

**Highlighted Elements:**
- 1. Expense Voucher Preview.

**Explanation:** Displays uploaded expense voucher image.

**Figure 5.22 – Create Daily Expense Form**

![Figure 5.22 - Create Daily Expense Form](screenshots/03_Warehouse/09_Fleet_and_Expenses/05_daily_expense_create.png)

**Highlighted Elements:**
- 1. Driver, Category, Amount, Remarks & Voucher Upload.

**Explanation:** Form to record a daily expense.

**Figure 5.23 – Edit Daily Expense Form**

![Figure 5.23 - Edit Daily Expense Form](screenshots/03_Warehouse/09_Fleet_and_Expenses/06_daily_expense_edit.png)

**Highlighted Elements:**
- 1. Editable Expense Fields.

**Explanation:** Form to update an existing daily expense.

**Figure 5.24 – Warehouse Repair Costs List**

![Figure 5.24 - Warehouse Repair Costs List](screenshots/03_Warehouse/09_Fleet_and_Expenses/07_repair_logs.png)

**Highlighted Elements:**
- 1. Add Repair Log Button & Repair Table.

**Explanation:** Lists vehicle repair and service records.

**Figure 5.25 – Repair Bill Modal (#imageModal)**

![Figure 5.25 - Repair Bill Modal (#imageModal)](screenshots/03_Warehouse/09_Fleet_and_Expenses/07_repair_logs_modal_imageModal.png)

**Highlighted Elements:**
- 1. Repair Invoice Preview.

**Explanation:** Displays uploaded garage repair bill.

**Figure 5.26 – Create Repair Log Form**

![Figure 5.26 - Create Repair Log Form](screenshots/03_Warehouse/09_Fleet_and_Expenses/08_repair_log_create.png)

**Highlighted Elements:**
- 1. Driver, Workshop, Category, Parts, Bill Amount & Invoice Upload.

**Explanation:** Form to record a vehicle repair.

**Figure 5.27 – Edit Repair Log Form**

![Figure 5.27 - Edit Repair Log Form](screenshots/03_Warehouse/09_Fleet_and_Expenses/09_repair_log_edit.png)

**Highlighted Elements:**
- 1. Editable Repair Fields.

**Explanation:** Form to update an existing repair log.

### 5.9 Profile & Account Settings

**Module Overview:** Accessible from the top-right menu: Profile (/warehouse/warehouse-profile), Clear Cache (/warehouse/clear-cache), and Logout.

**Purpose:** Allows Warehouse managers to update account details and change their password.

**Available Features:**
- Profile Update Form
- Change Password Form
- Clear Cache & Logout

**Step-by-Step Instructions:**
1. Click the top-right profile icon and select Profile.
2. Update profile fields or change your password and save.

**Expected Result:** Warehouse account details or password are updated immediately.

> **Important Note:** Log out when leaving your workstation unattended.

**Figure 5.28 – Warehouse Profile Page**

![Figure 5.28 - Warehouse Profile Page](screenshots/03_Warehouse/02_Dashboard/02_profile.png)

**Highlighted Elements:**
- 1. Profile Details & Change Password Form.

**Explanation:** Allows Warehouse managers to update their profile and password.

## 6. Additional Documentation

### 6.1 Common UI Elements

| UI Element | Description & How to Use |
| :--- | :--- |
| Navigation Menu | Located on the left sidebar. Click a menu item to open the page, or click a parent item with an arrow to expand submenus. |
| Dashboard | The default landing screen after login showing key operational summary cards. |
| DataTables | Interactive tables supporting sorting, live search, and page-length selection. |
| Search Boxes | Type keywords (name, phone, invoice number, product) into the table Search box to filter visible rows. |
| Filters | Dropdowns and date pickers at the top of report pages (e.g., Date, Warehouse, Driver, Product) to narrow down results. |
| Pagination | Page number buttons at the bottom-right of DataTables to move between pages of records. |
| Add / Edit / Delete Buttons | Action buttons used to create new records, modify existing records, or remove records. |
| Status Switches | Toggle switches or status badges allowing quick activation or deactivation of staff, territories, shops, vehicles, or products. |
| Confirmation Popups | Safety prompts displayed before deleting records to prevent accidental data loss. |
| Image Preview Modals | Popup windows (#imageModal) that display uploaded fuel slips, expense vouchers, and repair bills without leaving the page. |
| CSV Export | Downloads tabular report data (such as Product Daily Sales) as a .csv file for Excel. |
| PDF Download | Generates formatted PDF invoices from the Daily Sales report. |

### 6.2 Role-Based Access Overview

| Module / Capability | Super Admin | Manufacturer | Warehouse |
| :--- | :--- | :--- | :--- |
| Dashboard | Yes | Yes | Yes |
| Staff Management (Drivers, Sales Execs, Warehouses) | Yes | No | No |
| Territory Setup (States, Areas, Routes) | Yes | No | No |
| Customers / Shops Management | Yes | No | No |
| Vehicle Management | Yes | No | No |
| Product Management | Full CRUD | Full CRUD | View & Details |
| Factory Stock & Movement Logs | No | Yes | No |
| Warehouse Stock View | No | Read-Only | Live Depot Stock |
| Driver Product Assign & Report List | No | No | Yes |
| Driver Daily Sales & Return Recording | No | No | Yes |
| Product Daily Sales & CSV Export | No | No | Yes |
| Warehouse Invoice Management | No | No | Yes |
| Fleet & Expenses (Create / Edit / Delete) | No | No | Yes |
| Fleet & Expenses (Consolidated View-Only Reports) | Yes | No | No |
| MIS & Reports (Invoices, Attendance, Route & Visit Logs) | Yes | No | No |
| Profile & Password Management | Yes | Yes | Yes |

### 6.3 Troubleshooting Guide

| Issue | Possible Cause & Recommended Action |
| :--- | :--- |
| Cannot log in to panel | Verify you are using the correct portal URL (/admin/login, /manufacture/login, or /warehouse/login) and check that your account status is Active. |
| Driver not appearing in Warehouse Product Assign | Ask the Super Admin to assign the driver to your Warehouse under Staff Management > Drivers. |
| Vehicle does not auto-fill in Fleet Logs | Ensure the driver is linked to an active vehicle under Admin > Vehicle Management. |
| Sold column shows 0 after driver sold all stock | Open Driver Daily Sales > Return modal, keep Cases = 0 and Bottles = 0 for the assigned products, and click Save Return. |
| Receipt image does not open in modal | Confirm that an image file was uploaded when the fuel, expense, or repair entry was created. |

### 6.4 Frequently Asked Questions (FAQ)

- Q: Where do Drivers and Sales Executives log in? A: Drivers and Sales Executives use the mobile application; web portals are for Super Admin, Manufacturer, and Warehouse managers.
- Q: Does Carry Forward stock deduct warehouse inventory again the next day? A: No. Carry-forward quantities stay on the driver's van and are tracked separately so warehouse stock is not double-deducted.
- Q: What happens when I check 'Return' instead of 'Carry Forward' in the Return modal? A: Checking 'Return' physically restocks the returned quantity back into Warehouse Stock.
- Q: Can Super Admin edit or delete warehouse fuel or repair logs? A: No. Super Admin Fleet & Expenses pages are view-only audit reports; edits are made in the Warehouse Panel.
- Q: How can I export Product Daily Sales for Excel? A: Open Warehouse Panel > Product Daily Sales and click the Export CSV button.

### 6.5 Glossary

| Term | Definition |
| :--- | :--- |
| Dashboard | The main overview screen displayed immediately after logging into any panel. |
| Warehouse Stock | Finished product inventory currently stored at a regional distribution warehouse. |
| Factory Stock | Finished product inventory stored at the manufacturing plant before warehouse dispatch. |
| Carry Forward | Unsold stock left on a driver's delivery van at the end of the day that carries over to the next day without re-entering warehouse stock. |
| Product Assignment | The process of allocating cases and loose bottles from a warehouse to a delivery driver. |
| Daily Sales | End-of-day reconciliation of assigned, carry-forward, returned, and sold quantities and revenue. |
| Route Logs | Recorded logs of daily delivery routes executed by drivers. |
| Fleet Expenses | Operating costs for delivery vehicles, including fuel refills, daily road expenses, and repairs. |
| MIS Reports | Management Information System reports used by Super Admins to audit sales, attendance, routes, and shop visits. |

## 7. Screenshot Checklist

| Figure | Title | Screenshot Path | Status |
| :--- | :--- | :--- | :--- |
| Figure 1.1 | DDMS Portal Selection Landing Page (Desktop View) | `00_Public_Landing\01_landing_desktop.png` | **Captured** |
| Figure 1.2 | DDMS Portal Selection Landing Page (Mobile Responsive View) | `00_Public_Landing\02_landing_mobile.png` | **Captured** |
| Figure 2.1 | Super Admin Login Page | `01_Admin\01_Login\01_admin_login.png` | **Captured** |
| Figure 2.2 | Manufacturer Login Page | `02_Manufacturer\01_Login\01_manufacture_login.png` | **Captured** |
| Figure 2.3 | Warehouse Login Page | `03_Warehouse\01_Login\01_warehouse_login.png` | **Captured** |
| Figure 3.1 | Super Admin Dashboard | `01_Admin\02_Dashboard\01_dashboard.png` | **Captured** |
| Figure 3.2 | Drivers List Page | `01_Admin\03_Staff_Management\01_drivers_list.png` | **Captured** |
| Figure 3.3 | Add Driver Form | `01_Admin\03_Staff_Management\02_driver_create.png` | **Captured** |
| Figure 3.4 | Edit Driver Form | `01_Admin\03_Staff_Management\03_driver_edit.png` | **Captured** |
| Figure 3.5 | Driver Assign Location & Route Arrangement | `01_Admin\03_Staff_Management\04_driver_assign_location.png` | **Captured** |
| Figure 3.6 | Driver Warehouse Assignment | `01_Admin\03_Staff_Management\05_driver_warehouse.png` | **Captured** |
| Figure 3.7 | Sales Executives List Page | `01_Admin\03_Staff_Management\08_sales_executives_list.png` | **Captured** |
| Figure 3.8 | Add Sales Executive Form | `01_Admin\03_Staff_Management\09_sales_executive_create.png` | **Captured** |
| Figure 3.9 | Edit Sales Executive Form | `01_Admin\03_Staff_Management\10_sales_executive_edit.png` | **Captured** |
| Figure 3.10 | Warehouses List Page | `01_Admin\03_Staff_Management\13_warehouses_list.png` | **Captured** |
| Figure 3.11 | Create Warehouse Form | `01_Admin\03_Staff_Management\14_warehouse_create.png` | **Captured** |
| Figure 3.12 | Edit Warehouse Form | `01_Admin\03_Staff_Management\15_warehouse_edit.png` | **Captured** |
| Figure 3.13 | State Management List | `01_Admin\04_State_Management\01_states_list.png` | **Captured** |
| Figure 3.14 | Add State Form | `01_Admin\04_State_Management\02_state_add.png` | **Captured** |
| Figure 3.15 | Edit State Form | `01_Admin\04_State_Management\03_state_edit.png` | **Captured** |
| Figure 3.16 | Area Management List | `01_Admin\05_Area_Management\01_areas_list.png` | **Captured** |
| Figure 3.17 | Add Area Form | `01_Admin\05_Area_Management\02_area_add.png` | **Captured** |
| Figure 3.18 | Edit Area Form | `01_Admin\05_Area_Management\03_area_edit.png` | **Captured** |
| Figure 3.19 | Route Management List | `01_Admin\06_Route_Management\01_roads_list.png` | **Captured** |
| Figure 3.20 | Add Route Form | `01_Admin\06_Route_Management\02_road_add.png` | **Captured** |
| Figure 3.21 | Edit Route Form | `01_Admin\06_Route_Management\03_road_edit.png` | **Captured** |
| Figure 3.22 | Customers / Shops List | `01_Admin\07_Customers_Shops\01_customers_list.png` | **Captured** |
| Figure 3.23 | Add Customer Form | `01_Admin\07_Customers_Shops\02_customer_add.png` | **Captured** |
| Figure 3.24 | Edit Customer Form | `01_Admin\07_Customers_Shops\03_customer_edit.png` | **Captured** |
| Figure 3.25 | Vehicles List Page | `01_Admin\08_Vehicle_Management\01_vehicles_list.png` | **Captured** |
| Figure 3.26 | Add Vehicle Form | `01_Admin\08_Vehicle_Management\02_vehicle_add.png` | **Captured** |
| Figure 3.27 | Edit Vehicle Form | `01_Admin\08_Vehicle_Management\03_vehicle_edit.png` | **Captured** |
| Figure 3.28 | Admin Fuel Reports Page | `01_Admin\09_Fleet_and_Expenses\01_fuel_reports.png` | **Captured** |
| Figure 3.29 | Admin Fuel Receipt Modal (#imageModal) | `01_Admin\09_Fleet_and_Expenses\01_fuel_reports_modal_imageModal.png` | **Captured** |
| Figure 3.30 | Admin Daily Expense Reports Page | `01_Admin\09_Fleet_and_Expenses\02_daily_expenses.png` | **Captured** |
| Figure 3.31 | Admin Daily Expense Voucher Modal (#imageModal) | `01_Admin\09_Fleet_and_Expenses\02_daily_expenses_modal_imageModal.png` | **Captured** |
| Figure 3.32 | Admin Repair & Service Reports Page | `01_Admin\09_Fleet_and_Expenses\03_repair_reports.png` | **Captured** |
| Figure 3.33 | Admin Repair Bill Modal (#imageModal) | `01_Admin\09_Fleet_and_Expenses\03_repair_reports_modal_imageModal.png` | **Captured** |
| Figure 3.34 | Admin Product List | `01_Admin\10_Product_Management\01_products_list.png` | **Captured** |
| Figure 3.35 | Add Product Form | `01_Admin\10_Product_Management\02_product_create.png` | **Captured** |
| Figure 3.36 | Edit Product Form | `01_Admin\10_Product_Management\03_product_edit.png` | **Captured** |
| Figure 3.37 | Daily Sales (Invoices) Report | `01_Admin\11_MIS_and_Reports\01_daily_sales_invoices.png` | **Captured** |
| Figure 3.38 | Driver Attendance Report | `01_Admin\11_MIS_and_Reports\02_driver_attendance.png` | **Captured** |
| Figure 3.39 | Driver Route Logs | `01_Admin\11_MIS_and_Reports\03_driver_route_logs.png` | **Captured** |
| Figure 3.40 | Sales Executive Attendance | `01_Admin\11_MIS_and_Reports\04_sales_executive_attendance.png` | **Captured** |
| Figure 3.41 | Sales Executive Area Logs | `01_Admin\11_MIS_and_Reports\05_sales_executive_area_logs.png` | **Captured** |
| Figure 3.42 | Shop Delivery History | `01_Admin\11_MIS_and_Reports\06_shop_delivery_history.png` | **Captured** |
| Figure 3.43 | Sales Visit History | `01_Admin\11_MIS_and_Reports\07_sales_visit_history.png` | **Captured** |
| Figure 3.44 | Super Admin Profile Page | `01_Admin\02_Dashboard\02_profile.png` | **Captured** |
| Figure 3.45 | Super Admin Settings Page | `01_Admin\02_Dashboard\03_settings.png` | **Captured** |
| Figure 4.1 | Manufacturer Dashboard | `02_Manufacturer\02_Dashboard\01_dashboard.png` | **Captured** |
| Figure 4.2 | Manufacturer Products List | `02_Manufacturer\03_Product_Management\01_products_list.png` | **Captured** |
| Figure 4.3 | Manufacturer Create Product | `02_Manufacturer\03_Product_Management\02_product_create.png` | **Captured** |
| Figure 4.4 | Manufacturer Edit Product | `02_Manufacturer\03_Product_Management\03_product_edit.png` | **Captured** |
| Figure 4.5 | Factory Stock List | `02_Manufacturer\04_Stock_Management\01_factory_stock.png` | **Captured** |
| Figure 4.6 | Quick Add Stock Modal (#quickAddStockModal) | `02_Manufacturer\04_Stock_Management\01_factory_stock_modal_quickAddStockModal.png` | **Captured** |
| Figure 4.7 | Edit Stock Modal (#editStockModal) | `02_Manufacturer\04_Stock_Management\01_factory_stock_modal_editStockModal.png` | **Captured** |
| Figure 4.8 | Dispatch / Add Stock Page | `02_Manufacturer\04_Stock_Management\02_stock_create.png` | **Captured** |
| Figure 4.9 | Warehouse Stock View | `02_Manufacturer\04_Stock_Management\03_warehouse_stock_view.png` | **Captured** |
| Figure 4.10 | Stock Movement Logs | `02_Manufacturer\04_Stock_Management\04_stock_movement_logs.png` | **Captured** |
| Figure 4.11 | Manufacturer Profile Page | `02_Manufacturer\02_Dashboard\02_profile.png` | **Captured** |
| Figure 5.1 | Warehouse Dashboard | `03_Warehouse\02_Dashboard\01_dashboard.png` | **Captured** |
| Figure 5.2 | Warehouse Product List | `03_Warehouse\03_Product_Management\01_products_list.png` | **Captured** |
| Figure 5.3 | Warehouse Product Details Page | `03_Warehouse\03_Product_Management\02_product_details.png` | **Captured** |
| Figure 5.4 | Warehouse Stock List | `03_Warehouse\04_Stock_Management\01_stock_list.png` | **Captured** |
| Figure 5.5 | Driver Product Assign Page | `03_Warehouse\05_Driver_Management\01_product_assign.png` | **Captured** |
| Figure 5.6 | Driver Management Report List | `03_Warehouse\05_Driver_Management\02_report_list.png` | **Captured** |
| Figure 5.7 | Driver Product Assignment History | `03_Warehouse\05_Driver_Management\03_driver_product_list.png` | **Captured** |
| Figure 5.8 | Edit Driver Product Assignment | `03_Warehouse\05_Driver_Management\04_driver_product_edit.png` | **Captured** |
| Figure 5.9 | Driver Daily Sales Summary Page | `03_Warehouse\06_Driver_Daily_Sales\01_driver_daily_sales.png` | **Captured** |
| Figure 5.10 | Driver Product Breakdown Modal (#breakdownModal) | `03_Warehouse\06_Driver_Daily_Sales\01_driver_daily_sales_modal_breakdownModal.png` | **Captured** |
| Figure 5.11 | Record / Confirm Return Modal (#returnModal) | `03_Warehouse\06_Driver_Daily_Sales\01_driver_daily_sales_modal_returnModal.png` | **Captured** |
| Figure 5.12 | Product Daily Sales Report Page | `03_Warehouse\07_Product_Daily_Sales\01_product_daily_sales.png` | **Captured** |
| Figure 5.13 | Product Driver Breakdown Modal (#driverBreakdownModal) | `03_Warehouse\07_Product_Daily_Sales\01_product_daily_sales_modal_driverBreakdownModal.png` | **Captured** |
| Figure 5.14 | Warehouse Invoice List | `03_Warehouse\08_Invoice_Management\01_invoice_list.png` | **Captured** |
| Figure 5.15 | Warehouse Create Invoice Page | `03_Warehouse\08_Invoice_Management\02_invoice_create.png` | **Captured** |
| Figure 5.16 | Warehouse Fuel Logs List | `03_Warehouse\09_Fleet_and_Expenses\01_fuel_logs.png` | **Captured** |
| Figure 5.17 | Fuel Log Receipt Modal (#imageModal) | `03_Warehouse\09_Fleet_and_Expenses\01_fuel_logs_modal_imageModal.png` | **Captured** |
| Figure 5.18 | Create Fuel Log Form | `03_Warehouse\09_Fleet_and_Expenses\02_fuel_log_create.png` | **Captured** |
| Figure 5.19 | Edit Fuel Log Form | `03_Warehouse\09_Fleet_and_Expenses\03_fuel_log_edit.png` | **Captured** |
| Figure 5.20 | Warehouse Daily Expenses List | `03_Warehouse\09_Fleet_and_Expenses\04_daily_expenses.png` | **Captured** |
| Figure 5.21 | Daily Expense Voucher Modal (#imageModal) | `03_Warehouse\09_Fleet_and_Expenses\04_daily_expenses_modal_imageModal.png` | **Captured** |
| Figure 5.22 | Create Daily Expense Form | `03_Warehouse\09_Fleet_and_Expenses\05_daily_expense_create.png` | **Captured** |
| Figure 5.23 | Edit Daily Expense Form | `03_Warehouse\09_Fleet_and_Expenses\06_daily_expense_edit.png` | **Captured** |
| Figure 5.24 | Warehouse Repair Costs List | `03_Warehouse\09_Fleet_and_Expenses\07_repair_logs.png` | **Captured** |
| Figure 5.25 | Repair Bill Modal (#imageModal) | `03_Warehouse\09_Fleet_and_Expenses\07_repair_logs_modal_imageModal.png` | **Captured** |
| Figure 5.26 | Create Repair Log Form | `03_Warehouse\09_Fleet_and_Expenses\08_repair_log_create.png` | **Captured** |
| Figure 5.27 | Edit Repair Log Form | `03_Warehouse\09_Fleet_and_Expenses\09_repair_log_edit.png` | **Captured** |
| Figure 5.28 | Warehouse Profile Page | `03_Warehouse\02_Dashboard\02_profile.png` | **Captured** |

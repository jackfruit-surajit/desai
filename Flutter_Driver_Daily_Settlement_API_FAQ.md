# Driver Daily Settlement API — Flutter Integration Q&A Guide

This document provides direct, codebase-verified answers for integrating the **Driver Daily Settlement** feature in the Flutter mobile application.

---

## 1. Base URL (`https://system.desaibeverages.com/api/` vs `https://desai.besthr.in/api/`)

- **Question:** `app_config.dart` has `BASE_URL` as `https://system.desaibeverages.com/api/`, while the document mentions `https://desai.besthr.in/api/driver/daily-settlement`. Which one should be used?
- **Answer:**
  - The current server `.env` has `APP_URL=https://desai.besthr.in/`.
  - Use **`https://desai.besthr.in/api/`** during staging/testing against this server, and switch `BASE_URL` to **`https://system.desaibeverages.com/api/`** once deployed to production.

---

## 2. `GET /api/driver/daily-settlement` Method, Query Param & Response

- **Question A:** Should `driver_id` be sent as a query parameter (`?driver_id=33`) in the GET request?
- **Answer:** Yes. Always send `driver_id` as a **query parameter** (`GET /api/driver/daily-settlement?driver_id=33`), not as a JSON body.

- **Question B:** Does the `GET` call return a pre-filled summary (`products`, `warehouse_id`, `challan_no`, `credits`, `sold_total`, etc.) or already-submitted settlements?
- **Answer:**
  - `GET /api/driver/daily-settlement?driver_id=33` returns the **list of already-submitted `driver_daily_settlements` records** for that driver, ordered by `settlement_date` descending. It does **not** generate a pre-filled summary.
  - To fetch today's pre-filled route summary (assigned stock, invoices/sold quantities, returns), call the existing **`POST /api/driver/daily-summary`** endpoint (`user_id`, `date`).
  - **Recommended Flow:** On screen load, call `GET /api/driver/daily-settlement?driver_id={id}` to check if a record already exists for today's date. If it exists, display the submitted summary (read-only); otherwise, load today's pre-filled data from `POST /api/driver/daily-summary` and submit via `POST /api/driver/daily-settlement`.

- **Actual `GET /api/driver/daily-settlement?driver_id=33` Response Sample:**
```json
{
  "status": 200,
  "message": "Driver daily settlements fetched successfully.",
  "data": [
    {
      "id": 2,
      "driver_id": 33,
      "warehouse_id": 35,
      "vehicle_id": 6,
      "route_id": 1,
      "settlement_date": "2026-12-18T00:00:00.000000Z",
      "challan_no": "1849",
      "products": [
        {
          "product_id": 23,
          "category": "CSD",
          "product_name": "Soda 300 x 24",
          "delivered_cases": 15,
          "delivered_bottles": 0,
          "returned_cases": 5,
          "returned_bottles": 0,
          "carry_forward_cases": 0,
          "carry_forward_bottles": 0,
          "sold_cases": 10,
          "sold_bottles": 0,
          "rate": 200,
          "sub_total": 2000
        }
      ],
      "category_totals": {
        "csd_total": 4000,
        "water_total": 2900,
        "juice_total": 1800,
        "milk_total": 1380
      },
      "old_receipts": [
        {
          "shop_id": 7,
          "amount": 1000,
          "remark": "Previous bill due collected"
        }
      ],
      "old_receipt_total": "1500.00",
      "sold_total": "10080.00",
      "grand_sold_total": "11580.00",
      "expenditures": [
        {
          "type": "CNG",
          "amount": 600,
          "remark": "CNG refill from collection"
        }
      ],
      "total_expenditure": "1000.00",
      "credits": [
        {
          "shop_id": 12,
          "amount": 1200,
          "remark": "Today credit sale"
        }
      ],
      "total_credit": "1200.00",
      "online_receipts": [
        {
          "shop_id": 13,
          "payment_mode": "UPI",
          "transaction_ref": "UPI123456789",
          "amount": 2380
        }
      ],
      "online_receipt_total": "2380.00",
      "cash_denominations": {
        "note_500": 8,
        "note_200": 7,
        "note_100": 10,
        "note_50": 6,
        "note_20": 10,
        "note_10": 5,
        "note_5": 6,
        "coins_amount": 20
      },
      "cash_total": "7000.00",
      "grand_cash_total": "11580.00",
      "difference": "0.00",
      "remark": "All stock and cash tallied on route completion.",
      "delivered_by": "Surajit M",
      "created_at": "2026-12-18T12:00:00.000000Z",
      "updated_at": "2026-12-18T12:00:00.000000Z"
    }
  ]
}
```

---

## 3. Warehouse Role (`received_by`, `account_by`) & Day-Close Reports

- **Question:** Will Warehouse approval (`received_by`, `account_by`) and day-close denominations happen in the Admin/Warehouse web panel, or is a new role/screen needed in the Flutter app?
- **Answer:**
  - It is handled in the **Warehouse Web Panel** (`/warehouse/driver-daily-settlement` & `/warehouse/driver-daily-settlement/challan-report`) and **Admin Web Panel** (`/admin/warehouse-settlements`).
  - No new role or Warehouse screen is required in the Flutter app (`role_model.dart` continues to support only `driver` and `sales`).

---

## 4. Driver Editable vs Auto-Filled Fields & `sub_total` Calculation

- **Question A:** Are `products` (`delivered` / `returned` / `carry_forward` / `sold`), `challan_no`, and `credits` auto-calculated from the backend, or can the driver edit `returned` / `carry_forward` / `credits` in the app?
- **Answer:**
  - **`challan_no`:** Optional (`nullable`). If omitted by the app, the backend automatically generates `CH-YYYYMMDD-{driver_id}`.
  - **`products`, `credits`, `old_receipts`, `expenditures`, `online_receipts`, `cash_denominations`:** `POST /api/driver/daily-settlement` accepts and stores the arrays submitted by the Flutter app, while recalculating totals (`sold_total`, `old_receipt_total`, `grand_sold_total`, `total_expenditure`, `total_credit`, `online_receipt_total`, `cash_total`, `grand_cash_total`, `difference`) on the server.
  - Pre-fill `products` in the Flutter UI from `POST /api/driver/daily-summary` and allow the driver to edit `returned_cases`, `returned_bottles`, `carry_forward_cases`, `carry_forward_bottles`, `credits`, `old_receipts`, `expenditures`, `online_receipts`, and `cash_denominations` before submitting.

- **Question B:** If `sold_bottles > 0`, should `sub_total` be calculated using `per_bottle_price`?
- **Answer:**
  - Yes. When both cases and loose bottles are sold:
    `sub_total = (sold_cases * per_case_price) + (sold_bottles * per_bottle_price)`
  - The backend sums each product's `sub_total` to compute `sold_total`.

---

## 5. Shift End Flow & `difference` Validation

- **Question A:** Is the driver blocked from End Shift / Punch Out (`POST /api/driver/punch-out`) if Daily Settlement is not submitted?
- **Answer:**
  - Currently, `DriverApiController@driverPunchOut` does **not** enforce a backend block for Daily Settlement.
  - However, the recommended Flutter app workflow is: **End Journey → Route Summary → Submit Daily Settlement → Punch Out**.

- **Question B:** If `difference != 0.00`, can the driver still submit (with a remark), or is submission blocked until `difference == 0`?
- **Answer:**
  - **Submission is allowed even when `difference != 0.00`.** `DriverDailySettlementController@store` calculates `difference = grand_sold_total - grand_cash_total` and saves the record; non-zero differences are highlighted in red on the Warehouse and Admin web panels.
  - In the Flutter UI, you may optionally require a `remark` or show a confirmation warning when `difference != 0.00`.
  - **Duplicate Guard:** A driver can submit Daily Settlement **only once per date**. A second `POST /api/driver/daily-settlement` for the same `driver_id` and `settlement_date` returns `HTTP 422` (`Daily settlement has already been submitted for this driver on YYYY-MM-DD.`).

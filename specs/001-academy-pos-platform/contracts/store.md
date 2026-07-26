# API Contract: Store Module

**Base URL**: `api/v1/store`
**Auth**: Sanctum session, role-based middleware

**Format Standards**:
- All timestamps in responses are ISO 8601: `YYYY-MM-DDTHH:MM:SS`
- Date-only fields (birth_date, start_date, etc.) return as `YYYY-MM-DDTHH:MM:SS` with time `00:00:00`
- Amounts are decimal numbers (e.g., `100.00`) without currency symbol in JSON. "Bs" only in user messages
- All list endpoints return paginated format: `{ success, data: { data: [...], current_page, last_page, per_page, total } }`
- Default `per_page`: 15

---

## Common Error Responses

All endpoints may return the following error formats:

### 422 — Validation Error
```json
{
  "success": false,
  "message": "Error de validación",
  "errors": {
    "field_name": ["El campo es obligatorio"]
  }
}
```

### 403 — Authorization Error
```json
{
  "success": false,
  "message": "No tiene permisos para realizar esta acción"
}
```

### 404 — Not Found
```json
{
  "success": false,
  "message": "Recurso no encontrado"
}
```

### 409 — Conflict (Insufficient Stock)
```json
{
  "success": false,
  "message": "Stock insuficiente para 'Gafas de Natación'. Disponible: 2, solicitado: 5"
}
```

### 500 — Server Error
```json
{
  "success": false,
  "message": "Error interno del servidor"
}
```

---

## Products

### GET /products

List products with pagination and filters.

**Query params**: `page`, `per_page` (default 15), `search` (name/code), `category`, `is_active`, `low_stock` (boolean)

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "code": "PROD-001",
        "name": "Gafas de Natación",
        "category": "Accesorios",
        "sale_price": 15.00,
        "cost_price": 8.00,
        "stock": 25,
        "minimum_stock": 5,
        "has_variants": true,
        "variants_count": 3,
        "image_url": null,
        "is_active": true
      }
    ],
    "current_page": 1,
    "last_page": 3,
    "per_page": 15,
    "total": 42
  }
}
```

---

### POST /products

Create new product.

**Request**:
```json
{
  "code": "PROD-043",
  "name": "Gorra de Natación",
  "category": "Accesorios",
  "description": "Gorra silicona",
  "sale_price": 8.00,
  "cost_price": 3.50,
  "stock": 50,
  "minimum_stock": 10,
  "has_variants": false
}
```

**Response 201**:
```json
{
  "success": true,
  "data": { "id": 43, "code": "PROD-043", "name": "Gorra de Natación" },
  "message": "Producto creado exitosamente"
}
```

---

### PUT /products/{id}

Update product details.

---

### DELETE /products/{id}

Deactivate product (soft delete — set is_active = false).

**Response 200**:
```json
{
  "success": true,
  "message": "Producto desactivado"
}
```

**Validations**:
- Only Admin can deactivate products
- Cannot deactivate if there are pending purchase orders for this product

---

### POST /products/{id}/variants

Add variant to product.

**Request**:
```json
{
  "sku": "PROD-001-V1",
  "name": "Talla M, Azul",
  "attributes": { "size": "M", "color": "Azul" },
  "sale_price": 15.00,
  "stock": 10
}
```

---

### POST /products/{id}/stock/adjust

Manual stock adjustment (admin only).

**Request**:
```json
{
  "adjustment": -5,
  "reason": "Daño por agua",
  "notes": "5 unidades dañadas por fuga"
}
```

**Response 200**:
```json
{
  "success": true,
  "data": {
    "product": { "id": 1, "stock": 20, "previous_stock": 25 },
    "movement": { "id": 101, "type": "adjustment", "quantity": -5 }
  }
}
```

**Validations**:
- If `negative_stock_allowed` = false, adjustment cannot make stock < 0

---

## Sales (POS)

### POST /sales

Register a sale during open cash session.

**Request**:
```json
{
  "cash_session_id": 5,
  "items": [
    { "product_id": 1, "variant_id": 3, "quantity": 2, "unit_price": 15.00 },
    { "product_id": 5, "variant_id": null, "quantity": 1, "unit_price": 8.00 }
  ],
  "discount_type": "percentage",
  "discount_value": 10,
  "discount_authorized_by": 1,
  "payment_method": "cash",
  "notes": null
}
```

**Response 201**:
```json
{
  "success": true,
  "data": {
    "sale": {
      "id": 101,
      "ticket_number": "TKT-20260725-001",
      "subtotal": 38.00,
      "discount_amount": 3.80,
      "total": 34.20,
      "payment_method": "cash",
      "items_count": 2
    },
    "ticket_url": "/api/v1/store/sales/101/ticket"
  },
  "message": "Venta registrada. Ticket: TKT-20260725-001"
}
```

**Validations**:
- Cash session must be open (FR-017)
- Each item must have sufficient stock (or negative stock allowed per FR-013)
- If discount > global threshold, `discount_authorized_by` required (FR-016)
- Stock decremented atomically within DB::transaction() (IV)

---

### GET /sales/{id}/ticket

Generate thermal print ticket (ESC/POS) or PDF fallback.

**Query params**: `format` (thermal/pdf)

**Response** (thermal): Binary ESC/POS data
**Response** (pdf): PDF binary

---

### GET /sales

List sales with filters.

**Query params**: `page`, `per_page` (default 15), `date_from`, `date_to`, `payment_method`, `cash_session_id`

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 101,
        "ticket_number": "TKT-20260725-001",
        "subtotal": 38.00,
        "discount_type": "percentage",
        "discount_value": 10,
        "discount_amount": 3.80,
        "total": 34.20,
        "payment_method": "cash",
        "items_count": 2,
        "cash_session": { "id": 5, "shift": "morning" },
        "registered_by": { "id": 1, "name": "Ana Garcia" },
        "created_at": "2026-07-25T10:30:00"
      }
    ],
    "summary": {
      "total_sales": 180.50,
      "total_count": 12,
      "by_payment_method": { "cash": 150.00, "transfer": 30.50 }
    },
    "current_page": 1,
    "last_page": 3,
    "per_page": 15,
    "total": 42
  }
}
```

---

## Suppliers

### GET /suppliers

List all suppliers with pagination.

**Query params**: `page`, `per_page` (default 15), `search`, `is_active`

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "name": "Distribuidora Acuática",
        "contact_person": "Roberto Diaz",
        "phone": "+584125551234",
        "email": "ventas@acuatica.com",
        "purchase_orders_count": 8,
        "is_active": true
      }
    ],
    "current_page": 1,
    "last_page": 1,
    "per_page": 15,
    "total": 5
  }
}
```

---

### POST /suppliers

Create new supplier.

**Request**:
```json
{
  "name": "Distribuidora Acuática",
  "contact_person": "Roberto Diaz",
  "phone": "+584125551234",
  "email": "ventas@acuatica.com",
  "address": "Av. Principal, Caracas",
  "notes": "Proveedor principal de accesorios"
}
```

**Response 201**:
```json
{
  "success": true,
  "data": { "id": 1, "name": "Distribuidora Acuática" },
  "message": "Proveedor registrado exitosamente"
}
```

**Validations**:
- Only Admin or Receptionist can manage suppliers
- `name` is mandatory and must be unique

---

### GET /suppliers/{id}

Get supplier detail with purchase history.

**Response 200**:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "name": "Distribuidora Acuática",
    "contact_person": "Roberto Diaz",
    "phone": "+584125551234",
    "email": "ventas@acuatica.com",
    "address": "Av. Principal, Caracas",
    "notes": "Proveedor principal de accesorios",
    "recent_orders": [
      { "id": 1, "order_number": "OC-20260725-001", "status": "received", "total_amount": 400.00, "created_at": "2026-07-25T00:00:00" }
    ],
    "total_orders": 8,
    "total_purchased": 3200.00
  }
}
```

---

## Purchase Orders

### POST /purchase-orders

Create purchase order to supplier.

**Request**:
```json
{
  "supplier_id": 1,
  "items": [
    { "product_id": 1, "quantity": 50, "unit_cost": 8.00 }
  ],
  "expected_date": "2026-08-01",
  "notes": "Pedido mensual"
}
```

**Response 201**:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "order_number": "OC-20260725-001",
    "supplier": { "id": 1, "name": "Distribuidora Acuática" },
    "status": "pending",
    "total_amount": 400.00,
    "items_count": 1,
    "expected_date": "2026-08-01T00:00:00"
  },
  "message": "Orden de compra OC-20260725-001 creada exitosamente"
}
```

**Validations**:
- Only Admin or Receptionist can create purchase orders
- `supplier_id` must exist and be active
- Each item must have `product_id`, `quantity` > 0, `unit_cost` > 0
- `expected_date` must be ≥ today

---

### PUT /purchase-orders/{id}/receive

Mark purchase order as received and update stock.

**Response 200**:
```json
{
  "success": true,
  "data": {
    "order": { "id": 1, "status": "received", "received_at": "2026-07-30T14:00:00" },
    "stock_updates": [
      { "product_id": 1, "previous_stock": 25, "new_stock": 75, "quantity_added": 50 }
    ]
  }
}
```

**Validations**:
- Order must be in "pending" status
- Stock updated atomically within DB::transaction() (IV)

---

### GET /purchase-orders

List purchase orders with filters.

**Query params**: `page`, `per_page` (default 15), `status` (pending/received/cancelled), `supplier_id`, `date_from`, `date_to`

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "order_number": "OC-20260725-001",
        "supplier": { "id": 1, "name": "Distribuidora Acuática" },
        "status": "pending",
        "total_amount": 400.00,
        "expected_date": "2026-08-01T00:00:00",
        "items_count": 1,
        "registered_by": { "id": 1, "name": "Ana Garcia" },
        "created_at": "2026-07-25T10:00:00"
      }
    ],
    "summary": {
      "total_pending": 1200.00,
      "total_received": 3200.00,
      "total_cancelled": 400.00
    },
    "current_page": 1,
    "last_page": 2,
    "per_page": 15,
    "total": 25
  }
}
```

---

### PUT /purchase-orders/{id}/cancel

Cancel a pending purchase order (status transitions — FR-015).

**Request**:
```json
{
  "notes": "Proveedor canceló el pedido"
}
```

**Response 200**:
```json
{
  "success": true,
  "data": {
    "order": { "id": 1, "status": "cancelled", "notes": "Proveedor canceló el pedido" }
  },
  "message": "Orden de compra cancelada"
}
```

**Validations**:
- Order must be in "pending" status (cannot cancel received orders)
- Only Admin or user with purchase order permissions can cancel

---

## Inventory

### GET /inventory/movements

List inventory movements with filters.

**Query params**: `page`, `per_page` (default 15), `product_id`, `type`, `date_from`, `date_to`

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "product": { "id": 1, "name": "Gafas de Natación" },
        "type": "sale",
        "quantity": -2,
        "previous_stock": 25,
        "new_stock": 23,
        "reference": { "type": "sale", "id": 101 },
        "registered_by": { "name": "Ana Garcia" },
        "created_at": "2026-07-25T10:30:00"
      }
    ],
    "current_page": 1,
    "last_page": 5,
    "per_page": 15,
    "total": 150
  }
}
```

---

## Store Expenses

### POST /expenses

Register an operational expense for the store.

**Request**:
```json
{
  "cash_session_id": 1,
  "category": "suministros",
  "amount": 15.00,
  "description": "Bolsas plásticas para embalar",
  "notes": null
}
```

**Response 201**:
```json
{
  "success": true,
  "data": {
    "id": 30,
    "cash_session_id": 1,
    "category": "suministros",
    "amount": 15.00,
    "description": "Bolsas plásticas para embalar",
    "registered_by": { "id": 2, "name": "Luisa Fernandez" },
    "created_at": "2026-07-25T15:00:00"
  },
  "message": "Gasto registrado"
}
```

**Validations**:
- Cash session must be open
- Amount must be > 0 (stored as negative in cash_movements)

---

### GET /expenses

List store expenses with filters.

**Query params**: `page`, `per_page` (default 15), `category`, `date_from`, `date_to`, `cash_session_id`

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 30,
        "category": "suministros",
        "amount": 15.00,
        "description": "Bolsas plásticas para embalar",
        "cash_session": { "id": 1, "shift": "morning" },
        "registered_by": { "name": "Luisa Fernandez" },
        "created_at": "2026-07-25T15:00:00"
      }
    ],
    "summary": { "total_expenses": 180.00, "by_category": { "suministros": 80.00, "mantenimiento": 50.00, "servicios": 50.00 } },
    "current_page": 1,
    "last_page": 2,
    "per_page": 15,
    "total": 12
  }
}
```

---

## Product Categories

### GET /categories

List all product categories.

**Query params**: `page`, `per_page` (default 15), `search`

**Response 200**:
```json
{
  "success": true,
  "data": {
    "data": [
      {
        "id": 1,
        "name": "Accesorios",
        "products_count": 12,
        "is_active": true
      },
      {
        "id": 2,
        "name": "Equipamiento",
        "products_count": 8,
        "is_active": true
      }
    ],
    "current_page": 1,
    "last_page": 1,
    "per_page": 15,
    "total": 8
  }
}
```

---

### POST /categories

Create new product category (admin only).

**Request**:
```json
{
  "name": "Ropa de Playa"
}
```

**Response 201**:
```json
{
  "success": true,
  "data": { "id": 5, "name": "Ropa de Playa", "products_count": 0 },
  "message": "Categoría creada exitosamente"
}
```

**Validations**:
- Only Admin can manage categories
- Name must be unique
- Name must not be empty

---

### PUT /categories/{id}

Update product category (admin only).

**Request**:
```json
{
  "name": "Accesorios Náuticos"
}
```

**Response 200**:
```json
{
  "success": true,
  "data": { "id": 1, "name": "Accesorios Náuticos", "products_count": 12 },
  "message": "Categoría actualizada exitosamente"
}
```

**Validations**:
- Only Admin can manage categories
- Name must be unique (excluding current record)
- Name must not be empty

---

### DELETE /categories/{id}

Deactivate product category (soft delete — set `is_active = false`).

**Response 200**:
```json
{
  "success": true,
  "message": "Categoría desactivada"
}
```

**Validations**:
- Cannot deactivate if products are assigned to this category
- Must reassign products to another category first

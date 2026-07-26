# API Contract: Authentication

**Base URL**: `api/v1/auth`
**Auth**: Sanctum cookie-based SPA authentication

---

**Format Standards**:
- All timestamps in responses are ISO 8601: `YYYY-MM-DDTHH:MM:SS`
- Date-only fields (birth_date, start_date, etc.) return as `YYYY-MM-DDTHH:MM:SS` with time `00:00:00`
- Amounts are decimal numbers (e.g., `100.00`) without currency symbol in JSON. "Bs" only in user messages

## POST /login

Authenticate user and create session.

**Request**:
```json
{
  "email": "string",
  "password": "string"
}
```

**Response 200**:
```json
{
  "success": true,
  "data": {
    "user": {
      "id": 1,
      "person_id": 1,
      "email": "admin@academia.local",
      "role": "admin",
      "can_force_close_cash": true,
      "can_approve_discounts": true,
      "person": {
        "id": 1,
        "first_name": "Maria",
        "last_name": "Garcia",
        "ci": "1234567",
        "phone": "+584121234567"
      }
    }
  }
}
```

**Response 422**:
```json
{
  "success": false,
  "message": "Credenciales inválidas"
}
```

---

## POST /logout

Destroy current session.

**Headers**: `Authorization: Sanctum session cookie`

**Response 200**:
```json
{
  "success": true,
  "message": "Sesión cerrada"
}
```

---

## GET /user

Get current authenticated user.

**Headers**: `Authorization: Sanctum session cookie`

**Response 200**:
```json
{
  "success": true,
  "data": {
    "id": 1,
    "person_id": 1,
    "email": "admin@academia.local",
    "role": "admin",
    "can_force_close_cash": true,
    "can_approve_discounts": true,
    "can_login": true,
    "last_login_at": "2026-07-25T08:30:00",
    "person": {
      "id": 1,
      "first_name": "Maria",
      "last_name": "Garcia",
      "ci": "1234567",
      "phone": "+584121234567",
      "birth_date": "1985-03-15T00:00:00"
    }
  }
}
```

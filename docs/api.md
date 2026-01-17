# Food Delivery API (Laravel 12)

Base URL: `http://localhost:8000`

All protected endpoints require:

```
Authorization: Bearer <token>
Accept: application/json
```

## Auth

### POST /api/login (username or email)

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"username":"testuser","password":"password"}'
```

Email login still works:

```bash
curl -X POST http://localhost:8000/api/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"test@test.com","password":"password"}'
```

Example response:

```json
{
  "data": {
    "token": "1|exampletoken",
    "user": {
      "id": 1,
      "name": "Test User",
      "email": "test@test.com",
      "username": "testuser"
    }
  }
}
```

### GET /api/me

```bash
curl http://localhost:8000/api/me \
  -H "Authorization: Bearer <token>" \
  -H "Accept: application/json"
```

### POST /api/logout

```bash
curl -X POST http://localhost:8000/api/logout \
  -H "Authorization: Bearer <token>" \
  -H "Accept: application/json"
```

## Restaurants / Menus

### GET /api/restaurants

```bash
curl http://localhost:8000/api/restaurants \
  -H "Authorization: Bearer <token>" \
  -H "Accept: application/json"
```

Search by name, cuisine, or location:

```bash
curl "http://localhost:8000/api/restaurants?q=sushi" \
  -H "Authorization: Bearer <token>" \
  -H "Accept: application/json"
```

### GET /api/restaurants/{restaurant}/menus

```bash
curl http://localhost:8000/api/restaurants/1/menus \
  -H "Authorization: Bearer <token>" \
  -H "Accept: application/json"
```

Search menu items by name or description:

```bash
curl "http://localhost:8000/api/restaurants/1/menus?q=burger" \
  -H "Authorization: Bearer <token>" \
  -H "Accept: application/json"
```

### GET /api/restaurants/{restaurant}/reviews

```bash
curl http://localhost:8000/api/restaurants/1/reviews \
  -H "Authorization: Bearer <token>" \
  -H "Accept: application/json"
```

## Orders / Checkout

### GET /api/orders

```bash
curl http://localhost:8000/api/orders \
  -H "Authorization: Bearer <token>" \
  -H "Accept: application/json"
```

### POST /api/orders

```bash
curl -X POST http://localhost:8000/api/orders \
  -H "Authorization: Bearer <token>" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{
    "restaurant_id": 1,
    "address": "123 Main St, Springfield",
    "payment_method": "card",
    "items": [
      {"menu_id": 1, "quantity": 2, "customization": {"size": "large", "spice_level": "medium"}},
      {"menu_id": 2, "quantity": 1}
    ]
  }'
```

Example response:

```json
{
  "data": {
    "id": 1,
    "status": "confirmed",
    "order_status": "confirmed",
    "total_amount": "34.50",
    "address": "123 Main St, Springfield",
    "created_at": "2026-01-15T18:00:00.000000Z",
    "restaurant": {
      "id": 1,
      "name": "Acme Foods",
      "image_url": "https://picsum.photos/seed/restaurant-1/600/400",
      "location": "Springfield",
      "rating": "4.60"
    },
    "items": [
      {
        "id": 1,
        "menu_id": 1,
        "menu_name": "Spicy Burger",
        "quantity": 2,
        "unit_price": "12.00",
        "price": "12.00",
        "customization_selected": {"size": "large", "spice_level": "medium"}
      }
    ],
    "payment": {
      "payment_method": "card",
      "payment_status": "pending",
      "transaction_id": null,
      "amount": "34.50",
      "paid_at": null
    },
    "delivery": {
      "delivery_status": "assigned",
      "eta_minutes": 34,
      "estimated_time": "2026-01-15T18:34:00.000000Z",
      "actual_time": null,
      "driver": {
        "id": 1,
        "name": "Alex Driver",
        "phone": "+1555000001"
      },
      "driver_lat": "37.7749000",
      "driver_lng": "-122.4194000"
    },
    "review": null
  }
}
```

### GET /api/orders/{order}

```bash
curl http://localhost:8000/api/orders/1 \
  -H "Authorization: Bearer <token>" \
  -H "Accept: application/json"
```

## Tracking

### GET /api/orders/{order}/tracking

```bash
curl http://localhost:8000/api/orders/1/tracking \
  -H "Authorization: Bearer <token>" \
  -H "Accept: application/json"
```

Example response:

```json
{
  "data": {
    "order_id": 1,
    "order_status": "confirmed",
    "delivery_status": "on_the_way",
    "eta_minutes": 20,
    "estimated_time": "2026-01-15T18:20:00.000000Z",
    "driver_name": "Alex Driver",
    "driver_phone": "+1555000001",
    "driver_lat": "37.7752000",
    "driver_lng": "-122.4191000"
  }
}
```

## Reviews

### POST /api/reviews

```bash
curl -X POST http://localhost:8000/api/reviews \
  -H "Authorization: Bearer <token>" \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"order_id":1,"restaurant_id":1,"rating":5,"comment":"Great food!"}'
```

Notes:
- One review per order.
- Review submissions are limited to one every 10 minutes per user.

## Dev simulator

### POST /api/dev/orders/{order}/advance

```bash
curl -X POST http://localhost:8000/api/dev/orders/1/advance \
  -H "Authorization: Bearer <token>" \
  -H "Accept: application/json" \
  -H "X-DEV-KEY: <DEV_KEY>"
```

If `APP_ENV=local`, the `X-DEV-KEY` header is not required.

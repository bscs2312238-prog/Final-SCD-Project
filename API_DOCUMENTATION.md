# API Documentation - Laundry Shop

## Base URL
```
http://localhost:8000/api
```

## Authentication
For admin-only endpoints, you need to be authenticated as an admin user. The API uses session-based authentication (same as web routes).

## Response Format
All API responses follow this structure:
```json
{
    "success": true/false,
    "message": "Optional message",
    "data": {...}
}
```

## Products API

### Get All Products
**GET** `/api/products`

**Query Parameters:**
- `category_id` (optional) - Filter by category ID
- `search` (optional) - Search by product name
- `per_page` (optional) - Items per page (default: 15)

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Standard Wash & Fold",
            "description": "...",
            "price": "2.50",
            "category_id": 1,
            "image": "wash-fold-1.jpg",
            "stock": 999,
            "is_active": true,
            "category": {...}
        }
    ],
    "pagination": {
        "current_page": 1,
        "last_page": 1,
        "per_page": 15,
        "total": 9
    }
}
```

### Get Single Product
**GET** `/api/products/{id}`

**Response:**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "name": "Standard Wash & Fold",
        ...
    }
}
```

### Create Product (Admin Only)
**POST** `/api/products`

**Headers:**
- `Content-Type: application/json` or `multipart/form-data` (for image upload)

**Body:**
```json
{
    "name": "New Service",
    "description": "Service description",
    "price": 10.00,
    "category_id": 1,
    "stock": 100,
    "is_active": true,
    "image": "file" // if uploading image
}
```

**Response:**
```json
{
    "success": true,
    "message": "Product created successfully",
    "data": {...}
}
```

### Update Product (Admin Only)
**PUT** `/api/products/{id}`

**Body:** (all fields optional)
```json
{
    "name": "Updated Name",
    "price": 15.00,
    "is_active": false
}
```

### Delete Product (Admin Only)
**DELETE** `/api/products/{id}`

**Response:**
```json
{
    "success": true,
    "message": "Product deleted successfully"
}
```

## Categories API

### Get All Categories
**GET** `/api/categories`

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "Wash & Fold",
            "description": "...",
            "slug": "wash-fold",
            "products_count": 2,
            "products": [...]
        }
    ]
}
```

### Get Category with Products
**GET** `/api/categories/{id}`

**Query Parameters:**
- `per_page` (optional) - Items per page (default: 15)

**Response:**
```json
{
    "success": true,
    "category": {
        "id": 1,
        "name": "Wash & Fold",
        ...
    },
    "data": [...],
    "pagination": {...}
}
```

## Orders API (Admin Only)

### Get All Orders
**GET** `/api/orders`

**Query Parameters:**
- `status` (optional) - Filter by status (pending, processing, completed, cancelled)
- `customer_email` (optional) - Filter by customer email
- `per_page` (optional) - Items per page (default: 15)

**Response:**
```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "user_id": null,
            "customer_name": "John Doe",
            "customer_email": "john@example.com",
            "customer_phone": "1234567890",
            "customer_address": "123 Main St",
            "order_items": [...],
            "subtotal": "25.00",
            "tax": "2.50",
            "total": "27.50",
            "status": "pending",
            "notes": null,
            "created_at": "2025-12-19T10:00:00.000000Z"
        }
    ],
    "pagination": {...}
}
```

### Get Single Order
**GET** `/api/orders/{id}`

**Response:**
```json
{
    "success": true,
    "data": {
        "id": 1,
        ...
    }
}
```

### Update Order (Admin Only)
**PUT** `/api/orders/{id}`

**Body:**
```json
{
    "status": "processing",
    "notes": "Order is being processed"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Order updated successfully",
    "data": {...}
}
```

### Delete Order (Admin Only)
**DELETE** `/api/orders/{id}`

**Response:**
```json
{
    "success": true,
    "message": "Order deleted successfully"
}
```

## Error Responses

### 401 Unauthorized
```json
{
    "success": false,
    "message": "You must be logged in to access this resource."
}
```

### 403 Forbidden
```json
{
    "success": false,
    "message": "You do not have permission to access this resource."
}
```

### 404 Not Found
```json
{
    "success": false,
    "message": "Product not found"
}
```

## Example Usage

### Using cURL

**Get all products:**
```bash
curl http://localhost:8000/api/products
```

**Create product (with authentication):**
```bash
curl -X POST http://localhost:8000/api/products \
  -H "Content-Type: application/json" \
  -d '{
    "name": "New Service",
    "price": 10.00,
    "category_id": 1,
    "stock": 100
  }'
```

**Get orders with filter:**
```bash
curl http://localhost:8000/api/orders?status=pending
```

### Using JavaScript (Fetch API)

```javascript
// Get all products
fetch('http://localhost:8000/api/products')
  .then(response => response.json())
  .then(data => console.log(data));

// Create product
fetch('http://localhost:8000/api/products', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
  },
  body: JSON.stringify({
    name: 'New Service',
    price: 10.00,
    category_id: 1,
    stock: 100
  })
})
  .then(response => response.json())
  .then(data => console.log(data));
```

## Notes

1. **Authentication**: Admin-only endpoints require you to be logged in as an admin user via the web interface first (session-based auth).

2. **Image Uploads**: When creating/updating products with images, use `multipart/form-data` instead of `application/json`.

3. **Pagination**: All list endpoints support pagination. Use `per_page` parameter to control items per page.

4. **Filtering**: Products and Orders APIs support various query parameters for filtering results.

5. **Active Products**: Non-admin users will only see active products. Admins see all products.




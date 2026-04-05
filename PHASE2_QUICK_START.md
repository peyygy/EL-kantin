# PHASE 2 QUICK START CHECKLIST

## ✅ Completed in Phase 2

### Database Layer
- ✅ 16 database migrations created
- ✅ All tables with proper relationships
- ✅ Indexes for performance
- ✅ Foreign key constraints

### Models & ORM
- ✅ 15 model classes with relationships
- ✅ Business logic methods
- ✅ Type casting and validations
- ✅ Helper methods for complex operations

### Authentication
- ✅ JWT configuration files
- ✅ User registration endpoint
- ✅ User login with token generation
- ✅ Token refresh mechanism
- ✅ Logout functionality
- ✅ Current user retrieval

### API Controllers
- ✅ AuthController - 5 endpoints
- ✅ MenuController - 6 endpoints
- ✅ OrderController - 6 endpoints
- ✅ PaymentController - 6 endpoints
- ✅ Base response handler

### Authorization & Security
- ✅ Role-based access control
- ✅ Permission checkers
- ✅ Custom middleware
- ✅ Route protection

### Database Seeding
- ✅ Role seeder (3 roles)
- ✅ Permission seeder (20+ permissions)
- ✅ Role-permission associations

### Configuration
- ✅ Auth guard configuration
- ✅ JWT config file
- ✅ Environment variables setup
- ✅ Middleware registration
- ✅ API routes definition

---

## 📌 ONE-TIME SETUP COMMANDS

Run these once after cloning/extracting:

```bash
# 1. Install dependencies
composer install

# 2. Generate app key
php artisan key:generate

# 3. Generate JWT secret
php artisan jwt:secret

# 4. Create database
# In MySQL: CREATE DATABASE kantinfood;

# 5. Run migrations
php artisan migrate

# 6. Seed initial data
php artisan db:seed --class=RolePermissionSeeder

# 7. Start server
php artisan serve
```

---

## 🎯 Development Workflow

### For Testing API

1. **Start Server**
   ```bash
   php artisan serve
   ```

2. **Use Postman/Insomnia**
   - Import API collection
   - Set base URL: `http://localhost:8000/api`

3. **Test Registration**
   ```bash
   curl -X POST http://localhost:8000/api/auth/register \
     -H "Content-Type: application/json" \
     -d '{
       "name": "John Doe",
       "email": "john@example.com",
       "password": "password123",
       "password_confirmation": "password123",
       "role": "siswa"
     }'
   ```

4. **Test Login**
   ```bash
   curl -X POST http://localhost:8000/api/auth/login \
     -H "Content-Type: application/json" \
     -d '{
       "email": "john@example.com",
       "password": "password123"
     }'
   ```

5. **Use Token for Protected Routes**
   ```bash
   curl -X GET http://localhost:8000/api/menus \
     -H "Authorization: Bearer {your_jwt_token}"
   ```

---

## 🔧 Common Tasks

### Create New Admin User
```php
// In tinker or controller
$admin = User::create([
    'name' => 'Admin Kantin',
    'email' => 'admin@kantin.com',
    'password' => bcrypt('password123'),
    'role_id' => Role::where('name', 'admin_kantin')->first()->id,
    'canteen_id' => 1,
    'status' => 'active',
]);
```

### Add Menu Item
```php
$menu = Menu::create([
    'canteen_id' => 1,
    'category_id' => 1,
    'name' => 'Nasi Goreng',
    'price' => 15000,
    'stock_available' => 50,
    'status' => 'active',
]);
```

### Process Payment
```php
$user = User::find(1);
$order = Order::find(1);
$balance = $user->balance;
$balance->debit($order->total_price, $order->id, 'order');
```

---

## 📊 File Structure Reference

```
Controllers:  app/Http/Controllers/Api/*.php
Models:       app/Models/*.php
Migrations:   database/migrations/*.php
Seeders:      database/seeders/*.php
Middleware:   app/Http/Middleware/*.php
Routes:       routes/api.php
Config:       config/{auth,jwt}.php
```

---

## 🔐 Token Management

### Get New Token
```
POST /api/auth/refresh
Authorization: Bearer {current_token}
```

### Token Structure
```
Header:    {
  "alg": "HS256",
  "typ": "JWT"
}

Payload:   {
  "sub": 1,
  "iat": 1703001234,
  "exp": 1703004834,
  "user_id": 1,
  "email": "user@example.com"
}

Signature: (HMAC-SHA256 signed)
```

---

## 📈 Database Initialization Sequence

1. **Migrations Run** (creates tables)
   - roles → permissions → role_permission
   - canteens → categories → menus
   - users → orders → order_items
   - payments → notifications
   - user_balances → balance_transactions
   - stock_history → sales_reports
   - system_settings

2. **Seeders Run** (populates data)
   - Create 3 roles
   - Create 20+ permissions
   - Link permissions to roles

3. **Manual Data Entry**
   - Create canteens
   - Create admin users
   - Create categories
   - Add menu items

---

## ⚡ Performance Tips

### Indexes
All critical queries have indexes:
- users(email) - for login
- orders(user_id, status) - for order queries
- menus(canteen_id, status) - for menu listing
- order_items(order_id) - for order details

### N+1 Query Prevention
Use eager loading:
```php
Order::with(['items.menu', 'user', 'canteen'])->get();
```

### Pagination
Always paginate large result sets:
```php
Menu::paginate(15); // Returns 15 items per page
```

---

## 🚨 Error Codes Overview

| Code | Meaning |
|------|---------|
| 200  | Success |
| 201  | Created |
| 400  | Bad Request |
| 401  | Unauthorized |
| 403  | Forbidden |
| 404  | Not Found |
| 422  | Validation Failed |
| 500  | Server Error |

---

## 📚 Next Phase Preview (Phase 3)

What comes next:
1. Balance Management API
2. Dashboard Endpoints
3. Advanced Filtering
4. Real-time Notifications
5. File Upload Handling
6. Analytics API
7. Mobile App Integration
8. Comprehensive Testing

---

## 🆘 Quick Help

**Issue**: Token expired  
**Fix**: Call `/api/auth/refresh`

**Issue**: 401 Unauthorized  
**Fix**: Check token in Authorization header

**Issue**: Database connection error  
**Fix**: Verify DB credentials in `.env`

**Issue**: Middleware not working  
**Fix**: Check route definition has middleware

---

**Ready for Phase 3!** 🚀

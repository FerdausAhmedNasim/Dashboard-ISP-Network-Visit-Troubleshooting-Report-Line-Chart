# Laravel User Seeder - README

## 📌 Overview
This README documents the user seeding implementation for a Laravel application with role-based access control (RBAC).

## 📂 Code Location
Typically found in: `database/seeders/DatabaseSeeder.php` or a dedicated `UserSeeder.php`

## 👥 User Roles Created

### 1. **Super Admin**
- **Email:** superadmin@example.com
- **Name:** Super Admin
- **Password:** password123
- **Role:** super-admin
- **Permissions:** Full system access

### 2. **Admin**
- **Email:** admin@example.com
- **Name:** Admin User
- **Password:** password123
- **Role:** admin
- **Permissions:** Administrative privileges (limited compared to super-admin)

### 3. **Regular User**
- **Email:** user@example.com
- **Name:** Normal User
- **Password:** password123
- **Role:** user
- **Permissions:** Basic user access

## 🛠️ Technical Implementation

### Method Used: `updateOrCreate()`
```php
User::updateOrCreate(
    ['email' => 'email@example.com'], // Search criteria
    [
        // Attributes to update/create
        'name' => 'User Name',
        'password' => Hash::make('password123'),
        'role' => 'role-name',
    ]
);
```

### Key Features:
- **Idempotent:** Safe to run multiple times (won't create duplicates)
- **Update Capability:** Updates existing users if email matches
- **Password Security:** Uses Laravel's `Hash::make()` for secure password hashing

## 🚀 Usage Instructions

### 1. **Running the Seeder**
```bash
# Run all seeders
php artisan db:seed

# Run specific seeder (if using UserSeeder)
php artisan db:seed --class=UserSeeder

# Refresh database and seed
php artisan migrate:fresh --seed
```

### 2. **Testing Credentials**
Use these credentials to log in after seeding:

| Role | Email | Password |
|------|-------|----------|
| Super Admin | superadmin@example.com | password123 |
| Admin | admin@example.com | password123 |
| User | user@example.com | password123 |

## ⚠️ Security Notes

### 🔒 **IMPORTANT: Change Passwords in Production**
```php
// Before deployment, change to strong passwords:
'password' => Hash::make('StrongP@ssw0rd!2024')
```

### 🛡️ **Recommended Production Practices:**
1. **Use Environment Variables:**
```php
'password' => Hash::make(env('SUPERADMIN_PASSWORD', 'fallback-password'))
```

2. **Create Custom Passwords:**
```php
// Generate random password
$password = Str::random(12);
// Log/email this password securely
```

3. **Remove Default Users in Production:**
   - Consider removing or disabling the default users
   - Use admin registration flow instead

## 🔧 Customization

### Adding More Users:
```php
User::updateOrCreate(
    ['email' => 'newuser@example.com'],
    [
        'name' => 'New User',
        'password' => Hash::make('newpassword123'),
        'role' => 'custom-role',
    ]
);
```

### Adding Additional Fields:
```php
User::updateOrCreate(
    ['email' => 'user@example.com'],
    [
        'name' => 'Normal User',
        'password' => Hash::make('password123'),
        'role' => 'user',
        'phone' => '+1234567890', // Additional field
        'department' => 'Engineering', // Additional field
        'is_active' => true, // Additional field
    ]
);
```

## 📝 Best Practices

### 1. **Create Dedicated Seeder**
```bash
php artisan make:seeder UserSeeder
```

### 2. **Use Faker for Development**
```php
use Faker\Factory;

// In your seeder
$faker = Factory::create();

User::create([
    'name' => $faker->name,
    'email' => $faker->unique()->safeEmail,
    'password' => Hash::make('password'),
    'role' => 'user',
]);
```

### 3. **Add Role Validation**
Consider creating a roles table or using packages:
- `spatie/laravel-permission`
- Or implement enum for roles:
```php
// In User model
const ROLES = ['super-admin', 'admin', 'user'];
```

## 🧪 Testing

### Verify Seeder Execution:
```bash
# Check if users were created
php artisan tinker
>>> User::count() // Should return 3
>>> User::pluck('email', 'role')
```

### Login Test:
1. Run the seeder
2. Visit login page
3. Test each role's credentials
4. Verify role-based redirections

## 📁 File Structure Recommendation
```
database/
├── seeders/
│   ├── DatabaseSeeder.php
│   ├── UserSeeder.php
│   └── RoleSeeder.php (optional)
└── factories/
    └── UserFactory.php
```

## 🚨 Troubleshooting

### Common Issues:
1. **"Class User not found"**
   ```php
   use App\Models\User; // Add this at the top
   ```

2. **Password not hashing**
   ```php
   use Illuminate\Support\Facades\Hash; // Ensure Hash facade is imported
   ```

3. **Duplicate entries**
   - `updateOrCreate()` prevents this
   - Check your email field is unique in migration

4. **Roles not working**
   - Ensure middleware/routes are configured for roles
   - Check role column exists in users table

## 🔄 Version Information
- **Laravel Version:** 8.x or higher (Hash facade available)
- **PHP Version:** 7.3 or higher
- **Database:** MySQL/PostgreSQL/SQLite compatible

---

## 📄 License & Disclaimer
**⚠️ Warning:** Default passwords are for development only. Always use strong, unique passwords in production environments.

**Note:** Adjust the role names and permissions according to your application's authorization logic.
# Fleet Management SaaS

A comprehensive multi-tenant fleet management system with subscription billing, plan enforcement, and automated payment processing.

## Features Implemented

### 1. Super Admin Dashboard
- **Tenant Growth Chart**: Displays last 12 months of tenant growth with month-only labels (e.g., "Jan", "Feb")
- **Payment Failures Tracking**: Shows actual failed payments from payment gateway (no mock data)
- **Real-time Statistics**: Active tenants, suspended accounts, revenue tracking

### 2. Tenant Management
- Complete list of all registered tenants
- Tenant status tracking (active, suspended, inactive)
- Detailed tenant views with user lists and subscription information

### 3. User Management
- Comprehensive list of all users in the system
- Role-based filtering (super admin, tenant admin, regular user)
- User statistics and analytics

### 4. Subscription Management & Billing Logic

#### Subscription Display
- **New Headers**: "Next Billing" and "Trial Ends" date columns
- **Free Subscriptions**: Show only Start Date (no End Date)
- **Paid Subscriptions**:
  - Start Date: When subscription was created
  - Next Billing Date: One month from Start Date

#### Automated Billing Process
1. **Invoice Generation**: System auto-generates invoices 7 days before Next Billing Date
2. **Payment Notification**: Email sent to client when invoice is created
3. **Successful Payment**: Next Billing Date increments by one month automatically
4. **Failed/Missed Payment**:
   - Account is auto-suspended when billing date passes without payment
   - Email notification sent to client about suspension

### 5. Plan Enforcement
- **Real-time Limit Checking**: All plan limits enforced across the system
- **Resource Quotas**: Users, vehicles, drivers, routes limits per plan
- **Immediate Updates**: Plan configuration changes applied instantly to all tenants
- **Cache Management**: Automatic cache clearing when plans are updated

## Technical Implementation

### Architecture
- **Framework**: Laravel 11
- **Multi-tenancy**: Tenant isolation with tenant_id foreign keys
- **Authentication**: Role-based access control (super_admin, tenant_admin, user)
- **Queue System**: Database-driven job processing
- **Caching**: Database cache with automatic invalidation

### Key Components

#### Models
- `Tenant`: Tenant accounts with suspension capabilities
- `User`: Users with role-based permissions
- `Plan`: Subscription plans with feature limits
- `Subscription`: Tenant subscriptions with billing logic
- `Invoice`: Auto-generated invoices
- `Payment`: Payment tracking
- `PaymentFailure`: Failed payment tracking from gateway

#### Services
- `PaymentService`: Handles payment processing, success/failure webhooks
- `PlanEnforcementService`: Enforces plan limits and quotas

#### Automated Jobs
- `GenerateInvoicesCommand`: Generates invoices 7 days before billing (runs daily)
- `ProcessSubscriptionBillingCommand`: Processes billing and updates dates (runs daily)
- `SuspendOverdueSubscriptionsCommand`: Suspends accounts with overdue payments (runs daily)

#### Middleware
- `SuperAdminMiddleware`: Restricts access to super admin only
- `TenantMiddleware`: Sets tenant context
- `EnforcePlanLimits`: Blocks actions that exceed plan limits

### API Endpoints
- `/api/super-admin/dashboard/tenant-growth`: Returns last 12 months of tenant data
- `/api/super-admin/dashboard/payment-failures`: Returns actual payment failures from gateway
- `/api/webhooks/payment`: Payment gateway webhook handler

### Views
All views built with Tailwind CSS and Chart.js:
- Dashboard with interactive charts
- Tenant management with full details
- User management with role filtering
- Subscriptions with billing logic display
- Plan configuration with enforcement info

## Setup Instructions

1. **Install Dependencies**
   ```bash
   composer install
   ```

2. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

3. **Configure Database**
   Update `.env` with your database credentials

4. **Run Migrations**
   ```bash
   php artisan migrate
   ```

5. **Start Queue Worker**
   ```bash
   php artisan queue:work
   ```

6. **Schedule Cron Job**
   Add to crontab:
   ```
   * * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
   ```

## Billing Logic Flow

1. Tenant subscribes to a paid plan
2. Subscription created with `next_billing_date` = `start_date` + 1 month
3. 7 days before billing date: Invoice auto-generated and email sent
4. On billing date:
   - If payment successful: `next_billing_date` incremented by 1 month
   - If payment fails/missed: Account suspended + email notification

## Plan Enforcement

All plan limits are enforced in real-time:
- Tenants cannot exceed max_users, max_vehicles, max_drivers, max_routes
- Plan changes applied immediately to all existing tenants
- Cache automatically cleared when configuration changes

## Payment Gateway Integration

The system integrates with payment gateways via webhooks:
- `payment.succeeded`: Processes successful payment
- `payment.failed`: Records failure and notifies tenant

Configure webhook URL in your payment gateway settings:
```
https://yourdomain.com/api/webhooks/payment
```

## Security

- All super admin routes protected by `SuperAdminMiddleware`
- CSRF protection on all forms
- SQL injection prevention via Eloquent ORM
- Secure password hashing with bcrypt

## License

Proprietary - All rights reserved

# Manpower Security System  
**Web-only version – Laravel MVC**

## Project Name  
Manpower Security System (Web Portal)

## Current Date  
March 2025

## Project Type  
Web Application (Laravel 11/12 recommended)

## Objective  
Digitize core operations of a security manpower agency:  
- Manage security guards, supervisors, clients/sites  
- Handle shift scheduling and attendance  
- Allow real-time visibility for clients  
- Keep implementation cost-effective and maintainable

## Target Users & Roles

| Role              | Access Level          | Main Responsibilities / Views                     |
|-------------------|-----------------------|----------------------------------------------------|
| Super Admin       | Full                  | Manage everything: users, guards, sites, reports   |
| Supervisor / Admin| High                  | Manage guards, shifts, attendance, incidents       |
| Customer / Client | Restricted            | View own sites, guards, attendance, incidents      |
| Security Guard    | Very limited          | Web-based check-in/out + submit basic incidents    |

## Technology Stack (2025 recommendation)

- **Backend**: Laravel 13 (MVC)
- **Frontend**: 
  - Blade + Bootstrap CSS (recommended)
- **Database**: MySQL 8+
- **Authentication**: Laravel Sanctum (if API needed later) + laravel build in auth  + custom permission modules multiple guards + custom ui attractive
- **File uploads**: Laravel Storage (local or S3 for photos)
- **Notifications**: Database + optional email (Mailgun / SMTP) + push notifications (optional, for future mobile app)

## Core Modules & Features

### 1. Authentication & Profile

- Login (email + password or mobile number + otp) 
- Password reset
- Role-based authorization (Gates / Policies recommended)
- Profile (basic: name, phone, photo, emergency contact)

### 2. Guard Management

- CRUD guards
- Fields: name, employee code, phone, photo, address, ID proof type/number, emergency contact, status (active/inactive/terminated), joining date
- Assign guard to one or multiple sites (many-to-many) if specific date needed then use pivot table with date field

### 3. Client / Customer Management

- CRUD clients
- Fields: company name, contact person, phone, email, address, billing details, status
- Each client can have multiple sites/locations

### 4. Site / Location Management

- CRUD sites
- Fields: site name, address, client_id, supervisor in charge, geo location (optional), shift patterns, required guards count

### 5. Shift & Roster Management

- Create weekly/monthly roster
- Assign guards to site + shift (time slot)
- Support multiple shifts per day per site
- Copy previous week roster (helper feature)

### 6. Attendance (Web Check-in / Check-out)

- Guard logs in → sees today's assigned site(s) & shift(s)
- One-click Check-in / Check-out per shift
- Record: timestamp, IP address, optional geolocation (browser), device info
- Late / early / miss punch flagging (configurable grace time)

### 7. Incident Reporting (Basic)

- Guard can submit incident from web
- Fields: title, description, occurred_at, site_id, severity (low/medium/high), photo upload (1–3 images)
- Admin can add comment / mark as resolved

### 8. Client Dashboard (Restricted Area)

- View list of their sites
- For each site:
  - Current on-duty guards (real-time)
  - Today's attendance summary
  - Recent incidents (paginated)
- Download basic monthly attendance PDF (optional – use barryvdh/laravel-dompdf)

### 9. Admin / Supervisor Dashboard

- Overview cards:
  - Total active guards
  - Guards currently on duty
  - Sites with missing attendance today
  - Open incidents
- Quick links to: guards, sites, roster, attendance log, incidents

### 10. Reports (Basic – exportable to CSV / PDF)

- Daily attendance report (per site / per client)
- Monthly attendance summary
- Guard deployment history
- Incident log (filter by date, site, severity)

## Suggested Database Structure (Main Tables)

```text
users                       → all people (guards, admins, clients)
roles / permissions         → Spatie or custom
guards                      → extra guard-specific fields (employee_code, id_proof, etc.)
clients                     → company records
sites                       → locations / posts
site_guard                  → pivot (many-to-many guard ↔ site)
shifts                      → master shift types (morning, night, etc.)
rosters                     → daily assignment (guard + site + date + shift)
attendances                 → check-in / check-out records
incidents                   → reports from guards
incident_photos             → one-to-many with incidents
incident_comments           → admin replies / notes
## Environment / CLI (use php84)



Use `php84` instead of `php` and `php84 composer.phar` instead of `composer` in all CLI examples:
```

```text
Guards → only see their own attendance + submit incidents
Clients → only see data related to their client_id
Use Laravel Policies + Middleware for protection
Strongly consider tenant_id or client_id scope on queries for clients
```

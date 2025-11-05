# Vigil Frontend v2 API Documentation

This document describes the REST API endpoints provided by the Vigil Frontend v2 application, a server monitoring and management system.

## Base URL

All API endpoints use the following base URL:

```
/api/v1
```

## Authentication

The API uses bearer token authentication with Laravel Sanctum.

### Obtaining an Access Token

To authenticate with the API, you must first obtain a token by logging in:

```
POST /api/v1/login
```

**Request Body:**
```json
{
  "email": "user@example.com",
  "password": "your_password"
}
```

**Response:**
```json
{
  "token": "your-access-token",
  "user": {
    "id": 1,
    "name": "User Name",
    "email": "user@example.com",
    "role": "admin",
    "is_active": true,
    "company": {
      "id": 1,
      "name": "Company Name",
      "description": "Company Description",
      "is_active": true
    },
    "last_login_at": "2023-10-15 14:30:00",
    "password_changed_at": "2023-09-01 10:00:00",
    "password_expires_at": "2023-11-16 10:00:00",
    "created_at": "2023-01-01 00:00:00",
    "updated_at": "2023-10-15 14:30:00"
  }
}
```

### Using Your Token

Include the token in the Authorization header of all protected API requests:

```
Authorization: Bearer your-access-token
```

### Password Expiry

If your password has expired, the login response will indicate this:

```json
{
  "message": "Password expired",
  "requires_password_change": true,
  "user_id": 1
}
```

## Error Handling

The API uses standard HTTP status codes:

- `200 OK`: Successful request
- `201 Created`: Resource was successfully created
- `400 Bad Request`: Invalid request parameters
- `401 Unauthorized`: Authentication failed or token expired
- `403 Forbidden`: Insufficient permissions
- `404 Not Found`: Resource not found
- `422 Unprocessable Entity`: Validation error
- `500 Server Error`: Internal server error

Error responses include a message and, for validation errors, specific field errors:

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["The email has already been taken."]
  }
}
```

## API Endpoints

### Authentication

#### Login
```
POST /api/v1/login
```

**Request Body:**
```json
{
  "email": "user@example.com",
  "password": "your_password"
}
```

#### Logout
```
POST /api/v1/logout
```

#### Change Password
```
POST /api/v1/change-password
```

**Request Body:**
```json
{
  "current_password": "your_current_password",
  "new_password": "your_new_password",
  "new_password_confirmation": "your_new_password"
}
```

### User Management

#### List Users
```
GET /api/v1/users
```

**Query Parameters:**
- `search`: Search term for name or email
- `company_id`: Filter by company ID
- `role`: Filter by role
- `is_active`: Filter by active status
- `page`: Page number for pagination
- `per_page`: Number of items per page

#### Get User
```
GET /api/v1/users/{id}
```

#### Create User
```
POST /api/v1/users
```

**Request Body:**
```json
{
  "name": "User Name",
  "email": "user@example.com",
  "password": "password",
  "password_confirmation": "password",
  "role": "user",
  "company_id": 1,
  "is_active": true
}
```

#### Update User
```
PUT /api/v1/users/{id}
```

**Request Body:**
```json
{
  "name": "User Name",
  "email": "user@example.com",
  "role": "user",
  "company_id": 1,
  "is_active": true
}
```

#### Delete User
```
DELETE /api/v1/users/{id}
```

#### Toggle User Status
```
POST /api/v1/users/{id}/toggle-status
```

#### Reset User Password
```
POST /api/v1/users/{id}/reset-password
```

### Company Management

#### List Companies
```
GET /api/v1/companies
```

**Query Parameters:**
- `search`: Search term for name
- `is_active`: Filter by active status
- `page`: Page number for pagination
- `per_page`: Number of items per page

#### Get Company
```
GET /api/v1/companies/{id}
```

#### Create Company
```
POST /api/v1/companies
```

**Request Body:**
```json
{
  "name": "Company Name",
  "description": "Company Description",
  "is_active": true
}
```

#### Update Company
```
PUT /api/v1/companies/{id}
```

**Request Body:**
```json
{
  "name": "Company Name",
  "description": "Company Description",
  "is_active": true
}
```

#### Delete Company
```
DELETE /api/v1/companies/{id}
```

#### Toggle Company Status
```
POST /api/v1/companies/{id}/toggle-status
```

### License Management

#### List Licenses
```
GET /api/v1/licenses
```

**Query Parameters:**
- `company_id`: Filter by company ID
- `is_valid`: Filter by validity status
- `page`: Page number for pagination
- `per_page`: Number of items per page

#### Get License
```
GET /api/v1/licenses/{id}
```

#### Create License
```
POST /api/v1/licenses
```

**Request Body:**
```json
{
  "company_id": 1,
  "license_key": "LICENSE-KEY-123456",
  "start_date": "2023-01-01",
  "end_date": "2024-01-01",
  "is_valid": true
}
```

#### Update License
```
PUT /api/v1/licenses/{id}
```

**Request Body:**
```json
{
  "company_id": 1,
  "license_key": "LICENSE-KEY-123456",
  "start_date": "2023-01-01",
  "end_date": "2024-01-01",
  "is_valid": true
}
```

#### Delete License
```
DELETE /api/v1/licenses/{id}
```

#### Validate License
```
POST /api/v1/licenses/validate
```

**Request Body:**
```json
{
  "license_key": "LICENSE-KEY-123456"
}
```

### Server Type Management

#### List Server Types
```
GET /api/v1/server-types
```

**Query Parameters:**
- `search`: Search term for name
- `is_active`: Filter by active status
- `page`: Page number for pagination
- `per_page`: Number of items per page

#### Get Server Type
```
GET /api/v1/server-types/{id}
```

#### Create Server Type
```
POST /api/v1/server-types
```

**Request Body:**
```json
{
  "name": "Production",
  "description": "Production server environment",
  "is_active": true
}
```

#### Update Server Type
```
PUT /api/v1/server-types/{id}
```

**Request Body:**
```json
{
  "name": "Production",
  "description": "Production server environment",
  "is_active": true
}
```

#### Delete Server Type
```
DELETE /api/v1/server-types/{id}
```

#### Toggle Server Type Status
```
POST /api/v1/server-types/{id}/toggle-status
```

### App Type Management

#### List App Types
```
GET /api/v1/app-types
```

**Query Parameters:**
- `search`: Search term for name
- `is_active`: Filter by active status
- `page`: Page number for pagination
- `per_page`: Number of items per page

#### Get App Type
```
GET /api/v1/app-types/{id}
```

#### Create App Type
```
POST /api/v1/app-types
```

**Request Body:**
```json
{
  "name": "Oracle",
  "description": "Oracle database",
  "is_active": true
}
```

#### Update App Type
```
PUT /api/v1/app-types/{id}
```

**Request Body:**
```json
{
  "name": "Oracle",
  "description": "Oracle database",
  "is_active": true
}
```

#### Delete App Type
```
DELETE /api/v1/app-types/{id}
```

#### Toggle App Type Status
```
POST /api/v1/app-types/{id}/toggle-status
```

### Server Management

#### List Servers
```
GET /api/v1/servers
```

**Query Parameters:**
- `search`: Search term for hostname or IP address
- `company_id`: Filter by company ID
- `server_type_id`: Filter by server type ID
- `app_type_id`: Filter by app type ID
- `role`: Filter by server role (DC, DR, STANDALONE)
- `page`: Page number for pagination
- `per_page`: Number of items per page

#### Get Server
```
GET /api/v1/servers/{id}
```

#### Create Server
```
POST /api/v1/servers
```

**Request Body:**
```json
{
  "company_id": 1,
  "hostname": "server-hostname",
  "ip_address": "192.168.1.1",
  "role": "DC",
  "app_type_id": 1,
  "server_type_id": 1,
  "comment": "Server comment",
  "owner_name": "Server Owner",
  "owner_mobile": "1234567890",
  "owner_email": "owner@example.com"
}
```

#### Update Server
```
PUT /api/v1/servers/{id}
```

**Request Body:**
```json
{
  "company_id": 1,
  "hostname": "server-hostname",
  "ip_address": "192.168.1.1",
  "role": "DC",
  "app_type_id": 1,
  "server_type_id": 1,
  "comment": "Server comment",
  "owner_name": "Server Owner",
  "owner_mobile": "1234567890",
  "owner_email": "owner@example.com"
}
```

#### Delete Server
```
DELETE /api/v1/servers/{id}
```

#### Get Pairable Servers
```
GET /api/v1/pairable-servers
```

**Query Parameters:**
- `company_id`: Filter by company ID

### Server Pair Management

#### List Server Pairs
```
GET /api/v1/server-pairs
```

**Query Parameters:**
- `company_id`: Filter by company ID
- `page`: Page number for pagination
- `per_page`: Number of items per page

#### Get Server Pair
```
GET /api/v1/server-pairs/{id}
```

#### Create Server Pair
```
POST /api/v1/server-pairs
```

**Request Body:**
```json
{
  "company_id": 1,
  "dc_server_id": 1,
  "dr_server_id": 2,
  "ports_diff_enabled": true,
  "filescan_diff_enabled": true,
  "services_diff_enabled": true
}
```

#### Update Server Pair
```
PUT /api/v1/server-pairs/{id}
```

**Request Body:**
```json
{
  "company_id": 1,
  "dc_server_id": 1,
  "dr_server_id": 2,
  "ports_diff_enabled": true,
  "filescan_diff_enabled": true,
  "services_diff_enabled": true
}
```

#### Delete Server Pair
```
DELETE /api/v1/server-pairs/{id}
```

### Server Port Management

#### List Server Ports
```
GET /api/v1/server-ports
```

**Query Parameters:**
- `server_id`: Filter by server ID
- `port_type`: Filter by port type
- `page`: Page number for pagination
- `per_page`: Number of items per page

#### Get Server Port
```
GET /api/v1/server-ports/{id}
```

#### Create Server Port
```
POST /api/v1/server-ports
```

**Request Body:**
```json
{
  "server_id": 1,
  "port_number": 80,
  "port_type": "TCP",
  "description": "Web server port"
}
```

#### Update Server Port
```
PUT /api/v1/server-ports/{id}
```

**Request Body:**
```json
{
  "server_id": 1,
  "port_number": 80,
  "port_type": "TCP",
  "description": "Web server port"
}
```

#### Delete Server Port
```
DELETE /api/v1/server-ports/{id}
```

### File Scan Management

#### List File Scans
```
GET /api/v1/file-scans
```

**Query Parameters:**
- `server_id`: Filter by server ID
- `is_critical`: Filter by critical status
- `is_excluded`: Filter by excluded status
- `page`: Page number for pagination
- `per_page`: Number of items per page

#### Get File Scan
```
GET /api/v1/file-scans/{id}
```

#### Create File Scan
```
POST /api/v1/file-scans
```

**Request Body:**
```json
{
  "server_id": 1,
  "path": "/var/log",
  "is_excluded": false,
  "is_critical": true,
  "description": "Log directory scan"
}
```

#### Update File Scan
```
PUT /api/v1/file-scans/{id}
```

**Request Body:**
```json
{
  "server_id": 1,
  "path": "/var/log",
  "is_excluded": false,
  "is_critical": true,
  "description": "Log directory scan"
}
```

#### Delete File Scan
```
DELETE /api/v1/file-scans/{id}
```

### Service Management

#### List Services
```
GET /api/v1/services
```

**Query Parameters:**
- `server_id`: Filter by server ID
- `service_type`: Filter by service type
- `page`: Page number for pagination
- `per_page`: Number of items per page

#### Get Service
```
GET /api/v1/services/{id}
```

#### Create Service
```
POST /api/v1/services
```

**Request Body:**
```json
{
  "server_id": 1,
  "service_name": "nginx",
  "service_type": "systemd",
  "description": "Web server service"
}
```

#### Update Service
```
PUT /api/v1/services/{id}
```

**Request Body:**
```json
{
  "server_id": 1,
  "service_name": "nginx",
  "service_type": "systemd",
  "description": "Web server service"
}
```

#### Delete Service
```
DELETE /api/v1/services/{id}
```

### System Settings

#### List System Settings
```
GET /api/v1/system-settings
```

#### Get System Setting
```
GET /api/v1/system-settings/{key}
```

#### Update System Setting
```
PUT /api/v1/system-settings/{key}
```

**Request Body:**
```json
{
  "value": "setting_value",
  "description": "Setting description"
}
```

#### Get Password Policy
```
GET /api/v1/system-settings/password-policy/settings
```

#### Update Password Policy
```
PUT /api/v1/system-settings/password-policy/settings
```

**Request Body:**
```json
{
  "password_expiry_days": 45,
  "password_history_count": 3,
  "min_password_length": 8,
  "require_uppercase": true,
  "require_lowercase": true,
  "require_number": true,
  "require_special_char": true
}
```

## Pagination

List endpoints support pagination. By default, the API returns 15 items per page. You can customize pagination using these query parameters:

- `page`: The page number (default: 1)
- `per_page`: Number of items per page (default: 15)

Paginated responses follow this format:

```json
{
  "data": [
    // array of items
  ],
  "links": {
    "first": "http://example.com/api/v1/resource?page=1",
    "last": "http://example.com/api/v1/resource?page=5",
    "prev": null,
    "next": "http://example.com/api/v1/resource?page=2"
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 5,
    "links": [
      // pagination links
    ],
    "path": "http://example.com/api/v1/resource",
    "per_page": 15,
    "to": 15,
    "total": 75
  }
}
```

## Data Filtering and Searching

Many list endpoints support filtering and searching:

- `search`: A general search term (typically matches against name, title, or other primary fields)
- Specific field filters: Many endpoints support filtering by related fields (like `company_id`, `server_id`, etc.)
- Status filters: Most resources support filtering by status fields (like `is_active`, `is_valid`, etc.)

## Rate Limiting

API requests are subject to rate limiting to prevent abuse. Current limits are:

- 60 requests per minute for authenticated users
- 5 requests per minute for unauthenticated requests 
# ARCHITECTURE.md - CrunchBox Customer Loyalty Rewards System

## 1. Project Overview

CrunchBox is a web-based Customer Loyalty and Rewards Management System developed for a hypothetical biscuit and snacks manufacturing factory.

The application allows customers to verify their purchases using unique product codes and uploaded bills. After admin approval, customers receive reward points that can be redeemed for available rewards.

The system has two main user roles:

- **Admin:** Manages products, customers, product codes, purchase verification, rewards, and reports.
- **Customer:** Verifies purchases, earns points, views purchase history, and redeems rewards.

---

## 2. Technology Stack and Reasons for Selection

| Technology | Purpose | Reason for Selection |
|---|---|---|
| HTML5 | Frontend structure | Provides the basic structure of web pages. |
| CSS3 | Styling | Used to customize the application's appearance. |
| Bootstrap 5 | UI framework | Helps create responsive layouts and reusable UI components. |
| JavaScript | Client-side functionality | Provides interactive elements and client-side behavior. |
| PHP | Backend development | Handles authentication, business logic, form submissions, and database operations. |
| MySQL | Database | Stores users, products, product codes, claims, points, and rewards. |
| PDO | Database connectivity | Provides prepared statements and exception-based database error handling. |
| XAMPP | Local server environment | Provides Apache, PHP, and MySQL for local development. |

### Why this stack?

The selected technologies are suitable for a lightweight web application.

- PHP makes server-side development straightforward.
- MySQL provides structured storage and relationships between application data.
- Bootstrap reduces the effort required to build responsive interfaces.
- JavaScript supports interactive frontend functionality.
- XAMPP makes it easy to run and test the application locally.

The project uses a PHP-based architecture without requiring Node.js or React.

---

## 3. Application Architecture

CrunchBox follows a simple three-layer web application architecture.

### Layer 1: Presentation Layer

This is the user interface of the application.

It includes:
- Registration and login pages.
- Customer dashboard.
- Admin dashboard.
- Purchase verification pages.
- Rewards and purchase history pages.
- Product and customer management pages.

Technologies: HTML5, CSS3, Bootstrap 5, and JavaScript.

### Layer 2: Application Layer

This layer handles the business logic and application operations.

Responsibilities include:
- User authentication and role-based access.
- Product and product code management.
- Bill upload processing.
- Purchase claim submission.
- Admin approval and rejection.
- Reward point calculation.
- Reward redemption.

Technology: PHP.

### Layer 3: Database Layer

This layer stores and retrieves application information.

It manages:
- User accounts.
- Product information.
- Unique product codes.
- Purchase claims.
- Point transactions.
- Available rewards.
- Reward redemptions.
- Invalid code attempt records.

Technology: MySQL.

### Architecture Diagram

```mermaid
flowchart TB
    A[Admin] --> UI[Web Interface]
    C[Customer] --> UI

    UI --> P[PHP Application Layer]

    P --> AUTH[Authentication and Role Management]
    P --> PROD[Product and Code Management]
    P --> VERIFY[Purchase Verification]
    P --> REWARD[Reward and Points Management]
    P --> REPORT[Reports and Analytics]

    AUTH --> DB[(MySQL Database)]
    PROD --> DB
    VERIFY --> DB
    REWARD --> DB
    REPORT --> DB

    VERIFY --> FILES[Uploaded Purchase Bills]
```

---

## 4. Database Design

The application uses a MySQL database named `student`.

The database contains eight main tables.

| Table Name | Purpose |
|---|---|
| users | Stores admin and customer account details. |
| products | Stores factory product information. |
| product_codes | Stores unique QR/scratch codes associated with products. |
| claims | Stores customer purchase verification requests. |
| point_transactions | Maintains the history of earned and deducted points. |
| rewards | Stores available customer rewards. |
| redemptions | Stores reward redemption records. |
| code_attempts | Tracks successful and unsuccessful product code attempts. |

### 4.1 Users Table

Stores account information for both administrators and customers.

Important fields:
- `id` – Primary key.
- `name` – User's name.
- `email` – Unique email address.
- `password` – Hashed password.
- `role` – Admin or customer.
- `status` – Active or blocked.
- `created_at` – Account creation date.

### 4.2 Products Table

Stores information about products manufactured by CrunchBox.

Important fields:
- `id` – Primary key.
- `name` – Product name.
- `category` – Product category.
- `points_per_code` – Points awarded for an approved product code.
- `active` – Product availability status.
- `created_at` – Product creation date.

### 4.3 Product Codes Table

Stores unique codes generated for individual product packages.

Important fields:
- `id` – Primary key.
- `product_id` – References the associated product.
- `code` – Unique product code.
- `status` – Available, reserved, or redeemed.
- `claim_id` – References the related purchase claim.
- `created_at` – Code generation date.

### 4.4 Claims Table

Stores customer purchase verification requests.

Important fields:
- `id` – Primary key.
- `user_id` – References the customer.
- `product_id` – References the purchased product.
- `code_id` – References the submitted product code.
- `invoice_number` – Unique invoice number.
- `bill_path` – Uploaded bill location.
- `status` – Pending, approved, or rejected.
- `points_awarded` – Points awarded after approval.
- `admin_note` – Admin verification comments.
- `created_at` – Claim submission date.
- `reviewed_at` – Admin review date.

### 4.5 Point Transactions Table

Maintains the customer's points transaction history.

Important fields:
- `id` – Primary key.
- `user_id` – References the customer.
- `points` – Positive or negative points.
- `description` – Transaction description.
- `reference_type` – Claim, redemption, or adjustment.
- `reference_id` – Related record identifier.
- `created_at` – Transaction date.

The customer's current points balance is calculated by adding the points in their transaction records.

### 4.6 Rewards Table

Stores the rewards available for customers.

Important fields:
- `id` – Primary key.
- `title` – Reward name.
- `description` – Reward details.
- `category` – Reward category.
- `points_required` – Points required for redemption.
- `active` – Reward availability.
- `created_at` – Reward creation date.

### 4.7 Redemptions Table

Stores details of rewards redeemed by customers.

Important fields:
- `id` – Primary key.
- `user_id` – References the customer.
- `reward_id` – References the selected reward.
- `points_used` – Points spent.
- `redemption_code` – Unique redemption code.
- `status` – Active, used, or cancelled.
- `created_at` – Redemption date.

### 4.8 Code Attempts Table

Maintains records of product code attempts.

Important fields:
- `id` – Primary key.
- `user_id` – References the customer.
- `code` – Entered product code.
- `success` – Indicates whether the attempt succeeded.
- `attempted_at` – Attempt date and time.

This table supports monitoring of repeated invalid code attempts.

---

## 5. Entity Relationship Diagram (ERD)

The following diagram represents the relationships between the eight database tables.

```mermaid
erDiagram
    USERS ||--o{ CLAIMS : submits
    USERS ||--o{ POINT_TRANSACTIONS : receives
    USERS ||--o{ REDEMPTIONS : makes
    USERS ||--o{ CODE_ATTEMPTS : records

    PRODUCTS ||--o{ PRODUCT_CODES : has
    PRODUCTS ||--o{ CLAIMS : referenced_by

    PRODUCT_CODES ||--o{ CLAIMS : used_in
    CLAIMS o|--o| PRODUCT_CODES : linked_by

    REWARDS ||--o{ REDEMPTIONS : selected_in

    USERS {
        int id PK
        varchar name
        varchar email UK
        varchar password
        enum role
        enum status
    }

    PRODUCTS {
        int id PK
        varchar name
        varchar category
        int points_per_code
        boolean active
    }

    PRODUCT_CODES {
        bigint id PK
        int product_id FK
        varchar code UK
        enum status
        bigint claim_id FK
    }

    CLAIMS {
        bigint id PK
        int user_id FK
        int product_id FK
        bigint code_id FK
        varchar invoice_number UK
        varchar bill_path
        enum status
        int points_awarded
    }

    POINT_TRANSACTIONS {
        bigint id PK
        int user_id FK
        int points
        varchar description
        enum reference_type
        bigint reference_id
    }

    REWARDS {
        int id PK
        varchar title
        varchar category
        int points_required
        boolean active
    }

    REDEMPTIONS {
        bigint id PK
        int user_id FK
        int reward_id FK
        int points_used
        varchar redemption_code UK
        enum status
    }

    CODE_ATTEMPTS {
        bigint id PK
        int user_id FK
        varchar code
        boolean success
    }
```

**Note:** The `product_codes` and `claims` tables have a bidirectional reference: a claim references a product code, while a product code can store its associated claim ID. The `reference_id` field in `point_transactions` is a general reference and does not have a database foreign key.

---

## 6. Main Application Workflow

### Customer Purchase Verification

1. Customer logs into the application.
2. Customer purchases a CrunchBox product.
3. Customer enters the unique product code.
4. Customer uploads the purchase bill and submits the claim.
5. The system checks the product code and invoice number.
6. The claim is stored with a pending status.
7. Admin reviews the uploaded bill and claim details.
8. Admin approves or rejects the claim.
9. If approved, the product code becomes redeemed and points are added to the customer's point transaction history.
10. Customer can view the updated points balance.

### Reward Redemption

1. Customer opens the My Rewards page.
2. Customer selects an available reward.
3. The system checks the customer's points balance.
4. The required points are deducted through a points transaction.
5. A unique redemption code is generated.
6. The redemption is stored in the database.

### Purchase Verification Workflow Diagram

```mermaid
flowchart TD
    A[Customer purchases product] --> B[Enters unique product code]
    B --> C[Uploads purchase bill]
    C --> D{Code and invoice valid?}
    D -->|No| E[Show validation error]
    D -->|Yes| F[Create pending claim]
    F --> G[Admin reviews claim]
    G --> H{Approve claim?}
    H -->|No| I[Reject claim and release code]
    H -->|Yes| J[Mark code as redeemed]
    J --> K[Award reward points]
    K --> L[Update customer points balance]
```

---

## 7. Security and Data Integrity

The application includes the following security-related mechanisms:

- Passwords are stored using password hashing.
- Prepared statements are used for database queries.
- Session-based login is used to maintain user authentication.
- Role-based access checks separate admin and customer pages.
- CSRF tokens are used for POST form submissions.
- Unique product codes help prevent repeated product claims.
- Unique invoice numbers help prevent duplicate invoice submissions.
- Database transactions are used during claim approval and point awarding.
- Uploaded bills are restricted by file extension and file size.

These mechanisms help protect application data and maintain the integrity of the loyalty process.

---

## 8. Project Directory Structure

```text
CrunchBox/
│
├── assets/
│   └── style.css
│
├── uploads/
│   └── bills/
│
├── config.php
├── functions.php
├── index.php
├── logout.php
│
├── customer.php
├── verify.php
├── rewards.php
├── history.php
├── profile.php
│
├── admin.php
├── products.php
├── customers.php
├── claims.php
├── codes.php
├── manage_rewards.php
├── reports.php
|
└── database.sql
```

---

## 9. Conclusion

The CrunchBox architecture separates the user interface, application logic, and database responsibilities.

PHP handles the application's business operations, MySQL manages structured data, and Bootstrap provides the responsive interface.

The database relationships support customer accounts, product code verification, purchase claims, reward point transactions, and reward redemption.

This architecture provides the foundation for a customer loyalty system that encourages repeat purchases while giving the factory administrator control over product verification and rewards management . 
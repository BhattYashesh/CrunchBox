# ASSUMPTIONS.md - CrunchBox Customer Loyalty Rewards System

## 1. Project Overview

CrunchBox is a customer loyalty and rewards management system developed for a hypothetical biscuit and snacks manufacturing factory.

Since the original business requirements did not specify every technical and operational detail, certain assumptions were made to complete the application with a practical and realistic workflow.

This document explains each assumption, the option selected, and the reason behind the decision.

---

## 2. Business Assumptions

### 2.1 Factory Type
**Assumption:** The business is a biscuit and snacks manufacturing company named CrunchBox.

**Why this option was chosen:**
- Biscuits and snacks are frequently purchased products.
- Customers can easily understand a loyalty program based on repeat purchases.
- Physical product packaging provides a suitable place for unique QR codes or scratch codes.

### 2.2 Product Categories
**Assumption:** The factory manufactures different types of packaged biscuits and snacks.

**Why this option was chosen:**
- It allows the system to support multiple products.
- Customers can earn points across different product categories.
- It makes the loyalty program more realistic and expandable.

### 2.3 Customer Type
**Assumption:** Anyone purchasing CrunchBox products can register as a customer.

**Why this option was chosen:**
- The loyalty program should be accessible to all buyers.
- Customers can maintain their own accounts and track their rewards.

---

## 3. Registration and Login Assumptions

### 3.1 Two User Roles
**Assumption:** The application has two roles: Admin and Customer.

**Why this option was chosen:**
- Admin manages the factory's loyalty program.
- Customers verify purchases and redeem rewards.
- Separate dashboards make the application easier to manage.

### 3.2 Single Administrator
**Assumption:** Only one administrator account is required for this project.

**Why this option was chosen:**
- The application represents a single factory.
- One administrator is sufficient for the demonstration and management workflow.
- It keeps role management simple.

### 3.3 Customer Registration
**Assumption:** Customer registration requires basic details such as name, email, and password.

**Why this option was chosen:**
- These details are sufficient for basic account creation and login.
- Email can be used to identify individual customer accounts.

---

## 4. Purchase Verification Assumptions

### 4.1 Two-Level Purchase Verification
**Assumption:** Customers must provide both a unique product code and a purchase bill.

**Why this option was chosen:**
- A product code proves access to the product packaging.
- A bill provides evidence of the purchase.
- Using both methods reduces fake purchase claims.

### 4.2 Unique Product Codes
**Assumption:** Every product package has a unique QR code or scratch code.

**Why this option was chosen:**
- Each code can be linked to a specific product.
- A unique code helps prevent customers from claiming the same product multiple times.
- Admins can generate and monitor codes.

### 4.3 One-Time Code Usage
**Assumption:** Each product code can be redeemed only once.

**Why this option was chosen:**
- It prevents code reuse.
- It ensures that one product package cannot generate reward points repeatedly.

### 4.4 Purchase Bill Upload
**Assumption:** Customers upload a photograph or image of their purchase bill.

**Why this option was chosen:**
- Bills provide supporting evidence of the transaction.
- It gives the administrator an opportunity to check purchase details before approval.

### 4.5 Admin Approval
**Assumption:** Reward points are awarded only after the administrator approves the purchase claim.

**Why this option was chosen:**
- It provides manual control over purchase verification.
- It reduces the possibility of fraudulent claims.
- It allows the administrator to reject invalid or suspicious bills.

### 4.6 Duplicate Invoice Detection
**Assumption:** The system checks whether an invoice has already been submitted.

**Why this option was chosen:**
- It prevents customers from submitting the same bill multiple times.
- It helps maintain accurate purchase records.

### 4.7 Invalid Code Attempts
**Assumption:** Repeated invalid product code attempts should be restricted.

**Why this option was chosen:**
- It reduces attempts to guess valid codes.
- It adds another layer of protection to the verification process.

---

## 5. Reward System Assumptions

### 5.1 Points-Based Loyalty Program
**Assumption:** Customers receive reward points after successful purchase verification.

**Why this option was chosen:**
- Points encourage customers to purchase products repeatedly.
- Customers can track their progress toward rewards.
- It makes the loyalty system easy to understand.

### 5.2 Reward Point Management
**Assumption:** The administrator manages the available rewards and their required points.

**Why this option was chosen:**
- The factory can control which rewards are available.
- Reward requirements can be adjusted according to business needs.

### 5.3 Reward Redemption
**Assumption:** Customers can redeem available rewards using their accumulated points.

**Why this option was chosen:**
- It gives customers a reason to participate in the loyalty program.
- It encourages repeat purchases and improves customer engagement.

---

## 6. Admin Management Assumptions

### 6.1 Product Management
**Assumption:** Admin can add, update, view, and delete products.

**Why this option was chosen:**
- Product information may change over time.
- New products can be introduced without changing the application structure.

### 6.2 Customer Management
**Assumption:** Admin can view and manage registered customers.

**Why this option was chosen:**
- It helps the factory monitor customer participation.
- It makes account management easier.

### 6.3 Purchase Verification Management
**Assumption:** Admin can review pending claims and approve or reject them.

**Why this option was chosen:**
- Purchase verification requires human review of uploaded bills.
- It provides control over reward point distribution.

### 6.4 QR Code Management
**Assumption:** Admin can generate and monitor unique product codes.

**Why this option was chosen:**
- The factory needs a way to create codes for product packaging.
- It helps track unused and redeemed codes.

### 6.5 Reports and Analytics
**Assumption:** Admin needs an overview of customers, products, points, and purchase claims.

**Why this option was chosen:**
- It helps understand customer participation.
- It provides a quick overview of the loyalty program's performance.

---

## 7. Technical Assumptions

### 7.1 Technology Selection
**Assumption:** The application is developed using PHP, MySQL, HTML, CSS, Bootstrap, and JavaScript.

**Why this option was chosen:**
- PHP supports server-side application development.
- MySQL stores customer, product, code, and reward information.
- Bootstrap helps create a responsive interface.
- JavaScript provides interactive functionality.
- These technologies are suitable for a lightweight web application.

### 7.2 Local Development Environment
**Assumption:** XAMPP is used for local development and testing.

**Why this option was chosen:**
- XAMPP provides Apache, PHP, and MySQL in one package.
- It makes local development and database management easier.

### 7.3 Database
**Assumption:** The MySQL database is named `student`.

**Why this option was chosen:**
- It follows the specified development environment requirements.
- All application data can be managed in one database.

### 7.4 Deployment
**Assumption:** The application is currently intended to run locally.

**Why this option was chosen:**
- Local hosting is suitable for development and demonstration.
- A live hosting environment can be configured later.

---

## 8. Security Assumptions

The following security measures were considered necessary for the loyalty application:

1. Passwords should be stored securely rather than as plain text.
2. Admin and customer access should be separated.
3. Product codes should be unique.
4. Redeemed codes should not be reusable.
5. Duplicate invoices should be restricted.
6. Invalid code attempts should be controlled.
7. Purchase claims should require verification before points are awarded.

**Reason:** These measures help protect customer accounts, product codes, and the factory's reward system.

---

## 9. Summary

The main objective of these assumptions was to convert an incomplete business requirement into a practical and usable customer loyalty application.

The selected options focus on:

- Simple customer registration and login.
- Secure purchase verification.
- Unique product code management.
- Controlled reward point distribution.
- Easy reward redemption.
- Centralized administration.
- A technology stack suitable for local development.

These assumptions provide a foundation for the CrunchBox Customer Loyalty Rewards System and can be modified if the factory introduces additional business requirements in the future.
# AI_LOG.md – CrunchBox Customer Loyalty Rewards System

This document records the key AI-assisted interactions used during the development of the CrunchBox Customer Loyalty Rewards System.

Only prompts and interactions related to the project requirements and initial application development are included. The log ends with the delivery of the application ZIP and SQL database.

## 1. Initial Project Requirements

**My Prompt:**

I explained the complete project requirements and asked for a customer loyalty rewards application for a hypothetical product manufacturing factory. I specified the customer and admin modules, registration, login, purchase verification, reward points, product management, customer management, QR code management, and reports.

**AI Response:**

The AI helped organize the requirements into a structured application workflow with separate customer and admin functionalities.

**Outcome:** The overall application structure and functionality were established.

## 2. Factory and Product Concept

**My Prompt:**

I provided the business concept and explained that the application should work for a factory selling physical products in boxes. I specified that customers should be able to prove their purchases, prevent fraud and code reuse, and allow the factory owner to manage the loyalty program.

**AI Response:**

The application was structured around a physical product-based loyalty system using product codes and purchase bills.

**Outcome:** The purchase verification process was defined.

## 3. Application Screens and Pages

**My Prompt:**

I explained the required customer and admin pages, including registration, customer dashboard, verification, rewards, purchase history, profile, admin dashboard, product management, customer management, purchase verification, QR code management, and reports.

**AI Response:**

The AI organized the pages into separate customer-side and admin-side sections.

**Outcome:** The application navigation and screen structure were planned.

## 4. Purchase Verification and Fraud Prevention

**My Prompt:**

I specified that customers should upload their purchase bills and enter or scan a unique code available on the product box. The system should prevent duplicate claims and reuse of product codes.

**AI Response:**

The AI incorporated two-level verification using a bill upload and unique product code, along with one-time code usage and duplicate invoice checking.

**Outcome:** A verification workflow was established to reduce fraudulent claims.

## 5. Technology Stack and Database

**My Prompt:**

I specified the technologies and database requirements for developing the application. I wanted the project using PHP, JavaScript, Bootstrap or Tailwind CSS, HTML, and MySQL, without using Node.js or React.

I also specified the database name and credentials:

- Database: `student`
- Username: `student`
- Password: `student`

**AI Response:**

The AI followed the specified technology stack and prepared the project for local execution using XAMPP.

**Outcome:** The development environment and database configuration were established.

## 6. AI Mistake – Database and Application Setup

**What AI Got Wrong:**

The initial database setup could be confusing if the required MySQL database user and permissions were not configured correctly.

**How I Noticed:**

I needed the application to work with the exact database name and credentials I had specified.

**How It Was Fixed:**

The database configuration and SQL import instructions were aligned with the required `student` database and MySQL credentials.

**Outcome:** The project setup instructions were made consistent with the specified environment.

## 7. AI Mistake – Purchase Code Verification Clarity

**What AI Got Wrong:**

The initial application delivery did not make it sufficiently clear to me where customers would obtain the unique product code required on the Verify Purchase page.

**How I Noticed:**

After opening the application, I asked where I could find the code that customers must enter during purchase verification.

**How It Was Fixed:**

The AI explained that the code represents a unique QR/scratch code associated with a physical product package and clarified the intended Admin QR Code Management workflow for generating codes.

**Outcome:** The purpose of the product code and its role in purchase verification became clearer.

## 8. Final Application Generation and Delivery

**My Prompt:**

I asked the AI to generate the complete working application as an actual ZIP file, including the SQL database file, while applying all the requirements, features, screens, and details I had provided. I also specified not to add unnecessary extra features.

**AI Response:**

The AI generated and provided:

- Complete CrunchBox application ZIP file.
- MySQL database SQL file.
- Project files and folder structure.
- Local setup and execution instructions.

**Outcome:** The initial application package was delivered and opened successfully in my local environment.

---

## Final Result

AI was used to organize the requirements, plan the application structure, implement the requested functionality, prepare the database, and generate the project files.

The final result was a PHP and MySQL-based customer loyalty rewards application with separate customer and admin modules, product code verification, bill uploads, and reward management.

The AI mistakes were identified through checking the generated application and asking follow-up questions, helping clarify and align the implementation with the original requirements.
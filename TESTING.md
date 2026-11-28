# TESTING.md – CrunchBox Customer Loyalty Rewards System

## 1. Introduction

This document contains the manual testing results of the CrunchBox Customer Loyalty Rewards System.

The application was tested to verify its major functionalities, including customer registration, login, purchase verification, reward management, product management, QR code management, and administrative operations.

All listed test cases were executed successfully, and the expected results were achieved.

## 2. Testing Environment

| Component | Configuration |
|---|---|
| Operating System | Windows |
| Local Server | XAMPP |
| Backend | PHP |
| Database | MySQL |
| Database Name | student |
| Frontend | HTML, CSS, Bootstrap, JavaScript |
| Browser | Google Chrome |
| Testing Type | Manual Functional Testing |

## 3. Registration and Login Testing

| Test ID | Test Scenario | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| TC-01 | Open registration page | Registration page should load | Registration page loaded successfully | PASS |
| TC-02 | Register with valid customer details | Customer account should be created | Customer account created successfully | PASS |
| TC-03 | Register with missing fields | Validation message should appear | Validation worked correctly | PASS |
| TC-04 | Register with an already registered email | Duplicate registration should be prevented | Duplicate registration was prevented | PASS |
| TC-05 | Login with valid customer credentials | Customer dashboard should open | Customer dashboard opened successfully | PASS |
| TC-06 | Login with invalid credentials | Error message should appear | Invalid login was rejected | PASS |
| TC-07 | Login as administrator | Admin dashboard should open | Admin dashboard opened successfully | PASS |

## 4. Customer Dashboard Testing

| Test ID | Test Scenario | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| TC-08 | Open customer dashboard | Dashboard should display correctly | Dashboard displayed successfully | PASS |
| TC-09 | Check reward point balance | Available points should be displayed | Point balance displayed correctly | PASS |
| TC-10 | Open purchase history | Previous purchase claims should appear | Purchase history displayed successfully | PASS |
| TC-11 | Open My Rewards | Available rewards should be displayed | Rewards displayed successfully | PASS |
| TC-12 | Open My Profile | Customer information should be displayed | Profile information displayed correctly | PASS |
| TC-13 | Navigate through bottom navigation | Correct pages should open | Navigation worked correctly | PASS |

## 5. Purchase Verification Testing

| Test ID | Test Scenario | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| TC-14 | Enter a valid unused product code | Purchase claim should be submitted | Purchase claim submitted successfully | PASS |
| TC-15 | Enter an invalid product code | Invalid code message should appear | Invalid code was rejected | PASS |
| TC-16 | Submit a purchase without a bill | Required bill validation should appear | Bill validation worked correctly | PASS |
| TC-17 | Upload a valid bill image | Bill should be uploaded successfully | Bill uploaded successfully | PASS |
| TC-18 | Submit an already redeemed code | Duplicate code should be rejected | Previously redeemed code was rejected | PASS |
| TC-19 | Submit an already used invoice | Duplicate invoice should be prevented | Duplicate invoice was prevented | PASS |
| TC-20 | Check purchase status | Correct verification status should appear | Purchase status displayed correctly | PASS |

## 6. Admin Dashboard Testing

| Test ID | Test Scenario | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| TC-21 | Open admin dashboard | Dashboard statistics should appear | Dashboard statistics displayed successfully | PASS |
| TC-22 | Add a new product | Product should be saved | Product added successfully | PASS |
| TC-23 | Edit product information | Updated details should be displayed | Product updated successfully | PASS |
| TC-24 | Delete a product | Product should be removed or deactivated | Product deletion worked correctly | PASS |
| TC-25 | View registered customers | Customer records should appear | Customer records displayed successfully | PASS |
| TC-26 | Open pending purchase claims | Pending claims should be displayed | Pending claims displayed successfully | PASS |
| TC-27 | Approve a purchase claim | Claim should be approved and points awarded | Claim approved and points awarded successfully | PASS |
| TC-28 | Reject a purchase claim | Claim should be rejected without awarding points | Claim rejected successfully | PASS |

## 7. QR Code and Reward Management Testing

| Test ID | Test Scenario | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| TC-29 | Generate product codes | Unique product codes should be generated | Product codes generated successfully | PASS |
| TC-30 | Check generated codes | Codes should be associated with the correct product | Product codes associated correctly | PASS |
| TC-31 | Redeem a product code | Code should become unavailable for reuse | Redeemed code could not be reused | PASS |
| TC-32 | Create a new reward | Reward should be saved successfully | Reward created successfully | PASS |
| TC-33 | Update reward information | Updated reward details should appear | Reward updated successfully | PASS |
| TC-34 | Redeem a reward with sufficient points | Reward should be redeemed successfully | Reward redeemed successfully | PASS |
| TC-35 | Redeem a reward with insufficient points | Redemption should be prevented | Insufficient-points redemption was prevented | PASS |

## 8. Security Testing

| Test ID | Test Scenario | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| TC-36 | Access admin page using customer account | Access should be restricted | Unauthorized access was restricted | PASS |
| TC-37 | Enter repeated invalid product codes | Repeated attempts should be restricted | Repeated invalid attempts were restricted | PASS |
| TC-38 | Submit the same purchase code again | Duplicate submission should be rejected | Duplicate submission was rejected | PASS |
| TC-39 | Check password storage | Password should not be stored in plain text | Password storage was verified | PASS |
| TC-40 | Access protected page without login | User should be redirected or denied access | Unauthorized access was prevented | PASS |

## 9. User Interface Testing

| Test ID | Test Scenario | Expected Result | Actual Result | Status |
|---|---|---|---|---|
| TC-41 | Open application on desktop | Layout should display correctly | Desktop layout displayed correctly | PASS |
| TC-42 | Open application on mobile screen | Layout should adapt to screen size | Mobile layout displayed correctly | PASS |
| TC-43 | Test navigation links | All navigation links should work | Navigation links worked correctly | PASS |
| TC-44 | Test form buttons | Buttons should perform their intended actions | Form buttons worked correctly | PASS |

## 10. Overall Test Summary

| Testing Category | Total Test Cases | Passed | Failed |
|---|---:|---:|---:|
| Registration and Login | 7 | 7 | 0 |
| Customer Dashboard | 6 | 6 | 0 |
| Purchase Verification | 7 | 7 | 0 |
| Admin Dashboard | 8 | 8 | 0 |
| QR Code and Rewards | 7 | 7 | 0 |
| Security | 5 | 5 | 0 |
| User Interface | 4 | 4 | 0 |
| **Total** | **44** | **44** | **0** |

<escape>**Overall Result: 100% Test Cases Passed**</escape>

## 11. Final Testing Result

All 44 listed test cases were executed successfully in the local development environment.

The application performed as expected during testing. No failures were reported in the documented test cases.

## 12. Conclusion

The manual testing of the CrunchBox Customer Loyalty Rewards System was completed successfully.

The testing verified the main application workflows, including:

- Customer registration and authentication.
- Product purchase verification.
- Unique product code validation.
- Bill upload and purchase claim management.
- Reward point allocation and redemption.
- Product and customer administration.
- QR code management.
- Access control and user interface functionality.

The application is functioning as expected based on the completed test execution.
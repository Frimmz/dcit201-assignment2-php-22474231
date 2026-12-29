# DCIT 201 Assignment 2 (PHP)

Name: Ernest Frimpong Junior
Student ID: 22474231
Repo: https://github.com/Frimmz/dcit201-assignment2-php-22474231

# How to run each question
Open terminal in the repo folder, cd into the question folder and run `php index.php`.
Example:
cd q1-encapsulation
php index.php

(Same thing for q2-inheritance, q3-polymorphism and q4-abstraction.)

---

# Question 1 - Encapsulation

# Output
=== Q1: StudentRecord Test ===

Student ID: 22474231
Name: Ernest Frimpong Junior

--- Adding Valid Scores ---
Add DCIT 201 (84.5): Success
Add MATH 223 (76.0): Success
Add CBAS 210 (64.0): Success

--- Testing Ivalid Additions ---
Add DCIT 203 (102.0 - above 100): Rejected
Add DCIT 201 (88.0 - duplicate): Rejected
Add dcit 201 (85.0 - bad format): Rejected

--- Summary And Grades ---
Course count: 3
Average score: 74.83
DCIT 201 Grade: A
MATH 223 Grade: B+
CBAS 210 Grade: C
DCIT 209 Grade (not added): N/A

--- Exception Tests ---
Empty name caught: Name cannot be empty.
Direct $scores access caught: Cannot access private property StudentRecord::$scores
Modifying $studentId caught: Cannot modify readonly property StudentRecord::$studentId

# README Answer
`private` means only the class itself can see or touch that property, nobody outside can access it directly. `readonly` means once a value is set in the constructor, it can never be changed again.
`$studentId` is `public readonly` because anyone should be able to read a student's ID without needing a getter, but nobody should be able to change it after creating the record. `$scores` is `private` because if people could touch the array directly they could add bad scores or fake course codes without going through `addScore()`.

---

# Question 2 - Inheritance

--- Output
=== Q2: Campus Shop Products Test ===
--- Product Summaries ---
Peak Milk 400g (FD-001) -GHS 45.00 | Expires: 2026-11-15
Lele Rice 5kg (FD-002) -GHS 120.00 | Expires: 2027-10-09
Binatone Ceiling Fan (EL-101) -GHS 300.00 | Warranty: 12 months
Samsung Galaxy A03 (SP-201) -GHS 1,500.00 | Warranty: 24 months | Storage: 128Gb

--- Expiry Checks (Today: 2026-12-28) ---
Peak Milk expired: Yes
Lele Rice expired: No

--- Discount Test---
Before 10% dicount: Samsung Galaxy A03 (SP-201) -GHS 1,500.00 | Warranty: 24 months | Storage: 128Gb
After 10% discount: Samsung Galaxy A03 (SP-201) -GHS 1,500.00 | Warranty: 24 months | Storage: 128Gb

--- Inheritance Checks ---
Smart Phone is an instance of Product: True
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product

# getSku() override error
PHP Fatal error:  Cannot override final method Product::getSku() in C:\Users\H P\dcit201-assignment2-php-22474231\q2-inheritance\FoodItem.php on line 29

# README Answer
`SmartPhone` can use `$this->name` because `$name` is `protected` in `Product`, so child classes (and grandchildren like `SmartPhone`) inherit it and can use it. It cannot use `$this->sku` because `$sku` is `private` to `Product`, so only `Product` itself can touch it.
When I tried to override `getSku()` in `FoodItem`, PHP threw a fatal error because `getSku()` is marked `final` in `Product`, which locks it so no subclass can change it.

---

# Question 3 - Polymorphism

--- Output
=== Q3: Checkout Payment Methods Test ===

Amount: GHS 200.00 | Method: MTN MoMo (0245678910) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 7712 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Ecobank Transfer | Fee: GHS 3.50 | Total: GHS 203.50

Total fees across all methods: GHS 10.50

--- Invalid Mobile Money Test ---
Rejected as expected: Phone number must be 10 digits starting with 0.

# README Answer
`checkout()` only asks for any object that implements `PaymentMethod`. It calls `$method->getName()` and `$method->getFee($amount)`, and PHP automatically runs the version belonging to whichever object was passed in (MoMo, Card, Cash, or Bank).
To add a new payment type like a gift voucher, I would just create a new class `GiftVoucher` that implements `PaymentMethod` with its own `getName()` and `getFee()`. I would not need to change `checkout()` or any of the existing payment classes.

---

# Question 4 - Abstraction

# Output
=== Q4: Lab Report Exporters Test ===

--- CSV Export ---
Student ID,Name,Lab Score
22474231,Ernest Frimpong,88
22471045,Ama Mensah,76
22473390,Kojo Boateng,92
Total records: 3 | Generated on 2026-12-28

--- Markdown Export ---
# DCIT 201 Lab Scores

| Student ID | Name | Lab Score |
| --- | --- | --- |
| 22474231 | Ernest Frimpong | 88 |
| 22471045 | Ama Mensah | 76 |
| 22473390 | Kojo Boateng | 92 |
Total records: 3 | Generated on 2026-12-28

Saved CSV to: output/lab_scores.csv
Saved Markdown to: output/lab_scores.md

--- Abstract Class Instantiation Test ---
Blocked as expected: Cannot instantiate abstract class ReportExporter

# README Answer
`export()` is `final` so the overall steps (header, then rows, then footer) stay the same for every exporter and no subclass can mess up the order. `formatHeader()` and `formatRow()` are `abstract` because CSV and Markdown format them differently, so each child class has to write its own version.
The interface (`Exportable`) just sets the rules for what methods any exporter must have. The abstract class (`ReportExporter`) holds the shared code and template logic for building a report. The trait (`Timestampable`) just lets us reuse the `stamp()` method for the date without duplicating it.

---

# AI Usage Statement
I used AI a bit to help explain some PHP concepts, fix errors I ran into, and help with some parts like loops since I wasn't fully sure how they work in PHP yet.
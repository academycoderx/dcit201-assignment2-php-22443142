# https-github.com-academycoderx-dcit201-assignment2-php--22443142
# DCIT 201 Assignment 2: Object-Oriented Programming in PHP

**Name:** David Appiagyei  
**Student ID:** 22443142  
**Repository:** https://github.com/academycoderx/dcit201-assignment2-php-22443142

## How to run

PHP 8.1 or later is required. From the top folder:

| Question | Command |
|---|---|
| 1. Encapsulation | `php q1-encapsulation/index.php` |
| 2. Inheritance | `php q2-inheritance/index.php` |
| 3. Polymorphism | `php q3-polymorphism/index.php` |
| 4. Abstraction | `cd q4-abstraction` then `php index.php` |

## Question 1: Encapsulation

### Output

```
--- 1. CREATING A VALID STUDENT RECORD ---
Student ID: 10987654
Student Name: Kwame Mensah

--- 2. ADDING VALID SCORES ---
bool(true)
bool(true)
bool(true)

--- 3. REJECTING INVALID SCORES ---
Score above 100: bool(false)
Duplicate course: bool(false)
Badly formatted course code: bool(false)

--- 4. AVERAGE AND GRADES ---
Course Count: 3
Average Score: 74.17
DCIT 201 Grade: A
DCIT 203 Grade: B+
MATH 223 Grade: C
Unregistered Course Grade: N/A

--- 5 TESTING EXCEPTIONS & ACCESS RESTRICTIONS ---
Empty name error: Name cannot be empty
Private property error: Cannot access private property StudentRecord::$scores
Readonly property error: Cannot modify readonly property StudentRecord::$studentId
```

### private vs readonly

`private` controls who can access a property: only code inside its class. The value can still change from inside that class. `readonly` means a property can be set only once, and cannot be changed afterwards.

`$studentId` is `public readonly` because other code needs to read it, but it must never change. `$scores` is `private` because it does change, and every change must go through `addScore()`, which checks it.

## Question 2: Inheritance

### Output

```
--- 1. CREATING PRODUCTS ---
--- 2. PRODUCT SUMMARIES ---
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-15
Evaporated Milk (FD-002) - GHS 18.50 | Expires: 2026-01-10
Electrical Pressing Iron (EL-001) - GHS 350.00 | Warranty: 12 months
Samsung Galaxy A15 (EL-002) - GHS 2,500.00 | Warranty: 24 months | Storage: 128GB

--- 3. CHECKING FOOD EXPIRY DATES ---
Is FD-001 expired? No
Is FD-002 expired? Yes

--- 4. APPLYING 10% DISCOUNT TO SMARTPHONE ---
After discount: Samsung Galaxy A15 (EL-002) - GHS 2,250.00 | Warranty: 24 months | Storage: 128GB

--- 5. CHECKING INHERITANCE HIERARCHY ---
Is $phone an instance of SmartPhone? Yes
Is $phone an instance of ElectronicItem? Yes
Is $phone an instance of Product? Yes
Direct parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Why SmartPhone can use $this->name but not $this->sku

`$name` is `protected`, so `Product` and its subclasses can access it. `$sku` is `private`, so only code inside `Product` can. Subclasses read it through `getSku()`.

### Overriding getSku() in FoodItem

```
[paste the real error here]
```

This happens because `getSku()` is declared `final` in `Product`, so no subclass may override it.

## Question 3: Polymorphism

### Output

```
--- 1. PROCESSING CHECKOUTS FOR GHS 200.00 ---
Method: MTN Mobile Money | Amount: GHS 200.00 | Fee: GHS  2.00 | Total: GHS 202.00
Method: Card (*0366) | Amount: GHS 200.00 | Fee: GHS  5.00 | Total: GHS 205.00
Method: Cash | Amount: GHS 200.00 | Fee: GHS  0.00 | Total: GHS 200.00
Method: Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS  3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

--- 2. TESTING INVALID MOBILE MONEY NUMBER ---
Rejected invalid number: Phone number must be 10 digits starting with 0
```

### How checkout() works without changing

`checkout()` accepts any object that implements `PaymentMethod`, so it knows the object has `getName()` and `getFee()`. PHP runs the version belonging to that object's class, so each gives its own result.

To support a gift voucher, I would add a `GiftVoucher` class that implements `PaymentMethod`, load its file and create an object. `checkout()`, the interface and the other payment classes would not change.

## Question 4: Abstraction

### Output

```
--- 1. CSV EXPORT OUTPUT ---
Student ID,Name,Score,Grade
10987654,Kwame Mensah,84.5,A
10987655,Ama Serwaa,76,B+
10987656,Kofi Boateng,62,C
Total records: 3 | Generated on 2026-12-23

--- 2. MARKDOWN EXPORT OUTPUT ---
# DCIT 201 Lab Scores

| Student ID | Name | Score | Grade |
| --- | --- | --- | --- |
| 10987654 | Kwame Mensah | 84.5 | A |
| 10987655 | Ama Serwaa | 76 | B+ |
| 10987656 | Kofi Boateng | 62 | C |

*Total records: 3 | Generated on 2026-12-23*

--- 3. SAVING BOTH REPORTS ---
Saved CSV to: output/lab_scores.csv
Saved Markdown to: output/lab_scores.md

--- 4. TESTING ABSTRACT CLASS INSTANTIATION ---
Cannot instantiate abstract class: Cannot instantiate abstract class ReportExporter
```

### Why export() is final but formatHeader() and formatRow() are abstract

The steps of an export are always the same, so `final` stops a subclass changing them. The formatting differs, so each exporter must supply its own `formatHeader()` and `formatRow()`.

### Interface, abstract class and trait

- **Interface (`Exportable`):** states what an exporter must do. `saveReport()` depends only on this.
- **Abstract class (`ReportExporter`):** holds the shared data and steps, and leaves formatting to subclasses.
- **Trait (`Timestampable`):** adds the reusable `stamp()` method without inheritance.

## Use of AI

I used Claude to help create this README, including the written explanations, and to review my code and point out problems.

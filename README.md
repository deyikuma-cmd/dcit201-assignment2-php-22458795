# DCIT 201: Programming I
## Assignment 2: Object-Oriented Programming Principles in PHP

**University:** University of Ghana  
**Department:** Computer Science  
**Academic Year:** 2026/2027  
**Semester:** First Semester

### Student Information

**Full Name:** Deana Eyram Kuma  
**Student ID:** 22458795

**GitHub Repository:**  
https://github.com/deyikuma-cmd/dcit201-assignment2-php-22458795

---

## Project Description

This assignment demonstrates the four principles of Object-Oriented Programming (OOP) using PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is implemented in a separate folder with its own PHP test program.

## Requirements

- PHP 8.1 or newer
- A terminal or command-line interface

## How to Run

Open a terminal in the project directory.

### Question 1: Encapsulation

```bash
cd q1-encapsulation
php index.php
```

### Question 2: Inheritance

```bash
cd q2-inheritance
php index.php
```

### Question 3: Polymorphism

```bash
cd q3-polymorphism
php index.php
```

### Question 4: Abstraction

```bash
cd q4-abstraction
php index.php
```

Question 4 also generates CSV and Markdown files inside its `output` folder.

---

# Question 1: Encapsulation

## Explanation

Encapsulation protects an object's internal data by controlling how it can be accessed and modified.

### Difference Between Private and Readonly

The `private` keyword restricts access to a property so that it can only be accessed directly within the class that declares it.

The `readonly` keyword prevents a property from being modified after it has been initialized.

In this assignment, `$studentId` is public and readonly because other parts of the program should be able to read the student's ID, but they should not be able to change it.

The `$scores` array is private because scores should only be added through the `addScore()` method, which checks the course code, score range, and duplicate courses.

## Program Output

```text
QUESTION 1: ENCAPSULATION

Student ID: 22458795
Student Name: Deana Eyram Kuma

Adding valid scores:
bool(true)
bool(true)
bool(true)

Testing invalid scores:
bool(false)
bool(false)
bool(false)

Course count: 3
Average: 76.33

Grades:
DCIT 201: A
DCIT 203: B+
MATH 121: C+
DCIT 205: N/A

Testing empty name:
Error: Name cannot be empty.

Testing private scores access:
Error: Cannot access private property StudentRecord::$scores

Testing readonly student ID:
Error: Cannot modify readonly property StudentRecord::$studentId

Testing invalid student ID:
Error: Student ID must contain exactly 8 digits.

Testing empty course average:
Average: 0
```

---

# Question 2: Inheritance

## Explanation

Inheritance allows one class to reuse properties and methods from another class.

In this assignment, `Product` is the parent class.

`FoodItem` and `ElectronicItem` extend `Product`, while `SmartPhone` extends `ElectronicItem`.

### Why SmartPhone Can Access $name but Not $sku

The `$name` property is declared as `protected`, so it can be accessed within `Product` and its subclasses.

The `$sku` property is declared as `private`, so it can only be accessed directly inside `Product`.

However, `SmartPhone` can retrieve the SKU using the inherited public `getSku()` method.

### Why getSku() Cannot Be Overridden

The `getSku()` method is declared as `final`.

This prevents subclasses from overriding it.

Attempting to override the method in `FoodItem` produces a fatal error similar to:

```text
Fatal error: Cannot override final method Product::getSku()
```

This ensures that all products use the same method to retrieve their SKU.

## Program Output

```text
QUESTION 2: INHERITANCE

Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry: 2026-01-15
Corn Flakes (FD-002) - GHS 45.00 | Expiry: 2027-12-31
Bluetooth Speaker (EL-001) - GHS 250.00 | Warranty: 12 months
Samsung Galaxy (PH-001) - GHS 3500.00 | Warranty: 24 months | Storage: 256GB

Checking expiry dates:
Rice expired: Yes
Corn Flakes expired: No

Applying 10% discount to smartphone:
Samsung Galaxy (PH-001) - GHS 3150.00 | Warranty: 24 months | Storage: 256GB

Checking inheritance:
SmartPhone is a Product: Yes
SmartPhone parent class: ElectronicItem
ElectronicItem is a Product: Yes
```

---

# Question 3: Polymorphism

## Explanation

Polymorphism allows different objects to be used through a common interface while providing different implementations of the same methods.

### How checkout() Produces Different Results

The `checkout()` function accepts a `PaymentMethod` object.

Each payment class implements the `getName()` and `getFee()` methods differently.

For example:

- MobileMoney charges 1%.
- CardPayment charges 2.5%.
- CashPayment charges no fee.
- BankTransfer charges a flat fee of GHS 3.50.

The `checkout()` function does not need to check the object's class because PHP calls the correct method based on the object provided.

### Adding a Gift Voucher Payment Method

To support gift vouchers, I would create a new class called `GiftVoucher` that implements `
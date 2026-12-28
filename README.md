# DCIT 201 Assignment 2: OOP Principles in PHP

Name: Paolo Buabeng Arhin  
Student ID: 22460593  
Repository: https://github.com/PBArhin/dcit201-assignment2-php-22460593.git

PHP 8.1 or newer is needed.

## Question 1

Run:

```
cd q1-encapsulation
php index.php
```

Output:

```
Student: Ama Mensah (22460593)
Average with no scores: 0
Add DCIT 201, 85: true
Add DCIT 203, 72.5: true
Add MATH 223, 44: true
Add DCIT 205, 105: false
Add DCIT 201 again: false
Add dcit201: false
Courses: 3
Score for DCIT 201: 85
Average: 67.17
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 223: F
Grade for DCIT 205: N/A
Caught: Student ID must be exactly 8 digits
Caught: Name cannot be empty
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

### Explanation

A `private` property can only be used inside its own class. Code outside cannot read it or change it, but the class itself can change it as often as it likes.

A `readonly` property can be written only once, from inside the class. After that nothing can change it. It says nothing about who can read it, so a `public readonly` property can be read from anywhere.

`$studentId` is public and readonly because other code needs to read the ID, and an ID should never change. `$scores` is private because it does change, but only through `addScore()`, which checks the course code, the score range and duplicates.

## Question 2

Run:

```
cd q2-inheritance
php index.php
```

Output:

```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-11-15
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Galaxy A15 (PH-001) - GHS 2000.00 | Warranty: 24 months | Storage: 128 GB
FD-001 expired on 2026-12-28? No
FD-002 expired on 2026-12-28? Yes
After 10% discount: Galaxy A15 (PH-001) - GHS 1800.00 | Warranty: 24 months | Storage: 128 GB
SmartPhone is a Product? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Explanation

`SmartPhone` can use `$this->name` because `name` is `protected`, so child classes (and their children) can use it. It cannot use `$this->sku` because `sku` is `private` to `Product`. To read the SKU it has to call `getSku()`.

I added a `getSku()` method to `FoodItem` and ran the program. This is the error (folder path removed):

```
PHP Fatal error:  Cannot override final method Product::getSku() in FoodItem.php on line 17
```

`getSku()` is declared `final` in `Product`, so no subclass is allowed to replace it. I removed the method afterwards.

## Question 3

Run:

```
cd q3-polymorphism
php index.php
```

Output:

```
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0
```

### Explanation

`checkout()` only knows that it has a `PaymentMethod`, which promises `getName()` and `getFee()`. When it calls them, PHP runs the version that belongs to the actual object passed in. So the same lines give a different name and fee for each one.

To support a gift voucher I would add one class, for example `GiftVoucher implements PaymentMethod`, with its own `getName()` and `getFee()`, and then create a voucher object where it is needed. I would not need to change `checkout()`, the interface or the other payment classes.

## Question 4

Run:

```
cd q4-abstraction
php index.php
```

Output:

```
ID,Name,Score
22000001,Ama Mensah,85
22000002,Kofi Boateng,72
22000003,Abena Ofori,64
Records: 3. Generated on 2026-12-28

Saved to output/lab-scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 22000001 | Ama Mensah | 85 |
| 22000002 | Kofi Boateng | 72 |
| 22000003 | Abena Ofori | 64 |

Records: 3. Generated on 2026-12-28

Saved to output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

### Explanation

`export()` is `final` because every report must follow the same steps: header, rows, footer. A subclass cannot change that order. `formatHeader()` and `formatRow()` are abstract because the formatting is different for CSV and Markdown, so each subclass has to write its own.

The interface `Exportable` says what an exporter can do, and `saveReport()` depends only on that. The abstract class `ReportExporter` holds what all exporters share: the title, the date, the steps in `export()` and the footer. The trait `Timestampable` is a small piece of reusable code, `stamp()`, that could be added to any class without inheritance.

## Use of AI

I used Claude, an AI tool made by Anthropic. It showed and explained to me how to go about the work through brainstorming as well as explaining error messages, the test programs and the first draft of this README.


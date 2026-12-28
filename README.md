# DCIT 201 Assignment 2 - PHP (Study Reference)

Samuel Opoku Acheampong | 22472219

[Target GitHub repository](https://github.com/sammie-py/dcit201-assignment2-php-22472219)

This is an AI-generated learning reference, written to illustrate the assignment's technical requirements in the style of the Java assignment. The assignment allows AI to explain concepts and errors, not write submission code. Do not submit this reference as your own work. The marks, product prices and payment details are sample data, not real records.

Run each block from the main project folder using PHP 8.1 or later (readonly properties and enums require PHP 8.1). Check with `php -v`.

The outputs below are **expected**, calculated from the supplied source code. The reference was reviewed statically, but PHP was unavailable in the authoring environment. Run the programs on your machine, verify the output, and record your own results. The two included report files are matching expected examples; running Q4 regenerates them.

## Q1 - Encapsulation

```powershell
php q1-encapsulation/index.php
```

### Expected output

```text
Student: Samuel Opoku Acheampong | ID: 22472219
Average before adding scores: 0.00
DCIT 201 (85): true
MATH 223 (76): true
CBAS 210 (68): true
Score above 100: false
Negative score: false
Duplicate DCIT 201: false
Bad course code: false
DCIT 201 score: 85.00
Course count: 3
Average: 76.33
DCIT 201 grade: A
MATH 223 grade: B+
CBAS 210 grade: C+
UGRC 150 grade: N/A
100 -> A
80 -> A
79 -> B+
75 -> B+
74 -> B
70 -> B
69 -> C+
65 -> C+
64 -> C
60 -> C
59 -> D+
55 -> D+
54 -> D
50 -> D
49 -> E
45 -> E
44 -> F
0 -> F
Student ID must contain exactly 8 digits.
Name cannot be empty.
Private scores cannot be accessed from outside.
Readonly student ID cannot be changed.
```

### Difference between private and readonly

A private property cannot be accessed directly from outside its declaring class. Methods inside that class can still change it. A readonly property cannot be reassigned after it has been initialized.

The student ID is public readonly because other parts of the program may need to read a student's ID, but they should not be able to change it once the object is created. The scores are private so that all changes go through addScore(). This prevents someone from directly inserting an invalid mark or replacing an existing course score.

getScore() returns null when the course is missing; getGrade() then returns N/A. Grade thresholds also handle decimal scores, for example 79.5 receives B+ because it is below 80.

## Q2 - Inheritance

```powershell
php q2-inheritance/index.php
```

### Expected output

```text
FanYogo Strawberry (FD-001) - GHS 5.00 | Expires: 2026-12-27
Jasmine Rice 5kg (FD-002) - GHS 120.00 | Expires: 2027-03-31
UG Campus Shop Power Bank (EL-001) - GHS 180.00 | Warranty: 6 months
Samsung Galaxy A16 (PH-001) - GHS 1800.00 | Warranty: 12 months | Storage: 128 GB
Expiry check on 2026-12-28
FanYogo expired: true
Jasmine Rice expired: false
After 10% discount: Samsung Galaxy A16 (PH-001) - GHS 1620.00 | Warranty: 12 months | Storage: 128 GB
Current phone price: GHS 1620.00
Phone SKU: PH-001
SmartPhone is a Product: true
SmartPhone parent: ElectronicItem
ElectronicItem parent: Product
```

### Inheritance hierarchy

```text
Product
├── FoodItem
└── ElectronicItem
    └── SmartPhone
```

### Why SmartPhone can access name but not sku

The name property is protected in Product, so both ElectronicItem and SmartPhone inherit access to it. The sku property is private, so only Product can directly access it. SmartPhone instead uses the inherited public getSku() method.

The applyDiscount() method is defined only in Product. SmartPhone inherits it through ElectronicItem. FoodItem treats the expiry date itself as valid and considers a product expired when today's date is later; ISO Y-m-d date strings can be compared in chronological order.

### Attempting to override a final method

As a separate experiment, temporarily add this inside FoodItem (do not leave the method in the working version):

```php
public function getSku(): string
{
    return parent::getSku();
}
```

Run `php q2-inheritance/index.php`. The expected PHP fatal error is:

```text
Cannot override final method Product::getSku()
```

PHP will also include the file path and line number. Copy the actual error from your terminal. Remove the temporary method and rerun the program.

The error occurs because getSku() is final in Product. FoodItem can inherit it, but it cannot replace its implementation. getSummary() is deliberately not final because the instructions require subclasses to extend the summary.

## Q3 - Polymorphism

```powershell
php q3-polymorphism/index.php
```

### Expected output

```text
DCIT 201 study materials checkout at Legon
Amount: GHS 200.00 | MTN Mobile Money (0240000000) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Card ending in 2247 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Mobile money number must be 10 digits starting with 0.
```

### How checkout() handles different payment objects

The checkout() function accepts any object that implements PaymentMethod. It calls the same getName() and getFee() methods for every object. PHP uses the implementations belonging to the actual object at runtime. MobileMoney calculates 1%, CardPayment calculates 2.5%, CashPayment returns zero, and BankTransfer returns GHS 3.50. checkout() does not need to check the object type.

For a gift voucher, add a new GiftVoucher class implementing PaymentMethod and define getName() and getFee() according to the voucher's rules. A GiftVoucher object can then be passed to checkout(), or added to the array of payment methods. The interface, checkout() function and existing payment classes do not need to change.

## Q4 - Abstraction

```powershell
php q4-abstraction/index.php
```

### Expected output

```text
CSV report:
Name,Course,Score
Samuel Owusu,DCIT 201,85
Nana Antwi,DCIT 201,78
Precious Boateng,DCIT 201,92
Nii Quaye,DCIT 201,69
Records: 4 | Generated on 2026-12-28
Saved: output/dcit201-lab-scores.csv

MD report:
# DCIT 201 Lab Scores

| Name | Course | Score |
| --- | --- | --- |
| Samuel Owusu | DCIT 201 | 85 |
| Nana Antwi | DCIT 201 | 78 |
| Precious Boateng | DCIT 201 | 92 |
| Nii Quaye | DCIT 201 | 69 |

Records: 4 | Generated on 2026-12-28
Saved: output/dcit201-lab-scores.md

Cannot instantiate abstract class ReportExporter.
```

The reports are written to q4-abstraction/output/ regardless of the current working directory. The CSV footer is a plain metadata line, as required, rather than another student row.

### Why export() is final while formatHeader() and formatRow() are abstract

Every report must follow the same procedure: make the header from the first row's column names, format each row, and then add a footer. export() is final so a subclass cannot change that order. The formatting methods are abstract because CSV and Markdown represent their headers and rows differently. Each concrete subclass must provide its own implementation of those methods.

### Roles of the interface, abstract class and trait

Exportable is an interface. It specifies the export() and getFileExtension() methods any exporter must provide, so saveReport() can accept any exporter.

ReportExporter is an abstract class. It stores shared title and date properties, defines the fixed export procedure and shares footer logic, while leaving header and row formatting to the subclasses. It cannot be instantiated directly.

Timestampable is a trait. It supplies the reusable stamp() method to ReportExporter without requiring a separate parent class.

## AI use

ChatGPT generated this reference implementation and explanations, so it is a study resource rather than independently authored assignment work. Use it to understand each requirement, write your own implementation and document your actual permitted AI use accurately. Do not represent AI-generated code as your own.

## Local verification

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

The assignment also requires at least five meaningful commits, a genuinely public repository, both exported files committed, and a ZIP downloaded from your own repository. Those steps must reflect your actual independently written work; this reference archive does not create or verify a GitHub repository.

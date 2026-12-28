# DCIT 201 Assignment 2 - PHP

**Full name:** Samuel Opoku Acheampong  
**Student ID:** 22472219  
**Department:** Computer Science, University of Ghana

[GitHub repository](https://github.com/sammie-py/dcit201-assignment2-php-22472219)



## Q1 - Encapsulation

```powershell
php q1-encapsulation/index.php
```

### Output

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

The test includes every grade boundary and checks invalid student IDs, whitespace-only names, invalid scores, duplicated courses and invalid course codes. getScore() returns null when the course is missing; getGrade() then returns N/A. Grade thresholds also handle decimal scores, for example 79.5 receives B+ because it is below 80.

## Q2 - Inheritance

```powershell
php q2-inheritance/index.php
```

### Output (source-derived; confirm locally)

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

The applyDiscount() method is defined only in Product. It rejects non-finite percentages and percentages outside 0–100. SmartPhone inherits it through ElectronicItem. FoodItem treats the expiry date itself as valid and considers a product expired when today's date is later; ISO Y-m-d date strings can be compared in chronological order.

### Attempting to override a final method
I temporarily added the following method in `FoodItem.php`:


```php
public function getSku(): string
{
    return parent::getSku();
}
```


The compiler produced this error:

```text
Fatal error: Cannot override final method Product::getSku() in C:\Users\lenovo\Desktop\OneDrive - University of Ghana\LEVEL 200 1ST SEM\DCIT 201\dcit201-assignment2-php-22472219\q2-inheritance\FoodItem.php on line 29
```

The error occurs because getSku() is final in Product. FoodItem can inherit it, but it cannot replace its implementation. getSummary() is deliberately not final because the instructions require subclasses to extend the summary.

## Q3 - Polymorphism

```powershell
php q3-polymorphism/index.php
```

### Output (source-derived; confirm locally)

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

### Output (source-derived; confirm locally)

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

The reports `dcit201-lab-scores.csv` and `dcit201-lab-scores.md` are written to `q4-abstraction/output/` regardless of the current working directory. The exporter uses the first row’s keys to keep column ordering consistent; CSV values containing commas, quotes or line breaks are escaped, and Markdown table values containing pipe characters are escaped. The CSV footer is a plain metadata line, as required, rather than another student row.

### Why export() is final while formatHeader() and formatRow() are abstract

Every report must follow the same procedure: make the header from the first row's column names, format each row, and then add a footer. export() is final so a subclass cannot change that order. The formatting methods are abstract because CSV and Markdown represent their headers and rows differently. Each concrete subclass must provide its own implementation of those methods.

### Roles of the interface, abstract class and trait

Exportable is an interface. It specifies the export() and getFileExtension() methods any exporter must provide, so saveReport() can accept any exporter.

ReportExporter is an abstract class. It stores shared title and date properties, defines the fixed export procedure and shares footer logic, while leaving header and row formatting to the subclasses. It cannot be instantiated directly.

Timestampable is a trait. It supplies the reusable stamp() method to ReportExporter without requiring a separate parent class.

## AI use

I made Chatgpt assist me in creating this README.md file so it looks neatly organized.Then I reviewed it myself. Because of the no AI policy, it left out portions for me to fill. For instance, I performed the attempting to override a final method in question 2 myself and placed the fatal error I copied from the terminal here.
Whenever I get stuck, I ask assistance from chatgptto explain the concepts to me and also practical examples that will make me understand the concepts better.



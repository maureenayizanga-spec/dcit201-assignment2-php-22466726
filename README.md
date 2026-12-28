# dcit201-assignment2-php-22466726
Ayizanga Maureen Anuwe
22466726
https://github.com/maureenayizanga-spec/dcit201-assignment2-php-22466726.git

QUESTION1 

how to run
```
php q1-encapsulation/index.php
```

output

```
Student: Ama Mensah (12345678)
Average with no scores: 0
DCIT 201, 85: added
MATH 122, 72.5: added
STAT 111, 58: added
DCIT 203, 105 (above 100): rejected
DCIT 201, 90 (duplicate): rejected
dcit201, 60 (bad format): rejected
Score for DCIT 201: 85
Courses: 3
Average: 71.83
Grade for DCIT 201: A
Grade for MATH 122: B
Grade for STAT 111: D+
Grade for UGRC 110: N/A
Empty name: Name cannot be empty.
Access scores: Cannot access private property StudentRecord::$scores
Change ID: Cannot modify readonly property StudentRecord::$studentId

```
answer
```
`private` controls who can access a property: only code inside the class can read or change it. `readonly` controls how often it can be set: once, and never again after that.

`$studentId` is public so other code can read it, and readonly so nobody can change it after the record is created. `$scores` is private because it must change as courses are added, but only through `addScore()`, which checks each course code and score first. `readonly` would not work for `$scores`, since the array could not be updated.
```



QUESTION 2

how to run
```
php q2-inheritance/index.php
```

output
```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-15
Electric Kettle (EL-001) - GHS 180.00, warranty 12 months
Tecno Spark (PH-001) - GHS 1,500.00, warranty 24 months, 128GB storage
FD-001 expired? No
FD-002 expired? Yes
After 10% discount: Tecno Spark (PH-001) - GHS 1,350.00, warranty 24 months, 128GB storage
SmartPhone instanceof Product? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```
error
```
PHP Fatal error:  Cannot override final method Product::getSku() in Product.php on line 47
```


answer
```
getSku() is declared final in Product, so no subclass is allowed to override it. PHP stops with a fatal error.
```

```
SmartPhone can use $this->name because name is protected, so child and grandchild classes can access it. It cannot use $this->sku because sku is private, so only code inside Product can access it. Subclasses read it through getSku().
```


QUESTION3

output
```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Rejected: Phone number must be 10 digits starting with 0.
```
 answer
 ```
 checkout() accepts any object that implements PaymentMethod and calls getName() and getFee() on it. Each class has its own version of these methods, so PHP runs the version belonging to the object passed in. The code in checkout() never changes, but the result does.

To support a gift voucher, I would add a new class, such as GiftVoucher, that implements PaymentMethod with its own getName() and getFee(), then create an object of it where it is needed. I would not need to change checkout(), the interface or the other payment classes.
 ```


QUESTION4 

output
```
ID,Name,Score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Efua Owusu,64
Records: 3. Generated on 2026-12-28

Saved to output/lab_scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Efua Owusu | 64 |

Records: 3. Generated on 2026-12-28

Saved to output/lab_scores.md

Cannot instantiate abstract class ReportExporter
```

answer
```
export() is final because every report must follow the same steps (header, rows, footer), so subclasses must not change that order. formatHeader() and formatRow() are abstract because each format writes them differently, so every subclass must provide its own version.

The interface Exportable is a contract: it says what an exporter can do, so saveReport() accepts any exporter.
The abstract class ReportExporter holds the shared data and steps, and leaves the formatting to subclasses. It cannot be instantiated.
The trait Timestampable is reusable code (stamp()) that any class can include without inheriting from another class.
```




i used ai to troubleshoot and learn things i havent seen before































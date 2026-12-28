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





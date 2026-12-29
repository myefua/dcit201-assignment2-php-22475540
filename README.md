# dcit201-assignment2-php-22475540
Priscilla Efua Nkrumah's DCIT 201 Assignment 2: Object-Oriented Programming in PHP (encapsulation, inheritance, polymorphism, and abstraction).

NAME: PRISCILLA EFUA NKRUMAH
STUDENT ID: 22475540
LINK: https://github.com/myefua/dcit201-assignment2-php-22475540

HOW TO RUN EACH QUESTION
QUESTION 1
php q1-encapsulation/index.php

QUESTION 2
php q2-inheritance/index.php

QUESTION 3
php q3-polymorphism/index.php

QUESTION 4
php q4-abstraction/index.php


OUTPUTS TO EACH QUESTION
QUESTION 1
Student: Priscilla Efua Nkrumah (22475540)
Add CBAS 210 (94): JUST ADDED IT!
Add your STAT 223 (84): JUST ADDED IT!
Add your score > 100: Rejected, please
Add a duplicate: Rejected, please
Add a bad code: Rejected, please
Your count: 2
Your average score: 89
Here is your CBAS 210 grade: A
 Here is your STAT 223 grade: A
Missing course grade: N/A
There is an empty name error: Name cannot be empty.
There isan error with accessing the scores: Cannot access private property StudentRecord::$scores
There is a StudentId change error: Cannot modify readonly property StudentRecord::$studentId

QUESTION 2
Cindibell Jasmine Rice 5kg (CB-101) - GHS 120.00 (Its Expiry date: 2029-05-01)
Oba Spaghetti (OS-112) - GHS 25.00 (Its Expiry date: 2026-07-04)
Hisense TV 32" (HI-201) - GHS 1,800.00 (Warranty of product: 12 months)
iPhone 18 Pro Glacierr (IP-001) - GHS 28,200.00 (Warranty of product: 18 months) (512GB)
Rice has sadly expired: no
Pasta has sadly expired: yes
This is your iPhone after 13% discount: iPhone 18 Pro Glacierr (IP-001) - GHS 24,534.00 (Warranty of product: 18 months) (512GB)
instanceof Product: yes
Parent of SmartPhone: ElectronicItem

QUESTION 3
MoMo (MTN - 0531564587) | Amount: 200.00 | Fee: 2.00 | Total: 202.00
Card (*4444) | Amount: 200.00 | Fee: 5.00 | Total: 205.00
Cash | Amount: 200.00 | Fee: 0.00 | Total: 200.00
Bank Transfer (CalBank) | Amount: 200.00 | Fee: 3.50 | Total: 203.50
Your total fees: 10.50
Invalid phone has been rejected: Phone must be 10 digits starting with 0.

QUESTION 4
//// CSV ////
Student,Course,Score
Eunice Bekoe,DCIT 203,98
Kofi Lord Amoako,DCIT 201,74
Esi Owusu Bempah,DCIT 207,92
Records: 3 | Generated on 2026-12-29

It has been saved: output/lab-scores.csv

//// Markdown ////
# Lab Scores

| Student | Course | Score |
| --- | --- | --- |
| Eunice Bekoe | DCIT 203 | 98 |
| Kofi Lord Amoako | DCIT 201 | 74 |
| Esi Owusu Bempah | DCIT 207 | 92 |
Records: 3 | Generated on 2026-12-29

Saved: output/lab-scores.md

You cannot instantiate ReportExporter(FAILED): Cannot instantiate abstract class ReportExporter


Answers to the README.md
QUESTION 1
 private prevents access to the property outside of the class. readonly prevents the property from being reassigned after the constructor. $studentId is public readonly so other classes may read the id but not modify it. $scores however are private so only go through the checks in addScore().

QUESTION 2
 $this->name may be used by SmartPhone since it is protected. $this->sku however cannot be used since it is private from Product. Overriding getSku() in FoodItem will result in an error since getSku() in Product is final.
output of overriding sku
Fatal error: Cannot override final method Product::getSku() in 

  QUESTION 3
  In checkout(), $method->getName() and $method->getFee() will use the method belonging to that object from whichever class. For adding a gift voucher, all that is needed is a new class, GiftVoucher that implements the PaymentMethod interface. checkout() does not need to be modified.

QUESTION 4
 export() is final to ensure all exporters use the same format of header, rows and footer. formatHeader() and formatRow() are abstract because each exporter will implement their own formatting. The interface provides the expectations. An abstract class provides common properties or code. A trait provides more common code such as the stamp() function.


STATEMENT REGARDING USE OF AN AI TOOL:
I used an AI tool to gain knowledge regarding the difference between catching Errors and Exceptions for failures involving abstract class implementations, and regarding the implementation of traits such as compile time mixing. I wrote and implemented all the code and checked to ensure that it works.
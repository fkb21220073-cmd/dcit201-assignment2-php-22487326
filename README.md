# dcit201-assignment2-php-22487326
DCIT 201: Programming I — Assignment 2 (OOP Principles in PHP)

• Name: FREDERICK KWAKU BOADU
• Student ID: 22487326
• Repository: https://github.com//dcit201-assignment2-php-22487326

                  
				  How to Run Each Question

• Q1: cd q1-encapsulation && php index.php
• Q2: cd q2-inheritance && php index.php
• Q3: cd q3-polymorphism && php index.php
• Q4: cd q4-abstraction && php index.php

                 
				 
				 
				   PROGRAM OUTPUTS


Q1: q1-encapsulation/index.php

Student: Ama Mensah (ID: 22487326)
Initial Average: 0

== Adding Scores ==
Add DCIT 201 (84.5): Success
Add DCIT 203 (72.0): Success
Add MATH 223 (58.0): Success

== Invalid Additions (Should Fail) ==
Score > 100 (105): Failed
Duplicate DCIT 201: Failed
Bad course code 'dcit201': Failed

=== Summary & Grades ===
Courses Recorded: 3
Average Score: 71.5
DCIT 201 Grade: A
DCIT 203 Grade: B
MATH 223 Grade: D+
UNADDED 101 Grade: N/A

=== Encapsulation & Readonly Checks ===
Caught empty name error: Student name cannot be empty.
Caught private property access error: Cannot access private property StudentRecord::$scores
Caught readonly modification error: Cannot modify readonly property StudentRecord::$studentId





         Q2: q2-inheritance/index.php


=== Product Summaries ===
Fresh Milk 1L (FD-001) - GHS 28.00 | Expires: 2026-10-01
Jasmine Rice 5kg (FD-002) - GHS 120.00 | Expires: 2027-06-15
Electric Kettle (EL-101) - GHS 180.00 | Warranty: 12 months
Samsung Galaxy A55 (SP-201) - GHS 4500.00 | Warranty: 24 months | Storage: 256GB

=== Expiry Checks (Today: 2026-12-25) ===
Is Milk expired? Yes
Is Rice expired? No

=== Applying 10% Discount to SmartPhone ===
Samsung Galaxy A55 (SP-201) - GHS 4050.00 | Warranty: 24 months | Storage: 256GB

=== Inheritance Verification ===
SmartPhone instanceof Product: true
Parent class of SmartPhone: ElectronicItem


        Q3: q3-polymorphism/index.php

=== Checkout Transactions (Amount: GHS 200.00) ===
Method: MTN Mobile Money (0241564567) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Method: Card ending in 4544 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Method: Cash Payment | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Method: Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

Total Fees Across All Methods: GHS 10.50

=== Invalid Mobile Money Number Test ===
Caught expected exception: Mobile money number must be 10 digits starting with 0.





       Q4: q4-abstraction/index.php

=== CSV Export ===
Student ID,Name,Score
22480001,Akua Mensah,88
22480002,Kwaku Boadu,74
22480003,Efua Asante,91
Total records: 3 | Generated on 2026-12-27

=== Markdown Export ===
# DCIT 201 Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 22480001 | Akua Mensah | 88 |
| 22480002 | Kwaku Boadu | 74 |
| 22480003 | Efua Asante | 91 |

*Total records: 3 | Generated on 2026-12-27*

=== Saving Files ===
Saved CSV to: output/lab_scores.csv
Saved Markdown to: output/lab_scores.md

=== Abstract Class Instantiation Check ===
Caught expected error: Cannot instantiate abstract class ReportExporter





Question 1: Encapsulation

 A private property can only be accessed or modified inside the class where it is declared, though its value can still be updated internally. A readonly property can be initialized only once (typically in the constructor) and cannot be modified afterward, even from inside the class.
 $studentId can be read freely outside the class without boilerplate getters while remaining permanently immutable once created. In contrast, $scores changes over time as courses are added, so keeping it private forces all updates through addScore() to validate course codes, score bounds, and duplicates.





Question 2: Inheritance

 $name is declared protected in Product, making it accessible to subclasses (ElectronicItem and SmartPhone). $sku is declared private in Product, so only Product itself can access it directly; subclasses must use getSku().

Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 22

getSku() is declared final in Product, which prevents any child class from overriding it and altering how stock codes are reported.






Question 3: Polymorphism

checkout() type-hints the PaymentMethod interface. At runtime, PHP uses polymorphic dynamic dispatch to call the specific getName() and getFee() implementation belonging to whichever object was passed in.
• Supporting a new payment type (e.g., GiftVoucher):
Create a GiftVoucher class implementing PaymentMethod (getName() and getFee()).
 checkout(), the PaymentMethod interface, and all existing payment classes stay unchanged.





Question 4: Abstraction

 export() implements the Template Method pattern—it enforces the fixed export sequence (header → rows → footer) so subclasses cannot alter the structure. formatHeader() and formatRow() are abstract because each file format (CSV vs. Markdown) formats headers and rows differently and must supply its own implementation.

 Interface (Exportable) defines the public contract (export() and getFileExtension()) that saveReport() depends on.
	 Abstract Class (ReportExporter) holds shared state ($title, $date) and shared template workflow (export(), formatFooter()).
	 Trait (Timestampable) provides reusable timestamp formatting (stamp()) independent of the inheritance hierarchy.

AI Tool Disclosure

I used Google Gemini to breakdown the assignment specifications and structure my README.md.From the begining i was lost until i made the AI take me through it step by step. I tested all codes , ran, and reviewed all PHP code myself and understand how every line works.

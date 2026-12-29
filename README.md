# dcit201-assignment2-php-22476020

Q1
private controls who can access a property, while readonly controls whether it can be changed after its first set. 
$studentId is public readonly because other code may read it, but a student's ID should never changeafter the object is created.
$scores is private because scores must only be addedthrough addScore(), which validates them.
it is not readonly because new scores need to be added over time.

Q2
SmartPhone can use $this->name because $name is protected in Product, and protected properties are inherited by subclasses. it cannot use $this->sku because $sku is private, so only inside Product itself can accessit.
When i tried to override getSku() in FoodItem, PHP gave this error:

Fatal error: Cannot override final method Product::getSku()
this happens because getSku() is declared final in Product, which implies that subclasses are not allowed to replace it.

Q3
checknight() always calls getName and getFee(), but each payment class implements those methods differently. PHP runs the version belonging to the actual object passed in, so the same checkout() code produces different names and fees. this is polymorphism through the PaymentMethod interface.

to add a gift voucher, i woukd create a new GiftVoucher class tha implements PaymentMethod with its own getNmae() and getFee(). i would not need to change checkout() at all.

Q4
export() is final because the export process must always follow the same order: header, rowns, then footer, and subclasses should not change that. formatHeader() and formatRow() are abstract because each format formats them differently, so every subclass must provide its own version. 

The interface Exportable is the contract: it states which methods an exporter must have. the abstract class ReporterExporter provides the shared code and properties, such as the title, datee, footer, and the fixed export() process

AI USE:
I used AI to help explain some errors i encountered in my code

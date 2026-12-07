CREATE DATABASE IF NOT EXISTS lunch_preorder;

USE lunch_preorder;


-- One row for every person with an account (customers AND staff)
CREATE TABLE users
(
UserID Integer AUTO_INCREMENT PRIMARY KEY,
FullName Varchar(100) NOT NULL,
Email Varchar(100) NOT NULL UNIQUE,
PasswordHash Varchar(255) NOT NULL,
Role Varchar(20) NOT NULL DEFAULT 'customer'
);


-- One row for every meal
CREATE TABLE menu_items
(
ItemID Integer AUTO_INCREMENT PRIMARY KEY,
ItemName Varchar(100) NOT NULL,
Price Decimal(6,2) NOT NULL,
ExtraLabel Varchar(50) NOT NULL DEFAULT 'Extra serving',
ExtraPrice Decimal(6,2) NOT NULL DEFAULT 0,
Category Varchar(30) NOT NULL,
ImageFile Varchar(100) NOT NULL,
IsAvailable Integer NOT NULL DEFAULT 1,
IsSpecial Integer NOT NULL DEFAULT 0
);


-- One row for every "this meal is served on this day" (1 = Monday ... 5 = Friday)
CREATE TABLE menu_schedule
(
ScheduleID Integer AUTO_INCREMENT PRIMARY KEY,
ItemID Integer NOT NULL,
DayNumber Integer NOT NULL,
FOREIGN KEY (ItemID) REFERENCES menu_items(ItemID)
);


-- One row for every order
CREATE TABLE orders
(
OrderID Integer AUTO_INCREMENT PRIMARY KEY,
UserID Integer NOT NULL,
PickupDate Date NOT NULL,
PickupTime Time NOT NULL,
Notes Varchar(255),
TotalPrice Decimal(8,2) NOT NULL,
Status Varchar(20) NOT NULL DEFAULT 'Pending',
StaffNote Varchar(255),
CollectedAt Datetime,
FOREIGN KEY (UserID) REFERENCES users(UserID)
);


-- One row for every meal inside an order
CREATE TABLE order_items
(
OrderItemID Integer AUTO_INCREMENT PRIMARY KEY,
OrderID Integer NOT NULL,
ItemID Integer NOT NULL,
Quantity Integer NOT NULL,
Extras Integer NOT NULL DEFAULT 0,
LinePrice Decimal(8,2) NOT NULL DEFAULT 0,
FOREIGN KEY (OrderID) REFERENCES orders(OrderID),
FOREIGN KEY (ItemID) REFERENCES menu_items(ItemID)
);


-- One row for every message sent from the Contact page
CREATE TABLE messages
(
MessageID Integer AUTO_INCREMENT PRIMARY KEY,
SenderName Varchar(100) NOT NULL,
Email Varchar(100) NOT NULL,
MessageText Text NOT NULL,
SentAt Timestamp DEFAULT CURRENT_TIMESTAMP
);
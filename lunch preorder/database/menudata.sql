
USE lunch_preorder;


-- Meals (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile)

INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('Rice & Pigeon Peas', 6.00, 'Extra scoop', 2.00, 'Sides', 'rice-pigeon-peas.png');  
INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('Macaroni Pie', 10.00, 'Extra scoop', 3.00, 'Sides', 'macaroni-pie.png');  
INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('Callaloo', 10.00, 'Extra scoop', 3.00, 'Sides', 'callaloo.png');  
INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('Stew Pork', 18.00, 'Extra portion', 8.00, 'Mains', 'stewed-pork.png');  
INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('Stew Chicken', 16.00, 'Extra piece', 6.00, 'Mains', 'stewed-chicken.png');  
INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('Fried Fish', 13.00, 'Extra piece', 7.00, 'Mains', 'fried-fish.png');  
INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('Potato Salad', 10.00, 'Extra scoop', 3.00, 'Sides', 'potato-salad.png');  
INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('Split Peas Soup', 8.00, 'Extra serving', 8.00, 'Mains', 'split-peas-soup.jpeg');  
INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('Chicken Roti', 15.00, 'Extra serving', 15.00, 'Mains', 'roti.png');  
INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('Beef Roti', 15.00, 'Extra serving', 15.00, 'Mains', 'roti.png');  
INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('Chow Mein', 15.00, 'Extra serving', 15.00, 'Mains', 'chow-mein.jpeg');  
INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('BBQ Chicken', 10.00, 'Extra portion', 5.00, 'Mains', 'bbq-chicken.jpeg');  
INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('Escovitch Fish', 18.00, 'Extra serving', 18.00, 'Mains', 'escovitish-fish.jpeg');  
INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('Vegetable Salad', 10.00, 'Extra serving', 10.00, 'Sides', 'vegetable-salad.jpeg');  
INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('Carrot Rice', 6.00, 'Extra scoop', 2.00, 'Sides', 'carrot-rice.jpeg');  
INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('Potato Pie', 10.00, 'Extra serving', 10.00, 'Sides', 'potato-pie.jpeg');  
INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('Pigeon Peas', 10.00, 'Extra scoop', 3.00, 'Sides', 'pigeon-peas.jpeg');  
INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('Buss Up Shot', 12.00, 'Extra Buss Up Shot', 12.00, 'Mains', 'buss-up-shot.jpeg');  
INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('Grenadian Oil Down', 18.00, 'Extra serving', 18.00, 'Mains', 'oil-down.jpg');  
INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('Lasagna', 18.00, 'Extra serving', 18.00, 'Mains', 'lasagna.jpeg');  
INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('Grilled Chicken', 15.00, 'Extra portion', 7.00, 'Mains', 'grilled-chicken.jpeg');  
INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('Grilled Fish', 18.00, 'Extra portion', 8.00, 'Mains', 'grilled-fish.jpeg');  -- 22
INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('Chinese Fried Rice', 16.00, 'Extra serving', 16.00, 'Mains', 'chinese-fried-rice.jpeg');  
INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('Spring Rolls (3 pcs)', 8.00, 'Extra spring roll', 3.00, 'Mains', 'spring-rolls.jpeg');  
INSERT INTO menu_items (ItemName, Price, ExtraLabel, ExtraPrice, Category, ImageFile) VALUES ('Macaroni Salad', 5.00, 'Extra scoop', 2.00, 'Sides', 'macaroni-salad.jpeg');  


-- Weekly Schedule (ItemID, DayNumber)

-- Monday (1)
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (1, 1);
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (2, 1);
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (3, 1);
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (4, 1);
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (5, 1);
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (6, 1);
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (7, 1);

-- Tuesday (2)
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (8, 2);
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (9, 2);
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (10, 2);

-- Wednesday (3)
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (11, 3);
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (12, 3);
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (13, 3);
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (14, 3);
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (15, 3);
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (16, 3);
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (17, 3);

-- Thursday (4)
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (18, 4);
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (19, 4);

-- Friday (5)
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (20, 5);
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (21, 5);
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (22, 5);
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (23, 5);
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (24, 5);
INSERT INTO menu_schedule (ItemID, DayNumber) VALUES (25, 5);
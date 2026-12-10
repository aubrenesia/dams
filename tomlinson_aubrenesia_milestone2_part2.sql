-- Name: Aubrenesia Tomlinson
-- Project: Disaster Aid Management System
-- Milestone 2, Part 2: Database Implementation and SQL Queries
-- Target database: MySQL 8.0.16 or later, using InnoDB.
-- All names and email addresses are fictional sample data.
--

-- PART A: DATABASE IMPLEMENTATION

-- 1. Reset, create, and select the project database.
DROP DATABASE IF EXISTS disaster_db;
CREATE DATABASE disaster_db;
USE disaster_db;

-- 2. Create all five tables, primary keys, relationships, and constraints.
CREATE TABLE user (
    user_id INT PRIMARY KEY AUTO_INCREMENT ,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    user_address VARCHAR(255),
    role VARCHAR(50) NOT NULL,
    CHECK (role IN ('Admin', 'Disaster Victim', 'Relief Worker'))
);

CREATE TABLE shelter (
    shelter_id INT PRIMARY KEY AUTO_INCREMENT,
    shelter_name VARCHAR(100) NOT NULL,
    shelter_address VARCHAR(255) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES user(user_id)
        ON DELETE RESTRICT
);

CREATE TABLE inventory (
    item_id INT PRIMARY KEY AUTO_INCREMENT,
    item_name VARCHAR(100) NOT NULL,
    item_count INT NOT NULL,
    shelter_id INT NOT NULL, 
    FOREIGN KEY (shelter_id) REFERENCES shelter(shelter_id)
        ON DELETE RESTRICT,
    UNIQUE (shelter_id, item_name),
    CHECK (item_count >= 0)
);

CREATE TABLE order_request (
    order_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    shelter_id INT NOT NULL,
    order_address VARCHAR(255) NOT NULL,
    order_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    order_status VARCHAR(50) NOT NULL DEFAULT 'Pending',
    FOREIGN KEY (user_id) REFERENCES user(user_id)
        ON DELETE RESTRICT,
    FOREIGN KEY (shelter_id) REFERENCES shelter(shelter_id)
        ON DELETE RESTRICT,
    CHECK (order_status IN ('Pending', 'Approved', 'Denied'))
);

CREATE TABLE order_item (
    order_item_id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    item_id INT NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES order_request(order_id)
        ON DELETE CASCADE,
    FOREIGN KEY (item_id) REFERENCES inventory(item_id)
        ON DELETE RESTRICT,
    UNIQUE (order_id, item_id),
    CHECK (quantity > 0)
);

-- 3. Insert initial data into every table.
-- Main tables: User, Shelter, OrderRequest
-- Users: 6 disaster victims, 5 relief workers, 2 admin
INSERT INTO user (first_name, last_name, email, password_hash, user_address, role) VALUES
('Jacob', 'Firtos', 'jacobfirtos@example.com', '$2a$12$hD4JLuLAQZ3wYyf7d4jDDezC3y2MEuLf76EDk2CNEMCP5ES66QTYm', '123 River St', 'Disaster Victim'),
('Camilo', 'Soto Cordovez', 'camilosotocordovez@example.com', '$2a$12$AhU9iDwiY81Ize1fBk.WZObFFOCc8SFzWbVctnWOXTS1IlAX.F6WK', '456 Union Ave', 'Disaster Victim'),
('Taylor', 'Channell', 'taylorchannell@example.com', '$2a$12$oQtgMDWBy3Pj1Jge.zzGEOI5XnlvXLkcF2rqHymPtmDKqWvvBzuFS', '789 Apple Ln', 'Disaster Victim'),
('Shay', 'Armstrong', 'shayarmstrong@example.com', '$2a$12$FUdfRIn.PRTwl6Cs9LPa4.krgyNC9OAj1M0y2rPcwfAYcg9VgfnmS', '101 Cable Hwy', 'Disaster Victim'),
('Jonah', 'Melanson', 'jonahmelanson@example.com', '$2a$12$AbrYLlvhmifY7kR1bzJ/WOlOTF/KiO8ezmj31UoSrkLlObLlNu.HS', '202 Maple Ct', 'Disaster Victim'),
('Ashleyn', 'Malik', 'ashleynmalik@example.com', '$2a$12$r.XH4/McxKQr7vkNTkBsHOX7JAKRsfAvyTTF0CWL/uJXavSxnKuSa', NULL, 'Relief Worker'),
('Alex', 'Benedict', 'alexbenedict@example.com', '$2a$12$vKGBDj7fg49pyM34RhmyyeHRYNBPzOkzqaGcGvuiPUHULw31e.Te2', NULL, 'Relief Worker'),
('Amelie', 'Toews', 'amelietoews@example.com', '$2a$12$K90YBwe/yk1jgkwdE7Xa8ODVG65UlT.qDglRzv8gHdAA0gYxlZ/1y', NULL, 'Relief Worker'),
('Sylvie', 'Griffin', 'sylviegriffin@example.com', '$2a$12$qAkFFSChXx/XDZ8W6XNIbOiOPm4o71yzLsdHlVjEnpChVGyKOI7re', NULL, 'Relief Worker'),
('Bree', 'Tomlinson', 'breetomlinson@example.com', '$2a$12$5pfW5PjbRTirx/opV3BzMeoV5RWIVaq/B8qq3N9OnI0Hjp7nPtB8W', NULL, 'Admin'),
('Ava', 'Lassiter', 'avalassiter@example.com', '$2a$12$rXau2XOLiRw5jC.Bac9rU7wNnCGZ4x.k1El4p3Ld0soBqrsebwfW/', '303 Pine St', 'Disaster Victim'),
('Airyn', 'Garcia', 'airyngarcia@example.com', '$2a$12$w2xQkKTUn/GNQ1cTxmuaRh6j2y/.NKcN7v80R/JbiWlYRnBnkOY5q', NULL, 'Relief Worker'),
('Christopher', 'Rubalcava', 'christopherrubalcava@example.com', '$2a$12$.l3lLRmI.mH4tzUDp3W5IvijcmhBZq9VUnDuBVJC41K77IgO7eyyq', NULL, 'Admin')
;

-- Shelters: 12 Shelters
INSERT INTO shelter (shelter_name, shelter_address, user_id) VALUES
('Hope Shelter', '100 Hope St', 6),
('Love Shelter', '200 Love St', 6),
('Faith Shelter', '300 Faith St', 6),
('Grace Shelter', '400 Grace St', 7),
('Mercy Shelter', '500 Mercy St', 7),
('Peace Shelter', '600 Peace St', 8),
('Unity Shelter', '700 Unity St', 8),
('Harmony Shelter', '800 Harmony St', 8),
('Serenity Shelter', '900 Serenity St', 9),
('Bliss Shelter', '1000 Bliss St', 9),
('Joy Shelter', '1100 Joy St', 12),
('Contentment Shelter', '1200 Contentment St', 12);

-- Order Requests: 11 requests
INSERT INTO order_request (user_id, shelter_id, order_address, order_date, order_status) VALUES
(1, 1, '123 River St', '2026-10-31', 'Pending'),
(2, 1, '456 Union Ave', '2026-10-31', 'Approved'),
(2, 2, '456 Union Ave', '2026-11-01', 'Denied'),
(3, 3, '789 Apple Ln', '2026-11-02', 'Pending'),
(5, 5, '202 Maple Ct', '2026-11-04', 'Approved'),
(4, 6, '101 Cable Hwy', '2026-11-05', 'Denied'),
(4, 7, '101 Cable Hwy', '2026-11-06', 'Pending'),
(1, 8, '123 River St', '2026-11-06', 'Approved'),
(11, 4, '303 Pine St', '2026-11-07', 'Denied'),
(11, 8, '303 Pine St', '2026-11-08', 'Pending'),
(11, 5, '303 Pine St', '2026-11-08', 'Approved');

-- Supporting table: Inventory (item_id is assigned 1-11 in this order)
INSERT INTO inventory (item_name, item_count, shelter_id) VALUES
('Bottled Water', 250, 1),
('Bottled Water', 400, 2),
('Bottled Water', 100, 8),
('First Aid Kits', 10, 2),
('Flashlights', 15, 2),
('Flashlights', 20, 6),
('Batteries', 30, 3),
('Batteries', 55, 4),
('Canned Spam', 25, 5),
('Canned Beans', 30, 7),
('Can Opener', 100, 10);

-- Bridging table: Order Items (order_id, item_id, quantity)
-- Every item belongs to the same shelter as its order (order 11, shelter 5: Canned Spam).
INSERT INTO order_item (order_id, item_id, quantity) VALUES
(1, 1, 5),     -- order 1  (shelter 1): Bottled Water
(2, 1, 10),    -- order 2  (shelter 1): Bottled Water
(3, 4, 4),     -- order 3  (shelter 2): First Aid Kits
(3, 5, 2),     --                       Flashlights
(4, 7, 1),     -- order 4  (shelter 3): Batteries
(5, 9, 6),     -- order 5  (shelter 5): Canned Spam
(6, 6, 1),     -- order 6  (shelter 6): Flashlights
(7, 10, 4),    -- order 7  (shelter 7): Canned Beans
(8, 3, 3),     -- order 8  (shelter 8): Bottled Water
(9, 8, 2),     -- order 9  (shelter 4): Batteries
(10, 3, 8),    -- order 10 (shelter 8): Bottled Water
(11, 9, 3);

-- PART B: SQL QUERIES (Queries 1-15)

-- Basic Data Retrieval
-- Query 1: Retrieve all columns from the shelter table so a worker can see every relief center and its assigned worker.
SELECT *
FROM shelter;

-- Query 2: Retrieve only the order ID and status from the order_request table to track where each order stands.
SELECT order_id, order_status
FROM order_request;

-- Filtering Data
-- Query 3: Use WHERE to retrieve the first and last names of all relief workers from the user table.
SELECT first_name, last_name
FROM user
WHERE role = 'Relief Worker';

-- Query 4: Use WHERE with BETWEEN to find orders placed from Nov 1 to Nov 5, 2026.
SELECT *
FROM order_request
WHERE order_date BETWEEN '2026-11-01' AND '2026-11-05';

-- Query 5: Use WHERE with LIKE to find inventory items whose name starts with "Canned".
SELECT *
FROM inventory
WHERE item_name LIKE 'Canned%';

-- Sorting Data
-- Query 6: Sort inventory from lowest to highest stock to show which items are running low (ORDER BY ASC).
SELECT *
FROM inventory
ORDER BY item_count ASC;

-- Query 7: Sort users by last name from Z to A to review the account list (ORDER BY DESC).
SELECT *
FROM user
ORDER BY last_name DESC;

-- Aggregate Functions
-- Query 8: Use COUNT() to find how many order requests have been submitted in total.
SELECT COUNT(*) AS total_orders
FROM order_request;

-- Query 9: Use AVG() to find the average number of units in stock per inventory record.
SELECT AVG(item_count) AS average_item_count
FROM inventory;

-- Grouping Data
-- Query 10: Use GROUP BY to count how many different items each shelter stocks.
SELECT shelter_id, COUNT(*) AS item_types
FROM inventory
GROUP BY shelter_id;

-- Query 11: Use GROUP BY to count how many orders are in each status (Pending, Approved, Denied).
SELECT order_status, COUNT(*) AS total_orders
FROM order_request
GROUP BY order_status;

-- Updating Data
-- Query 12: A relief worker approves pending order 1.
UPDATE order_request
SET order_status = 'Approved'
WHERE order_id = 1 AND order_status = 'Pending';

-- Query 13: Reduce shelter 1's bottled water by the 5 units that approved order 1 requested.
UPDATE inventory
SET item_count = item_count - 5
WHERE item_id = 1 AND item_count >= 5;

-- Deleting Data (run last)
-- Query 14: Remove the order lines of pending order 10 first, so no order_item row points at a deleted order.
DELETE FROM order_item
WHERE order_id = 10;

-- Query 15: Delete pending order 10 itself, now that it has no dependent order lines.
DELETE FROM order_request
WHERE order_id = 10 AND order_status = 'Pending';

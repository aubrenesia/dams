
# Disaster Aid Management System (DAMS)
Aubrenesia Tomlinson

COSC 459, Fall 2026, Morgan State University
## 1. Overview: What it is, What it solves, Who its for
What it is: DAMS is a management system that allows people affected by disaster events to browse various relief shelters. Disaster Victims browse shelters and request supplies. Workers manage inventory and review order requests.

What it solves: When disaster strikes, it can be difficult for someone who is experiencing said disaster to know where to locate resources and relief. It becomes more and more complex to keep track of all those in need. DAMS keeps every shelter’s inventory and every request in one database, so stock is checked before a request is approved.

Who it's for: 
- Disaster Victims: can browse shelters, request aid, view order history
- Relief Workers: update inventory, approve/deny orders

## 2. Setup & Installation
**Required software**

| Software | Version |
|---|---|
| MAMP (MySQL + PHP) | 5.0.6, default port 8888 |
| PHP | 8.0 or later (uses `mysqli`) |
| MySQL | 8.0.16 or later (the schema uses `CHECK` constraints and InnoDB) |
| Browser | Any current browser |

**Steps**

    1. Copy dams_ui folder into MAMP's `htdocs` folder and start MAMP web server.
    2. Open phpMyAdmin from MAMP -> Import -> `tomlinson_aubrenesia_milestone2_part2.sql`.
    3. Import `demo_passwords.sql` (for demo purposes: allows every user to log in with `password123`).
    4. Open http://localhost:8888/dams_ui/  (MAMP port).

**Database connection**

The connection settings are at the top of `db.php`:

```php
$servername = "localhost";
$username   = "root";
$password   = "root";      // MAMP default
$dbname     = "disaster_db";
```
## 3. Database Documentation
The database is `disaster_db` (MySQL 8, InnoDB) with five tables.

| Table | Purpose | Primary key | Foreign keys |
|---|---|---|---|
| `user` | Disaster Victim; Relief Worker; Admin | `user_id` | none |
| `shelter` | Contains name, address, inventory of each shelter | `shelter_id` | `user_id` references `user` |
| `inventory` |  The items each shelter has in stock and its quantity| `item_id` | `shelter_id` references `shelter` |
| `order_request` |  Contains order name, delivery address, date, status | `order_id` | `user_id` references `user`, `shelter_id` references `shelter` |
| `order_item` |  Each item in an order and its quantity | `order_item_id` | `order_id` references `order_request`, `item_id` references `inventory` |

**Relationships**
- One Relief Worker manages one or many shelters. One shelter is managed by one or many workers.
- One Disaster Victim places zero or many orders. One order belongs to one and only one Disaster victim.
- One shelter can receive many order requests from different people. One order request can
be submitted to exactly one shelter.
- One shelter can have multiple inventory items. One item may belong to many shelters.
- One order request can contain multiple items. One order item belongs to just one order
request
- One inventory item can appear in an order many times. One order item is linked to
exactly one inventory item.

**Constraints and business rules**

    1. A user email address must be unique.
    2. An order request must contain exactly one shelter and a disaster victim User.
    3. Each item in an order must have a quantity of at least one and link to an item in an existing inventory.
    4. The order status should only ever be pending, denied, or approved.
    5. The User who can view the inventory of a shelter must be assigned the relief worker role.

**ER diagram**

[Link to ER diagram](https://imgur.com/a/4g6iiaq)

## 4. Features Implemented & Not Implemented
**Implemented** (Create, Read, Update, Delete plus extras)

| CRUD | What works and how to use it |
|---|---|
| Create | **Sign-up/Login** for victims and workers; **Submit** order requests by selecting shelter, items, and item quantity|
| Read | **Dashboard** shows shelters and order history; **Shelters** lists every shelter with search, and each shelter page shows its inventory; **My Orders** shows order history; Workers see **Aid Requests**, **Inventory** and **Order History** for their shelter |
| Update | **Edit** profile name, email, address; **Change Password** updates password; Workers **update item counts** and **add new items** to shelter inventory; Workers **Approve** or **Deny** orders|
| Delete | **Delete Account** removes a victim profile and order history |
| Extras | Separate victim and worker logins that reject the wrong role; passwords stored with `password_hash` and checked with `password_verify;` bulk approve/deny |

**User roles**
- **Disaster Victim:** signs in on the main login page
- **Relief Worker:** signs in on the separate worker login page; switch between shelters using dropdown.

**Test login accounts for each role**

| Role | Email | Notes |
|---|---|---|
| Disaster Victim | jacobfirtos@example.com | Main test victim account |
| Disaster Victim | camilosotocordovez@example.com | Secondary victim account |
| Relief Worker | ashleynmalik@example.com | Manages the Faith, Hope and Love shelters.|

**Proposed features not implemented**
- **Admin screens:** no working admin screens
- **Shipped status:** no update shipped status implemented
- **Shelter photos:** no per-shelter images.
- **Shipping only:** no option to place a pick-up type order


## 5. Known Bugs & Limitations
- Deleting a user account (and its orders) does not reset inventory counts. If an approved order is deleted, the stock it used is not returned.
- Only Disaster Victims can delete their own account.
- Admin accounts cannot sign in; there is no admin interface.
- All sample users share the same password.
- Approve All skips any order that would drop an item below zero; those orders stay Pending and must be handled one by one.
- The order cart is lost on log out.


## 6. File Structure
```
dams_ui/
├── README.md                      this file
├── tomlinson_aubrenesia_milestone2_part2.sql   creates disaster_db, sample data, and the 15 required queries
├── demo_passwords.sql             sets every sample user's password to password123
├── db.php                         database connection and query helpers
├── auth.php                       sessions, login checks, order creation and approval logic
├── layout.php                     shared page frames: login card, header, tabs
├── login_common.php               shared login handling for both roles
├── picker.php                     item drop-down that filters by shelter
├── styles.css                     all colors, fonts and layout
├── images/
│   └── logo.png                   DAMS logo
├── fonts/
│
│   Victim pages
├── index.php                      redirects to the login page
├── login.php                      victim login
├── signup.php                     victim registration
├── logout.php                     ends the session
├── dashboard.php                  shelters, quick request and recent orders
├── shelters.php                   all shelters with search
├── shelter.php                    one shelter and its inventory
├── request_aid.php                build an order
├── place_order.php                saves an order
├── my_orders.php                  order history
├── profile.php                    view and edit profile
├── password.php                   change password
├── delete_account.php             delete account and orders
│
│   Relief worker pages
├── worker_login.php               worker login
├── worker_dashboard.php           status tiles and incoming orders
├── aid_requests.php               approve or deny orders
├── decide.php                     handles approve, deny, approve all, deny all
├── inventory.php                  update counts and add items
├── order_history.php              past orders with search
└── set_shelter.php                switches the shelter a worker is viewing
```


## 7. Credits & AI Use
- Outside code sourced from GeeksforGeeks.
- AI assistance through review, debugging, testing, and proper syntax usage sourced from Claude and VSCode debugging tools
- Heart logo sourced from contributor [Adnanjaya on Adobe Stock](https://stock.adobe.com/contributor/208302434/adnanjaya?load_type=author&prev_url=detail)
- Bree Serif font from Google Fonts
- Figma used for prototyping
- LucidChart used for ER diagram
- Canva used for presentation

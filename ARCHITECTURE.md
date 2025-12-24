# 🏗️ System Architecture & Data Flow

## Complete System Architecture

```
┌─────────────────────────────────────────────────────────────────┐
│                       THE GRAND THAKAR SYSTEM                   │
├─────────────────────────────────────────────────────────────────┤
│                                                                   │
│  ┌──────────────────┐                  ┌──────────────────┐    │
│  │   USER PANEL     │                  │  ADMIN PANEL     │    │
│  │  user panel.php  │◄─────────────────┤ admin panel.php  │    │
│  │                  │  localStorage    │                  │    │
│  │  • Menu Section  │  events          │  • Add Item      │    │
│  │  • Shopping Cart │  ('menu_updated')│  • Edit Item     │    │
│  │  • Checkout      │                  │  • Delete Item   │    │
│  └────────┬─────────┘                  └──────┬───────────┘    │
│           │                                   │                 │
│           │ loadMenu()                        │ saveMenuItem()  │
│           │ (DOMContentLoaded event)          │ (Modal Submit)  │
│           │                                   │                 │
│           ▼                                   ▼                 │
│  ┌─────────────────────────────────────────────────┐            │
│  │         API GATEWAY                             │            │
│  ├─────────────────────────────────────────────────┤            │
│  │  • api.php?action=menu (GET)                    │            │
│  │  • admin_api.php?action=admin_add_menu (POST)   │            │
│  │  • admin_api.php?action=admin_update_menu       │            │
│  │  • admin_api.php?action=admin_delete_menu       │            │
│  └────────┬────────────────────────────────┬──────┘            │
│           │                                │                    │
│           │ SELECT menu_items              │ INSERT/UPDATE      │
│           │ WHERE is_available=1           │ INTO menu_items    │
│           │                                │                    │
│           ▼                                ▼                    │
│  ┌──────────────────────────────────────────────┐               │
│  │         DATABASE (MySQL)                      │               │
│  ├──────────────────────────────────────────────┤               │
│  │  ┌──────────────────────────────────────┐   │               │
│  │  │  menu_items TABLE                    │   │               │
│  │  ├──────────────────────────────────────┤   │               │
│  │  │ id          │ name          │ price │   │               │
│  │  │ description │ category      │ img   │   │               │
│  │  │ is_available│ created_at    │       │   │               │
│  │  └──────────────────────────────────────┘   │               │
│  │                                              │               │
│  │  ┌──────────────────────────────────────┐   │               │
│  │  │  orders TABLE                        │   │               │
│  │  │  order_items (line items)            │   │               │
│  │  └──────────────────────────────────────┘   │               │
│  └──────────────────────────────────────────────┘               │
│                                                                   │
└─────────────────────────────────────────────────────────────────┘
```

---

## 🔄 Data Flow: Admin Add Item

### Timeline (Detailed)

```
┌─────────────┐
│  TIME: 0s   │  User opens user panel.php in Tab 1
└─────────────┘
     │
     ├─► HTML page renders (with hardcoded 6-item fallback)
     │
     ├─► <script> tags execute
     │
     ├─► document.addEventListener('DOMContentLoaded', ...)
     │
     ├─► loadMenu() called automatically
     │
     └─► fetch('api.php?action=menu')
              │
              ├─► API executes: SELECT * FROM menu_items WHERE is_available=1
              │
              ├─► Returns JSON with all items (12 items from DB)
              │
              └─► JavaScript renders 12 dynamic menu cards
                   │
                   └─► window.menuItemsFromDB = [12 items array]
                        │
                        └─► User sees: 12 menu items from database ✅

┌──────────────┐
│  TIME: 5s    │  Admin opens admin panel.php in Tab 2
└──────────────┘
     │
     └─► Admin navigates to Menu Management section

┌──────────────┐
│  TIME: 8s    │  Admin clicks "Add Item" button
└──────────────┘
     │
     └─► Modal opens with form fields

┌──────────────┐
│  TIME: 12s   │  Admin fills form:
└──────────────┘
     │
     ├─► menuName: "Samosa"
     ├─► menuCategory: "Appetizers"
     ├─► menuPrice: "50"
     └─► menuDescription: "Crispy fried samosa"

┌──────────────┐
│  TIME: 15s   │  Admin clicks "Save" button
└──────────────┘
     │
     ├─► saveMenuItem() function called
     │
     ├─► Collects form data
     │
     ├─► POST to admin_api.php?action=admin_add_menu
     │    {
     │      "name": "Samosa",
     │      "category": "Appetizers",
     │      "price": 50,
     │      "description": "Crispy fried samosa"
     │    }
     │
     ├─► Backend: adminAddMenu() function executes
     │
     ├─► Database: INSERT INTO menu_items
     │    VALUES ('Samosa', 'Appetizers', 50, 'Crispy...', 1)
     │
     ├─► Item inserted into database ✅ (ID: 13)
     │
     ├─► adminAddMenu() returns success response
     │
     ├─► Modal closes
     │
     ├─► Admin panel calls loadMenu() to refresh admin view
     │
     └─► **CRITICAL:** localStorage.setItem('menu_updated', Date.now())

┌──────────────┐
│  TIME: 15.1s │  localStorage event triggered
└──────────────┘
     │
     ├─► Storage event BROADCASTED to all tabs in this domain
     │
     └─► Tab 1 (User Panel) receives storage event
             │
             ├─► event.key = 'menu_updated'
             │
             ├─► window.addEventListener('storage') callback fires
             │
             ├─► if (e.key === 'menu_updated') → TRUE
             │
             ├─► loadMenu() called (NO PAGE RELOAD)
             │
             ├─► fetch('api.php?action=menu')
             │    │
             │    ├─► API executes: SELECT * FROM menu_items WHERE is_available=1
             │    │
             │    ├─► Database returns 13 items (now including new Samosa)
             │    │
             │    └─► Response JSON:
             │         {
             │           "menu_items": [
             │             {...},
             │             {...},
             │             {
             │               "id": 13,
             │               "name": "Samosa",
             │               "price": 50.00,
             │               "description": "Crispy fried samosa",
             │               "category": "Appetizers"
             │             }
             │           ]
             │         }
             │
             ├─► JavaScript renders 13 menu cards
             │
             ├─► window.menuItemsFromDB = [13 items array]
             │
             └─► User sees: "Samosa" appears in menu ✅ (NO REFRESH REQUIRED!)

┌──────────────┐
│  TIME: 15.2s │  User adds new item to cart
└──────────────┘
     │
     ├─► User clicks "Add to Cart" on Samosa
     │
     ├─► addToCart('13' or 'Samosa') called
     │
     ├─► Lookup: window.menuItemsFromDB.find(m => m.id == 13)
     │    Result: {id: 13, name: "Samosa", price: 50, description: "..."}
     │
     ├─► Add to localStorage cart:
     │    {
     │      "id": 13,
     │      "name": "Samosa",
     │      "price": 50,
     │      "description": "Crispy fried samosa",
     │      "qty": 1
     │    }
     │
     ├─► updateCartUI() updates cart display
     │
     ├─► Cart shows: "Samosa × 1 @ 50₹" ✅
     │
     └─► renderCartModal() displays shopping cart

┌──────────────┐
│  TIME: 20s   │  User proceeds to checkout
└──────────────┘
     │
     ├─► User clicks "Checkout" button
     │
     ├─► processCheckout() function called
     │
     ├─► Fetches fresh menu: api.php?action=menu
     │
     ├─► Maps cart items to database IDs:
     │    cart item "Samosa" → menu item id: 13
     │
     ├─► Builds order payload:
     │    {
     │      "items": [
     │        {
     │          "menu_item_id": 13,
     │          "quantity": 1,
     │          "price": 50
     │        }
     │      ],
     │      "total_amount": 50,
     │      "payment_method": "upi"
     │    }
     │
     ├─► POST to orders.php?action=create
     │
     ├─► Backend: Order saved to database
     │
     ├─► Success response with order_id: 1001
     │
     ├─► Order appears in user's activity history ✅
     │
     └─► User sees: "Order placed successfully!" ✅
```

---

## 📡 Cross-Tab Communication

### How Storage Events Work

```
┌─────────────────────────────────────────────────────────────┐
│  Browser (Same Domain: localhost/maitri)                    │
├─────────────────────────────────────────────────────────────┤
│                                                               │
│  ┌──────────────────┐              ┌──────────────────┐    │
│  │  Tab 1           │              │  Tab 2           │    │
│  │  admin panel.php │              │  user panel.php  │    │
│  │                  │              │                  │    │
│  │  localStorage    │◄────────────►│  localStorage    │    │
│  │  .setItem(...)   │  Events      │  .addEventListener  │    │
│  └──────────────────┘              └──────────────────┘    │
│                                                               │
│  When Tab 1 calls:                                            │
│  ┌────────────────────────────────────────────────┐          │
│  │ localStorage.setItem('menu_updated', Date.now())│          │
│  └────────────────────────────────────────────────┘          │
│                          │                                    │
│                          ▼                                    │
│  Browser broadcasts 'storage' event to ALL other tabs         │
│                          │                                    │
│                          ▼                                    │
│  ┌────────────────────────────────────────────────┐          │
│  │ Tab 2 receives 'storage' event                │          │
│  │ {                                              │          │
│  │   key: 'menu_updated',                         │          │
│  │   newValue: '1733347200000',                   │          │
│  │   oldValue: null,                              │          │
│  │   storageArea: localStorage,                   │          │
│  │   url: 'http://localhost/maitri/...'           │          │
│  │ }                                              │          │
│  └────────────────────────────────────────────────┘          │
│                          │                                    │
│                          ▼                                    │
│  ┌────────────────────────────────────────────────┐          │
│  │ Tab 2's event listener callback executes       │          │
│  │ window.addEventListener('storage', function(e) {          │
│  │   if (e.key === 'menu_updated') {              │          │
│  │     loadMenu(); // ← Triggers refresh          │          │
│  │   }                                             │          │
│  │ })                                             │          │
│  └────────────────────────────────────────────────┘          │
│                          │                                    │
│                          ▼                                    │
│  Menu re-fetches and re-renders without page reload ✅       │
│                                                               │
└─────────────────────────────────────────────────────────────┘

IMPORTANT: Storage events do NOT fire in the same tab!
           Admin Tab → sets item → triggers other tabs
           Admin Tab → does NOT trigger its own storage event
```

---

## 🔀 Component Dependencies

```
user panel.php
├─ loadMenu()
│  └─ Depends on: api.php
│  └─ Updates: window.menuItemsFromDB
│  └─ Called by: DOMContentLoaded, storage event
│
├─ addToCart(id)
│  └─ Depends on: window.menuItemsFromDB, localStorage
│  └─ Looks up: item in menuItemsFromDB or menuItems
│  └─ Updates: localStorage (cart)
│
├─ processCheckout()
│  └─ Depends on: api.php (for latest menu)
│  └─ Depends on: orders.php
│  └─ Maps: cart items → menu items
│  └─ Creates: orders in database
│
└─ Storage Event Listener
   └─ Listens for: 'menu_updated' key
   └─ Triggers: loadMenu()

admin panel.php
└─ saveMenuItem()
   └─ Depends on: admin_api.php
   └─ Calls: adminAddMenu() or adminUpdateMenu()
   └─ Triggers: localStorage.setItem('menu_updated', ...)
   └─ Updates: window.menuItemsFromDB

api.php
└─ handleGetMenu()
   └─ Query: SELECT * FROM menu_items WHERE is_available=1
   └─ Returns: JSON array of items

admin_api.php
├─ adminAddMenu()
│  └─ INSERT INTO menu_items
│  └─ Triggers: storage event via admin panel
│
├─ adminUpdateMenu()
│  └─ UPDATE menu_items
│
└─ adminDeleteMenu()
   └─ DELETE FROM menu_items

orders.php
└─ handleCreateOrder()
   └─ Creates: order and order_items
   └─ References: menu_item_id from cart
```

---

## 📊 State Management Flow

```
┌────────────────┐
│ Initial State  │
└────────────────┘
       │
       ▼
┌─────────────────────────────────┐
│ window.menuItemsFromDB = null   │
│ localStorage.cart = []           │
│ isLoggedIn = false              │
└─────────────────────────────────┘
       │
       ▼ (DOMContentLoaded)
┌─────────────────────────────────┐
│ loadMenu() called                │
│ fetch api.php?action=menu        │
└─────────────────────────────────┘
       │
       ▼
┌─────────────────────────────────┐
│ window.menuItemsFromDB = [...]  │ ← Database items
│ Menu cards rendered              │
│ Protected actions disabled       │
│ (user not logged in)             │
└─────────────────────────────────┘
       │
       ▼ (User logs in)
┌─────────────────────────────────┐
│ isLoggedIn = true               │
│ Protected actions enabled        │
│ localStorage.ristorante_logged_in= 'true' │
└─────────────────────────────────┘
       │
       ├─► User adds item to cart
       │
       └─► localStorage.cart = [{id, name, price, qty}, ...]
               │
               ├─► Cart count updated
               ├─► Cart modal displayed
               │
               └─► User proceeds to checkout
                    │
                    └─► processCheckout()
                         │
                         ├─► Fetch fresh menu
                         ├─► Map items → menu_item_ids
                         ├─► POST order
                         │
                         └─► Order created ✅
                              │
                              └─► localStorage.cart = []
                                   (cleared after checkout)
```

---

## 🔗 API Request/Response Examples

### Get Menu (User Panel)

**Request:**
```
GET /api.php?action=menu
```

**Response (200 OK):**
```json
{
  "menu_items": [
    {
      "id": 1,
      "name": "Gujarati Food",
      "description": "Traditional Gujarati cuisine",
      "price": 200.00,
      "category": "Regional",
      "image_url": "img/gujarati_food.jfif"
    },
    {
      "id": 13,
      "name": "Samosa",
      "description": "Crispy fried samosa",
      "price": 50.00,
      "category": "Appetizers",
      "image_url": null
    }
  ]
}
```

### Add Menu Item (Admin Panel)

**Request:**
```
POST /admin_api.php?action=admin_add_menu
Content-Type: application/json

{
  "name": "Samosa",
  "category": "Appetizers",
  "price": 50,
  "description": "Crispy fried samosa"
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "message": "Menu item added successfully"
}
```

### Create Order (Checkout)

**Request:**
```
POST /orders.php?action=create
Content-Type: application/json

{
  "items": [
    {
      "menu_item_id": 13,
      "quantity": 1,
      "price": 50
    }
  ],
  "total_amount": 50,
  "payment_method": "upi"
}
```

**Response (200 OK):**
```json
{
  "success": true,
  "order_id": 1001,
  "message": "Order created successfully"
}
```

---

## ✅ Error Handling Paths

```
loadMenu() ERROR SCENARIOS:
├─ API returns error
│  └─► Log error to console
│  └─► Menu stays as is (fallback to hardcoded items)
│  └─► User can still use hardcoded menu
│
├─ Invalid JSON response
│  └─► catch(error) block catches it
│  └─► Gracefully fails
│  └─► Hardcoded menu remains visible
│
└─ Network timeout
   └─► Fetch timeout
   └─► Fallback to hardcoded items
   └─► User notified (if desired)

addToCart() ERROR SCENARIOS:
├─ Item not found in database
│  └─► try/catch prevents crash
│  └─► console.warn displayed
│  └─► Function returns early (safe)
│
└─ localStorage quota exceeded
   └─► Try/catch catches error
   └─► User notified with toast message

processCheckout() ERROR SCENARIOS:
├─ Menu fetch fails
│  └─► Try/catch catches it
│  └─► Error message shown: "Failed to place order"
│  └─► Order not submitted
│
├─ Non-JSON response from API
│  └─► Detected and handled
│  └─► Error message shown
│
└─ Database order insertion fails
   └─► Server returns error JSON
   └─► User sees error message
   └─► Transaction rolled back
```

---

This comprehensive architecture ensures:
✅ Clear data flow from admin to user  
✅ Real-time synchronization across tabs  
✅ Proper error handling and fallbacks  
✅ State management maintained throughout  
✅ Production-ready system design

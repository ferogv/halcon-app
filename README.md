# Halcón Web Application

## 📌 Project Overview
**Halcón** is a construction material distributor that requires a web application to automate its internal processes.  
The system allows customers to check the status of their orders using their **customer number** and **invoice number**, while company staff manage the full order lifecycle through an **administrative dashboard**.

---

## 🚀 Features
- Public order status lookup (with delivery photo if status = Delivered).
- Order lifecycle management: Ordered → In process → In route → Delivered.
- Role-based access:
  - **Admin**: manage users and roles.
  - **Sales**: register new orders.
  - **Purchasing**: handle external material acquisitions.
  - **Warehouse**: prepare orders, update status.
  - **Route**: upload photos (load & delivery), update status.
- Logical deletion and restoration of orders.
- Search orders by invoice, customer number, date, or status.

---

## 🛠 Methodology
We chose a **Kanban-based Agile approach**:
- Visualize workflow with columns: Backlog → In Progress → Review → Testing → Done.
- Continuous delivery of small increments.
- Flexibility to adapt to evolving requirements.
- Clear Definition of Done: code merged, tested, documented, and deployed.

---

## 📊 Diagrams

### BPMN Diagram
```mermaid
flowchart TB
  subgraph Sales
    S1([Customer places order])
    S2[Enter order into system]
  end
  subgraph Warehouse
    W1[Verify stock]
    G1{In stock?}
    W2[Prepare order]
    W3[Set status In process]
    W4[Set status In route]
  end
  subgraph Purchasing
    P1[Purchase missing materials]
  end
  subgraph Route
    R1[Upload load photo]
    R2[Deliver order]
    R3[Upload delivery photo]
    R4[Set status Delivered]
  end
  S1 --> S2 --> W1 --> G1
  G1 -- Yes --> W2 --> W3 --> W4 --> R1 --> R2 --> R3 --> R4
  G1 -- No --> P1 --> W2
```

### Use Case Diagram
```mermaid
usecaseDiagram
  actor Customer
  actor Sales
  actor Warehouse
  actor Purchasing
  actor Route
  actor Admin

  Customer --> (Check order status)
  Customer --> (View delivery photo)

  Sales --> (Register order)

  Warehouse --> (Change status to In process)
  Warehouse --> (Change status to In route)

  Purchasing --> (Manage purchase of materials)

  Route --> (Upload load photo)
  Route --> (Upload delivery photo)
  Route --> (Change status to Delivered)

  Admin --> (Manage users and roles)
  Admin --> (View all orders)
  Admin --> (Restore deleted orders)
```

### Activity Diagram
```mermaid
flowchart TD
  A([Start]) --> B[Sales registers order]
  B --> C[Status = Ordered]
  C --> D[Warehouse verifies stock]
  D --> E{Stock available?}
  E -- Yes --> F[Prepare order]
  E -- No --> G[Purchasing acquires materials] --> F
  F --> H[Status = In process]
  H --> I[Warehouse sets status In route]
  I --> J[Route uploads load photo]
  J --> K[Deliver order]
  K --> L[Route uploads delivery photo]
  L --> M[Status = Delivered]
  M --> N([End])
```

### Class Diagram
```mermaid
classDiagram
  class User {
    +int id
    +string name
    +string email
    +string password_hash
    +Role role
  }
  class Role {
    +int id
    +string name
  }
  class Order {
    +int id
    +string invoice_number
    +string customer_number
    +string customer_name
    +string fiscal_data
    +string delivery_address
    +string notes
    +datetime ordered_at
    +string status
    +bool deleted_flag
  }
  class OrderStatusHistory {
    +int id
    +int order_id
    +string status
    +int changed_by
    +datetime changed_at
  }
  class Photo {
    +int id
    +int order_id
    +string type
    +string url
    +int uploaded_by
    +datetime uploaded_at
  }
  Role "1" -- "many" User
  User "1" -- "many" Order
  Order "1" -- "many" OrderStatusHistory
  Order "1" -- "many" Photo
```

### ER Diagram
```mermaid
erDiagram
  ROLES {
    int id PK
    string name
  }
  USERS {
    int id PK
    string name
    string email
    string password_hash
    int role_id FK
  }
  ORDERS {
    int id PK
    string invoice_number
    string customer_number
    string customer_name
    text fiscal_data
    string delivery_address
    text notes
    datetime ordered_at
    enum status
    bool deleted_flag
    int created_by FK
  }
  ORDER_STATUS_HISTORY {
    int id PK
    int order_id FK
    enum status
    int changed_by FK
    datetime changed_at
  }
  PHOTOS {
    int id PK
    int order_id FK
    enum type
    string url
    int uploaded_by FK
    datetime uploaded_at
  }
  ROLES ||--o{ USERS : "has"
  USERS ||--o{ ORDERS : "creates"
  ORDERS ||--o{ ORDER_STATUS_HISTORY : "tracks"
  ORDERS ||--o{ PHOTOS : "has"
  USERS ||--o{ ORDER_STATUS_HISTORY : "changes"
  USERS ||--o{ PHOTOS : "uploads"
```

## Database
MySQL chosen for compatibility with XAMPP and Workbench.

Normalized to 3NF.

Includes roles, users, orders, order status history, and photos.

## Reflection
This project demonstrates how to translate business requirements into a structured web application:

Analysis: Broke down requirements into entities, roles, and workflows.

Design: Used BPMN, use case, activity, class, and ER diagrams to visualize the system.

Database: Normalized schema ensures data integrity and scalability.

Methodology: Kanban allowed iterative delivery and adaptability.

Learning: Reinforced the importance of role-based access, logical deletion, and evidence tracking in real-world systems.
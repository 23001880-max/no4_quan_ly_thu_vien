# 📚 Library Management System (WebBTL)

> **A modern, decoupled Library Management Solution built with Vue.js 3 and Native PHP.**

![Project Status](https://img.shields.io/badge/Status-Development-orange)
![License](https://img.shields.io/badge/License-MIT-blue)
![Frontend](https://img.shields.io/badge/Frontend-Vue.js_3_%7C_Vite-42b883)
![Backend](https://img.shields.io/badge/Backend-PHP_8_%7C_MySQL-777bb4)

## 📖 Introduction

This project is a web-based **Library Management System** designed to streamline the operations of a library. It features a completely decoupled architecture, separating the User Interface (Frontend) from the Data Processing Logic (Backend), communicating via a RESTful JSON API.

**Key capabilities:**

- **Book Management**: Search, Add, Update, and Manage book inventory.
- **Ledger System**: Track borrowing and returning of books with due dates.
- **User Management**: Administration of library members.
- **Statistics**: Visual insights into library operations (Planned).

---

## 🛠 Tech Stack

### Frontend 🎨

- **Framework**: [Vue.js 3](https://vuejs.org/) (Composition API)
- **Build Tool**: [Vite](https://vitejs.dev/) - Lightning fast HMR & Bundling.
- **HTTP Client**: [Axios](https://axios-http.com/)
- **Styling**: Bootstrap 5 & Custom CSS.

### Backend ⚙️

- **Language**: PHP 7.4 / 8.0+ (Native Implementation).
- **Database**: MySQL / MariaDB.
- **Architecture**: Custom MVC (Model-View-Controller).
- **Dependencies**: Zero-dependency core (No heavy frameworks like Laravel).

---

## 🚀 Getting Started

Follow these instructions to get the project up and running on your local machine.

### Prerequisites

- **Node.js** (v16+) & **npm**
- **PHP** (v7.4+)
- **MySQL Server** (e.g., XAMPP, WAMP, or Docker)
- **Composer** (Optional, for future improvements)

### 1️⃣ Backend Setup (`final-api`)

1.  **Database Configuration**:

    - Create a MySQL database named `library_db`.
    - Import the database schema (if provided in `sql/` or similar).
    - Navigate to `final-api/` and copy the environment file:
      ```bash
      cp .env.example .env
      ```
    - Edit `.env` with your database credentials:
      ```ini
      DB_HOST=localhost
      DB_NAME=library_db
      DB_USER=root
      DB_PASS=
      ```

2.  **Start API Server**:
    - You can use XAMPP/Apache pointing to the `final-api` folder.
    - Or use the built-in PHP server for testing:
      ```bash
      cd final-api
      php -S localhost:8000
      ```
    - By default, the API Entry Point will be: `http://localhost:8000/index.php`

### 2️⃣ Frontend Setup (`final-frontend`)

1.  **Install Dependencies**:

    ```bash
    cd final-frontend
    npm install
    ```

2.  **Configuration**:

    - Check `src/api/` or `src/services/` (e.g., `ledgerService.js`) to ensure the `API_URL` matches your backend (e.g., `http://localhost:8000`).

3.  **Run Development Server**:
    ```bash
    npm run dev
    ```
    - The app will typically run at `http://localhost:5173`.

---

## 📂 Project Structure

```plaintext
WebBTL/
├── final-api/              # PHP Backend API
│   ├── app/
│   │   ├── common/         # DB Connection, Helpers, Config
│   │   ├── controller/     # Logic Controllers (Book, Ledger, etc.)
│   │   └── model/          # Data Access Models
│   ├── public/             # Public assets (Uploads)
│   ├── index.php           # Main API Entry Point (Router)
│   └── .env                # Environment Variables
│
├── final-frontend/         # Vue.js Frontend App
│   ├── src/
│   │   ├── api/            # API Service Connectors
│   │   ├── pages/          # Vue Views/Pages
│   │   ├── routes/         # Vue Router Config
│   │   └── App.vue         # Root Component
│   └── index.html
│
└── README.md               # You are here
```

---

## 📡 API Endpoints

### Authentication

| Method | Endpoint                                   | Description                                         |
| ------ | ------------------------------------------ | --------------------------------------------------- |
| POST   | `/login.php`                               | User login to the system                            |
| GET    | `/reset.php?action=list_pending`           | Get list of pending password reset requests (Admin) |
| POST   | `/reset.php?action=request_reset_password` | Request password reset                              |
| POST   | `/reset.php?action=reset_password`         | Reset password with token                           |

### Books Management

| Method | Endpoint                           | Description                          |
| ------ | ---------------------------------- | ------------------------------------ |
| GET    | `/books.php?action=search`         | Search books by category and keyword |
| POST   | `/books.php?action=create`         | Create new book                      |
| GET    | `/books.php?action=detail&id={id}` | Get book details by ID               |
| POST   | `/books.php?action=update`         | Update book information              |
| DELETE | `/books.php?action=delete&id={id}` | Delete book from system              |
| GET    | `/books.php?action=borrowed`       | Get list of currently borrowed books |

### Users Management

| Method | Endpoint                                          | Description                                        |
| ------ | ------------------------------------------------- | -------------------------------------------------- |
| GET    | `/users.php?action=check-id&identity_code={code}` | Check if identity code already exists              |
| GET    | `/users.php?action=search`                        | Search users                                       |
| POST   | `/users.php?action=create`                        | Create new user                                    |
| GET    | `/users.php?action=get&id={id}`                   | Get user details by ID                             |
| POST   | `/users.php?action=edit`                          | Update user information                            |
| POST   | `/users.php?action=delete&id={id}`                | Delete user                                        |
| GET    | `/users.php?action=history`                       | Get borrowing history                              |
| GET    | `/users.php?action=history_meta`                  | Get metadata for history (list of books and users) |

### Borrow Management

| Method | Endpoint                       | Description                                              |
| ------ | ------------------------------ | -------------------------------------------------------- |
| GET    | `/borrow.php?action=get_books` | Get list of available books for borrowing (quantity > 0) |
| GET    | `/borrow.php?action=get_users` | Get list of eligible users for borrowing (not overdue)   |
| POST   | `/borrow.php?action=borrow`    | Borrow a book                                            |

### Ledger Management

| Method | Endpoint                          | Description                          |
| ------ | --------------------------------- | ------------------------------------ |
| GET    | `/ledger.php?action=no9_list`     | Get ledger list                      |
| POST   | `/ledger.php?action=no9_search`   | Search in ledger                     |
| POST   | `/ledger.php?action=no9_return`   | Return a book                        |
| GET    | `/ledger.php?action=no9_initial`  | Get initial data for ledger screen   |
| GET    | `/ledger.php?action=initial`      | Get initial data for advanced search |
| POST   | `/ledger.php?action=search`       | Advanced search in ledger            |
| GET    | `/ledger.php?action=book-history` | Get borrowing history by book        |

### Statistics

| Method | Endpoint                                             | Description                   |
| ------ | ---------------------------------------------------- | ----------------------------- |
| GET    | `/statistics.php?action=book-borrow-count&limit={n}` | Get book borrowing statistics |

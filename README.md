# Lodge Contacts – Laravel + Backpack Demo

This is a demo project built with **Laravel 12** and **Backpack for Laravel**.  
It showcases a simple **Contact Manager** with some enhanced Backpack features.

---

## 🚀 Features
- Fresh Laravel 12 installation  
- Backpack for Laravel admin panel  
- Simple Contact Manager:
  - Fields: **Name, Email, Image**
  - CRUD functionality (Create, Read, Update, Delete) via Backpack  
- Fancy Backpack Feature:
  - Contact image upload with preview + image thumbnail in list view  

---

## ⏱ Time Log for Test Task

| Step | Description | Duration |
|------|-------------|---------|
| 1 | Fresh Laravel installation | 7 mins |
| 2 | Install Backpack | 7 mins |
| 3 | Create simple contact manager (name, email, image) | 1 hr |
| 4 | Fancy features & polish | 2 hrs |

**Total Duration:** ~3 hr 14 mins

---

## ⚙️ Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/kervin00/lodge-contacts
   cd lodge-contacts

2. Install dependencies:
    ```bash
    composer install
    npm install && npm run dev
    ```

3. Set up environment:
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

4. Configure database in .env and run migrations:
    ```bash
    php artisan migrate
    ```

    1

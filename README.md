# HostelDesk Project Setup

## 1. Install dependencies

```bash
cd D:\Final-year-project-2025-26\HostelDesk
npm install
```

## 2. Configure database (in `.env`)

- DB_HOST=localhost
- DB_USER=root
- DB_PASSWORD=
- DB_NAME=hosteldesk_db
- DB_PORT=3306

## 3. Initialize database

```bash
cd D:\Final-year-project-2025-26\HostelDesk
mysql -u root -p -e "SOURCE server/database.sql;"
# or use MySQL Workbench / phpMyAdmin import
```

## 4. Run Node backend

```bash
npm start
# or
npm run dev
```

Check API:
- http://localhost:5000/
- http://localhost:5000/api/health

## 5. Run frontend (PHP)

Option A: built-in server

```bash
cd D:\Final-year-project-2025-26\HostelDesk
php -S localhost:8080
```
Open `http://localhost:8080/index.php`

Option B: XAMPP/WAMP
- Place folder in `htdocs`/www
- Start Apache
- Open `http://localhost/HostelDesk/index.php`

## 6. Troubleshooting

- `Cannot GET /` means you are hitting Node API root; use `/api/health` or PHP UI URL.
- `Unknown database 'hosteldesk_db'` means database not created. Run `database.sql`.
- `DB connection failed` check `.env` and MySQL service.


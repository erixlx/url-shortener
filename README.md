# ⚡ Short.me — URL Shortener

A simple full-stack URL shortener built with **PHP**, **MySQL**, and **React (Vite)**.

---

## Features

- Shorten any valid URL to a 6-character alphanumeric code
- Revisiting the short link redirects to the original URL
- Duplicate URLs return the same short code (no double entries)
- Input validation (empty input, invalid URL format)
- Copy-to-clipboard button
- Clean, responsive dark UI

---

## Project Structure

```
url-shortener/
├── backend/
│   ├── config/
│   │   └── database.php       # MySQL connection (PDO)
│   ├── api/
│   │   └── shorten.php        # POST /api/shorten.php
│   ├── .htaccess              # URL rewrite rules
│   └── index.php              # Redirect handler
├── frontend/
│   ├── src/
│   │   ├── App.jsx            # Main React component
│   │   ├── main.jsx           # React entry point
│   │   └── index.css          # Styles
│   ├── index.html
│   ├── vite.config.js
│   └── package.json
├── database/
│   └── schema.sql             # MySQL table definition
└── README.md
```

---

## Requirements

| Tool | Version |
|------|---------|
| PHP  | 8.0+    |
| MySQL / MariaDB | 5.7+ |
| Node.js | 18+  |
| Apache (with mod_rewrite) | — |

---

## Setup Instructions

### 1. Database

Open your MySQL client (e.g. phpMyAdmin, TablePlus, or the CLI) and run:

```sql
source database/schema.sql
```

This creates a database called `url_shortener` and the `urls` table.

---

### 2. Backend (PHP)

1. Copy the `backend/` folder to your web server's document root (e.g. `htdocs/url-shortener` for XAMPP, or `www/url-shortener` for Laragon).

2. Edit **`backend/config/database.php`** and update your credentials:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'url_shortener');
define('DB_USER', 'root');   // your MySQL username
define('DB_PASS', '');       // your MySQL password
```

3. **Enable `AllowOverride All` in Apache** — this is required for the short-link redirects to work.

   Open your Apache config file:
   - **XAMPP on Mac:** `/Applications/XAMPP/xamppfiles/etc/httpd.conf`
   - **XAMPP on Windows:** `C:\xampp\apache\conf\httpd.conf`

   Find the `<Directory>` block for your `htdocs` folder and change:
   ```
   AllowOverride None
   ```
   to:
   ```
   AllowOverride All
   ```
   Then **restart Apache** in the XAMPP control panel.

4. Your backend is now reachable at:
   - `http://localhost/url-shortener/api/shorten.php` (API)
   - `http://localhost/url-shortener/{code}` (redirects)

---

### 3. Frontend (React)

```bash
cd frontend
npm install
```

#### Create the `.env` file

Create a file called `.env` inside the `frontend/` folder with this content:

```env
VITE_API_BASE=http://localhost/url-shortener
```

This tells the React app where to find the PHP backend.

#### Development (with hot reload)

```bash
cd frontend
npm run dev
```

Then open **http://localhost:5173** in your browser.

#### Production Build

```bash
cd frontend
npm run build
```

Copy the generated `frontend/dist/` folder into your Apache web root alongside `backend/`, then configure your web server to serve `dist/index.html` for the root path.

---

## API Reference

### `POST /api/shorten.php`

**Request body (JSON):**
```json
{ "url": "https://www.google.com/search?q=force-tech" }
```

**Success response (200):**
```json
{
  "short_url": "http://localhost/url-shortener/JXie23",
  "short_code": "JXie23",
  "original_url": "https://www.google.com/search?q=force-tech"
}
```

**Error response (400):**
```json
{ "error": "Invalid URL format." }
```

---

## License

MIT

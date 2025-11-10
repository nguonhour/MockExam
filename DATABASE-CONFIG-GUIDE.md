# Database Configuration Guide

## ✅ Both Configurations Are Now Working!

Your Laravel project now supports **two database configurations** that you can easily switch between.

---

## 🐳 **OPTION 1: Docker Environment (Currently Active)**

**Use this when:** Running Laravel **inside Docker containers**

### Configuration in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=laravel_db
DB_USERNAME=laravel_user
DB_PASSWORD=secret
```

### How it works:

-   Laravel container connects to MySQL using Docker's internal network
-   `DB_HOST=db` references the MySQL service name in `docker-compose.yml`
-   `DB_PORT=3306` is the internal Docker port (not accessible from your Mac)
-   Database is exposed to your Mac on port `3307` (for tools like TablePlus, Sequel Pro, etc.)

### Commands:

```bash
# Start containers
docker compose up -d

# Run migrations
docker exec laravel-app php artisan migrate

# Access Laravel shell
docker exec -it laravel-app bash
```

---

## 💻 **OPTION 2: Local Development (Alternative)**

**Use this when:** Running Laravel **directly on your Mac** (not in Docker)

### Configuration in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306          # Use 3306 for local MySQL OR 3307 for Docker MySQL
DB_DATABASE=mock
DB_USERNAME=root
DB_PASSWORD=Hnh00900
```

### How it works:

-   Laravel runs on your Mac using `php artisan serve`
-   Connects to MySQL on localhost (127.0.0.1)
-   **Port 3306**: If you have MySQL installed locally on your Mac
-   **Port 3307**: If you want to use Docker MySQL from your Mac

### Commands:

```bash
# Start local Laravel server (no Docker)
php artisan serve

# Run migrations
php artisan migrate
```

---

## 🔄 How to Switch Between Configurations

### **Switch to Docker (Option 1)**

1. Edit `.env` file
2. Make sure these lines are **uncommented**:
    ```env
    DB_HOST=db
    DB_PORT=3306
    DB_DATABASE=laravel_db
    DB_USERNAME=laravel_user
    DB_PASSWORD=secret
    ```
3. Comment out Option 2 lines
4. Restart Docker: `docker compose restart app`

### **Switch to Local (Option 2)**

1. Edit `.env` file
2. Comment out Option 1 lines
3. **Uncomment** these lines:
    ```env
    # DB_HOST=127.0.0.1
    # DB_PORT=3306
    # DB_DATABASE=mock
    # DB_USERNAME=root
    # DB_PASSWORD=Hnh00900
    ```
4. Run: `php artisan config:clear`

---

## 🔍 Port Mapping Explained

| Location             | Docker Internal | Docker External (Your Mac) | Local MySQL      |
| -------------------- | --------------- | -------------------------- | ---------------- |
| **Inside Container** | `db:3306`       | N/A                        | N/A              |
| **From Your Mac**    | N/A             | `127.0.0.1:3307`           | `127.0.0.1:3306` |

---

## 🛠️ Database Tools Connection

### Connecting from TablePlus, Sequel Pro, DBeaver, etc.

**To Docker MySQL:**

-   Host: `127.0.0.1`
-   Port: `3307`
-   Database: `laravel_db`
-   Username: `laravel_user`
-   Password: `secret`

**To Local MySQL:**

-   Host: `127.0.0.1`
-   Port: `3306`
-   Database: `mock`
-   Username: `root`
-   Password: `Hnh00900`

---

## 📝 Important Notes

1. **Docker MySQL Root Password**: Set to `Hnh00900` to match your local setup
2. **Port Conflict**: Docker MySQL uses port `3307` externally because port `3306` is already used by your local MySQL
3. **Two Databases**: Docker creates `laravel_db`, local uses `mock`
4. **Migration State**: Migrations are separate between Docker and local databases

---

## ✅ Verification

Test your connection:

**Docker:**

```bash
docker exec laravel-app php artisan migrate:status
```

**Local:**

```bash
php artisan migrate:status
```

Both should work! 🎉

# ✨ Cute Quest To-Do

A small gamified to-do list built with **PHP + MySQL**, running fully in **Docker**.  
Environment variables are stored in a `.env` file (not pushed to GitHub).

---

## 📸 Preview

Here’s how the app looks:

![Cute UI](./assets/image.png)

## 🚀 Run the project

```bash
docker compose up --build

Then open:

http://localhost:8080


📦 Project Structure
.
├── index.php
├── docker-compose.yml
├── Dockerfile
├── init.sql
├── .gitignore
└── README.md
🔐 Environment Variables (.env)

Create a .env file next to docker-compose.yml:

Copy code
DB_HOST=db
DB_NAME=todo_db
DB_USER=root
DB_PASS=yourPasswordHere

The .env file must be ignored in Git.

⚙️ docker-compose.yml

The services read values from the .env file:

Copy code
environment:
  - DB_HOST=${DB_HOST}
  - DB_NAME=${DB_NAME}
  - DB_USER=${DB_USER}
  - DB_PASS=${DB_PASS}
MySQL will also use ${DB_PASS} as the root password.

🗄 Database Initialization
init.sql runs automatically on first startup:

Enjoy leveling up your tasks ✨🏆
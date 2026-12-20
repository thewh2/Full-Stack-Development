# 5CS045 Full Stack Web Development — Learnix

This repository contains my weekly tutorials, workshops, and project work for **5CS045 Full Stack Web Development** (Year 2, Semester 1) at **Herald College Kathmandu**.

The main project built across the weeks is **Learnix**, a Student Learning Resource Platform that evolves from static HTML/CSS to a database-driven PHP web application.

---

## Student Information

- **Name:** Chandan Kumar Thakur
- **Student ID:** 2617837
- **Server Username:** `np03cy4a250128`
- **Module:** 5CS045 — Full Stack Web Development
- **Portfolio:** https://chandankumarthakur.com.np

---

## Branch Structure & Topics Covered

Each week is maintained on its own branch while `main` keeps only the root guidelines and repository overview.

| Branch | Topics Covered | Key Files / Highlights |
| :--- | :--- | :--- |
| **`main`** | Repository overview & server setup guidelines | `README.md`, `Server_Access_Guide.docx`, `.gitignore` |
| **`week1`** | Semantic HTML5, CSS Flexbox & Grid, Responsive Design (`@media` queries) | Static Learnix site (`Week1/Workshop/index.html`, `style.css`), portfolio starter |
| **`week2`** | PHP basics, multidimensional arrays, functions, `require_once`, `foreach`, callbacks (`array_filter`, `array_map`, `array_reduce`) | Dynamic Learnix cards (`Week2/Workshop/index.php`, `functions.php`) & Tutorial exercises |
| **`week3`** | Database design, normalization (`1NF`, `2NF`, `3NF`), Primary & Foreign Keys, `INNER JOIN` vs `LEFT JOIN`, Views, `GROUP BY`, CTEs (`WITH`) | Normalized Learnix schema (`levels`, `courses`, `resources`), `course_resources` view, and SQL queries (`Week3/Workshop/database.sql`) |
| **`week4`** | PHP PDO connection, prepared statements, full CRUD (`Create`, `Read`, `Update`, `Delete`), `htmlspecialchars()`, secure file upload (`finfo`, 2 MB limit), search, filtering, and pagination | Learnix CRUD app (`Week4/Workshop/` — `index.php`, `add.php`, `edit.php`, `delete.php`, `connect.php`) & Products Tutorial |
| **`week5`** *(upcoming)* | `$_GET`, `$_POST`, cookies, sessions (`httponly`, `samesite`), password hashing (`password_hash` / `password_verify`), user authentication | Login, registration, session protection, and logout |

---

## Switching Branches

To view or run a specific week's code:

```bash
git checkout week1
# or week2, week3, week4
```

To return to this overview branch:

```bash
git checkout main
```

---

## Running Locally (PHP & MySQL Tunnel)

Refer to [Server_Access_Guide.docx](./Server_Access_Guide.docx) for full server setup instructions.

1. Start the SSH tunnel to connect to the college MySQL server:
   ```bash
   ssh -p 50222 -N -L 3307:127.0.0.1:3306 <username>@fullstack.heraldcollege.edu.np
   ```
2. Inside the week's `Workshop` or `Tutorial` folder, start PHP's local development server:
   ```bash
   php -S localhost:8000
   ```
3. Open `http://localhost:8000` in your browser.

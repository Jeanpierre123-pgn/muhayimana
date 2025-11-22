## InstaLite Mini Social Network

**Platform Inspiration:** Instagram  
**Stack:** PHP 8+, HTML, CSS (no JS frameworks)  

### Features Implemented
- Sign-up form with username, email, password, confirm password and full validation (empty fields, email format, password length, match).
- Sign-in form supporting username/email plus password, contextual error messaging, and inline toast alerts.
- Mock Google login button that simulates successful authentication and redirects to the dashboard.
- Authenticated dashboard styled after Instagram with quick actions and session metadata.
- Posts CRUD module (create, read, update, delete) using JSON storage so the redirect requirement is satisfied.
- Session management, flash messaging, and JSON persistence helpers inside `includes/utils.php`.

### Mockups
- Wireframe-style mockups are located in `mockups/instalite_mockups.html`. Open the file in a browser and export to PDF/images if needed for submission.

### How to Run
1. Place the project inside your PHP-enabled web root (e.g., `htdocs/instalite`).
2. Start a local server (`php -S localhost:8000` or via XAMPP/WAMP).
3. Visit `/signup.php` to create an account, then `/signin.php` to log in.
4. Use the "Login with Google" button to simulate an OAuth login flow if you want to skip credentials.
5. After signing in you will land on `dashboard.php`, where the CRUD shortcut points to `crud.php`.

### Data Storage
- Users are stored in `data/users.json` and passwords are hashed using `password_hash`.
- Posts are stored in `data/posts.json`.  
Both files are auto-created on first load.

### Testing & Notes
- Verified validation messages for each failing case (empty fields, invalid email, mismatched passwords, wrong credentials).
- CRUD tested for create, edit, delete, and cancel edit flows.
- No database dependency; everything runs with plain PHP for portability as requested.


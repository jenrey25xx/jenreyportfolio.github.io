## Jenrey E. Nuñez — PHP + Bootstrap Portfolio

This is a simple, clean portfolio scaffold built with PHP and Bootstrap. Pages are composed using reusable includes for the head, navbar, and footer. A contact form is provided that saves messages to a local file by default and includes placeholders for optional MySQL usage.

### Quick start
1. Install PHP (if not already installed).
2. From this folder, run a local server:

```bash
php -S localhost:8000
```

3. Open `http://localhost:8000` in your browser.

### Customize your info
- Update your name and tagline in `includes/navbar.php` and `index.php`.
- Update About content in `about.php`.
- Add or edit projects in `projects.php` (array) or wire it to MySQL (see below).
- Update social links in `includes/footer.php`.

### Contact form (no setup)
- By default, submissions are appended to `storage/messages.txt` by `contact_submit.php`.
- Ensure the `storage` directory is writable.

### Optional: MySQL setup
1. Copy `config.example.php` to `config.php` and add your DB credentials.
2. Create tables using `database/schema.sql` (optional starter tables).
3. In `projects.php`, switch from the sample array to fetching from MySQL (starter code and comments included).

### File structure
```
includes/
  head.php
  navbar.php
  footer.php
assets/
  css/styles.css
database/
  schema.sql
storage/
  .gitkeep
index.php
about.php
projects.php
contact.php
contact_submit.php
config.example.php
config.php (optional; create from example)
```

### Notes
- Bootstrap is loaded via CDN.
- Keep `config.php` out of version control if you publish the code.



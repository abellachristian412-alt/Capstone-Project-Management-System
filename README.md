# USLT Capstone Project Management and Evaluation System

A comprehensive web application for managing undergraduate capstone (thesis) projects for BSIT, BSCS, and BSIS programs at the University of Saint Louis Tuguegarao.

## Features

### For Students
- Self-registration and group proposal submission (up to 4 members)
- Document version tracking (proposals, chapters, manuscripts, slides)
- Real-time proposal status updates and adviser feedback
- Milestone and deadline tracking
- Defense schedule and evaluation results viewing

### For Advisers
- Proposal review with inline feedback and comments
- Multi-status workflow (approve, request revision, reject)
- Two-step defense readiness (mark ready → forward to program office)
- Per-project milestone setting
- Student advisee management

### For Panelists
- Rubric-based evaluation with per-criterion scoring
- Draft evaluation saving
- Past evaluations viewing
- Defense schedule overview

### For Admins (Program Office)
- Full user management (all roles)
- Adviser-student assignment
- Defense scheduling with panel composition
- Rubric creation and management
- Document template posting
- Institution-wide deadline setting
- Compliance monitoring and reporting
- Comprehensive audit logging

### System-Wide
- **File Preview System**: View PDFs, images, videos, and text files inline without downloading
  - Separate view and download endpoints
  - Support for PDF (iframe), images, videos, audio, and text files
  - Download-only mode for Office documents
  - Responsive UI with loading states
  - See `FILE_PREVIEW_SYSTEM.md` for details
- Login rate limiting (5 attempts, 15-minute lockout)
- Password reset via email (if SMTP configured)
- In-app notifications with optional email
- File upload validation (extension + MIME check)
- Session security (httponly, SameSite, idle timeout)
- Full audit trail of all actions

## Tech Stack

- **Backend**: PHP 8.1+ (strictly typed), PDO with MySQL/MariaDB
- **Database**: MySQL 8.0+ or MariaDB 10.5+ (utf8mb4, InnoDB)
- **Frontend**: Bootstrap 5 (vendored), vanilla JavaScript
- **Authentication**: PHP sessions with CSRF protection
- **No framework, no Composer dependencies** — fully self-contained

## Requirements

- PHP 8.1 or higher
- MySQL 8.0+ or MariaDB 10.5+
- Apache or Nginx with mod_rewrite/.htaccess support
- `fileinfo` extension enabled (for MIME type validation)
- `mbstring` extension enabled

## Installation

### 1. Clone or Download
```bash
git clone <repository-url> capstone-system
cd capstone-system
```

### 2. Database Setup
```bash
# Create the database and tables
mysql -u root -p < sql/schema.sql

# Seed initial data (creates admin account and sample records)
php sql/seed.php
```

Default admin credentials after seeding:
- **Email**: `admin@usl.edu.ph`
- **Password**: `admin123`
- **⚠️ Change this immediately after first login!**

### 3. Configuration
```bash
# Copy the environment template
cp config/.env.example config/.env

# Edit .env with your actual credentials
nano config/.env
```

Fill in:
- Database host, port, name, user, password
- App base URL (e.g., `/capstone-system` or `/` if at root)
- Email SMTP credentials (optional but recommended)
- Set `APP_ENV=production` for deployment

### 4. File Permissions
```bash
# Make uploads directory writable
chmod 755 uploads/

# Protect config files (web server should still be able to read them)
chmod 640 config/config.php config/.env
```

### 5. Web Server Configuration

#### Apache (XAMPP/WAMP)
- Place the project in `htdocs/capstone-system`
- Access at `http://localhost/capstone-system`
- `.htaccess` files are already in place

#### Nginx
Add this to your site config:
```nginx
location ~ ^/(config|sql|includes|logs) {
    deny all;
    return 404;
}

location ~ /uploads/.*\.php$ {
    deny all;
    return 404;
}
```

### 6. HTTPS (Production Only)
- **Required for production**: Session cookies are not secure over HTTP
- Use Let's Encrypt or your institution's SSL certificate
- Verify `session.cookie_secure` activates (automatic when HTTPS detected)

## Development Setup (XAMPP)

1. Start Apache and MySQL in XAMPP Control Panel
2. Import `sql/schema.sql` via phpMyAdmin or command line
3. Run `php sql/seed.php` from the project root
4. Access at `http://localhost/capstone-system`
5. Login with the seeded admin account

## Deployment

**See `DEPLOYMENT.md` for the complete deployment checklist**, including:
- Security hardening steps
- PHP configuration recommendations
- Email setup guide
- Performance tuning
- Backup strategies
- Troubleshooting common issues

## Project Structure

```
capstone-system/
├── admin/           Admin-only pages (users, projects, defenses, rubrics, etc.)
├── adviser/         Adviser pages (proposal review, advisee list, defense handover)
├── panelist/        Panelist pages (evaluation form, past evaluations)
├── student/         Student pages (proposal submission, document upload, revisions)
├── auth/            Login, logout, register, password reset
├── includes/        Shared: db, auth guard, CSRF, functions, header, footer, nav
├── config/          Configuration (gitignored - use .env.example as template)
├── assets/          CSS, JS, images, vendored libraries (Bootstrap, Chart.js)
├── uploads/         User-uploaded files (web-inaccessible via .htaccess)
├── shared/          Cross-role pages (profile, notifications, templates, download)
├── sql/             Database schema and seed script
├── logs/            PHP error logs (create this directory)
├── DEPLOYMENT.md    Complete deployment guide
└── README.md        This file
```

## Security Features

- ✅ All user input escaped with `htmlspecialchars` (XSS protection)
- ✅ All database queries use PDO prepared statements (SQL injection protection)
- ✅ CSRF tokens on all forms
- ✅ Session security: httponly, SameSite=Lax, regeneration on login, 30-minute idle timeout
- ✅ Login rate limiting: 5 attempts, 15-minute lockout per email/IP
- ✅ Password hashing with bcrypt (`PASSWORD_DEFAULT`)
- ✅ File upload validation: extension whitelist + MIME type verification + randomized filenames
- ✅ Uploads served only through download script with permission checks (no direct access)
- ✅ Role-based access control on every page
- ✅ Ownership filtering in all queries (users can only access their own data)
- ✅ Full audit logging of all actions (including failed logins)
- ✅ Session invalidation when account is deactivated or deleted
- ✅ Password reset tokens expire in 1 hour, single-use only

## Quick Wins & Improvements (What's New)

### 🔒 Security Enhancements
- ✅ Login rate limiting (5 attempts → 15-min lockout)
- ✅ Password reset flow via email
- ✅ IP address tracking in audit logs
- ✅ Environment variable support (`.env` file)
- ✅ Production mode with `display_errors=0`

### ✨ UX Improvements
- ✅ "Forgot password?" link on login page
- ✅ Configurable programs list (no more hardcoded BSIT/BSCS)
- ✅ Grouped admin "Manage" dropdown (People vs Program sections)
- ✅ Active project check (prevents duplicate submissions)
- ✅ Search & pagination on Users, Projects, and Logs pages
- ✅ "Past Evaluations" page for panelists

### 📧 Email Support
- ✅ Password reset emails (when SMTP configured)
- ✅ Adviser assignment notifications
- ✅ Configurable via `.env` (`EMAIL_ENABLED=true`)

### 📝 Code Quality
- ✅ Added inline documentation for security-sensitive patterns
- ✅ Periodic cleanup of expired security tokens
- ✅ Comprehensive deployment guide

## Usage

### As a Student
1. Register at `/auth/register.php`
2. Wait for adviser assignment (contact program office if needed)
3. Submit proposal at "My Submissions" → "Submit new proposal"
4. Check dashboard for status updates and adviser feedback
5. Upload revisions if requested
6. View evaluation results after defense

### As an Adviser
1. Admin creates your account (adviser role)
2. Login → "Proposals" → Open a submitted proposal
3. Mark "Under Review" → Add feedback → Approve or request revision
4. Once approved, mark "Ready for Defense" → Forward to program office
5. Track all advisees at "My Advisees"

### As a Panelist
1. Admin creates your account and assigns you to defenses
2. Login → Dashboard → See upcoming defenses
3. Click "Evaluate" → Fill rubric scores and comments
4. Save draft or submit final (submission locks evaluation)
5. View past evaluations at "Past Evaluations"

### As an Admin
1. Login with admin account
2. **Users**: Create accounts for advisers, panelists, other admins
3. **Assignments**: Assign advisers to students
4. **Rubrics**: Create evaluation rubrics for proposal and final defenses
5. **Templates**: Post document format files for students
6. **Defenses**: Schedule defenses and assign panel members
7. **Deadlines**: Set institution-wide or per-project milestones
8. **Logs**: Monitor all system activity

## Troubleshooting

### "Session expired" immediately after login
- Verify you're using HTTPS in production (cookies need `Secure` flag)
- Check that `base_url` in config matches your actual URL

### Email not sending
- Verify `EMAIL_ENABLED=true` in `.env`
- Check SMTP credentials
- For development, use a service like Mailtrap to test emails without sending real ones

### File uploads fail
- Check that `uploads/` is writable by the web server
- Verify `upload_max_filesize` and `post_max_size` in `php.ini` are at least 10MB
- Check PHP error log for details

### Admin dropdown menu items are cut off
- Already fixed with grouped sections (People / Program)
- Update to latest version if you're seeing this issue

### Pages load slowly with many projects
- Already implemented pagination (20 items per page)
- Consider enabling MySQL query cache
- Enable OPcache in PHP for faster script execution

## License

Proprietary - University of Saint Louis Tuguegarao

## Contributors

Developed as a capstone project for the BSIT/BSCS program at USLT.

---

**For deployment instructions, see `DEPLOYMENT.md`**  
**For bug reports or feature requests, contact the development team**

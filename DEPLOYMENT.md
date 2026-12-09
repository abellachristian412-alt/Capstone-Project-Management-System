# USLT Capstone System - Deployment Checklist

## Pre-Deployment Checklist

### 1. Database Setup
- [ ] Run `sql/schema.sql` on your MySQL/MariaDB server
- [ ] Run `sql/seed.php` to create initial admin account and sample data
- [ ] Verify all tables were created successfully
- [ ] Create a dedicated database user (not root) with minimal required privileges:
  ```sql
  CREATE USER 'capstone_user'@'localhost' IDENTIFIED BY 'strong_password_here';
  GRANT SELECT, INSERT, UPDATE, DELETE ON capstone_system.* TO 'capstone_user'@'localhost';
  FLUSH PRIVILEGES;
  ```

### 2. Configuration
- [ ] Copy `config/.env.example` to `config/.env` (this file is gitignored)
- [ ] Fill in actual credentials in `config/.env`:
  - Database host, port, name, user, password
  - App base URL (e.g., `/capstone` or `/` if at domain root)
  - SMTP credentials if enabling email
- [ ] Set `APP_ENV=production` in `.env`
- [ ] Verify `config/config.php` reads from `.env` correctly

### 3. Security Hardening
- [ ] **HTTPS Required**: Ensure the site runs on HTTPS (session cookies won't be secure otherwise)
- [ ] Set proper file permissions:
  ```bash
  # config/ should not be web-accessible
  chmod 640 config/config.php config/.env
  # uploads/ must be writable by the web server but deny direct access
  chmod 755 uploads/
  chmod 644 uploads/.htaccess
  ```
- [ ] Verify `uploads/.htaccess` denies direct web access to uploaded files
- [ ] Verify `config/.htaccess` denies direct web access to config files
- [ ] Remove or secure any `seed.php`, `reset_demo.php`, or debug scripts (move them outside the web root)

### 4. PHP Configuration
- [ ] Set these in `php.ini` or via `.htaccess`:
  ```ini
  display_errors = Off
  log_errors = On
  error_log = /path/to/logs/php_errors.log
  upload_max_filesize = 10M
  post_max_size = 11M
  max_execution_time = 120
  session.cookie_httponly = On
  session.cookie_secure = On
  session.use_strict_mode = On
  ```
- [ ] Verify `session.cookie_samesite` is set to `Lax` or `Strict`
- [ ] Confirm error log is writable and outside the web root

### 5. Email Configuration (Optional but Recommended)
- [ ] Set `EMAIL_ENABLED=true` in `.env`
- [ ] Fill in SMTP credentials (use your school's mail server or a service like SendGrid/Mailgun)
- [ ] Test password reset flow to verify emails are sent
- [ ] Check spam folder if test emails don't arrive

### 6. Testing
- [ ] Test login with the seeded admin account
- [ ] Test student registration
- [ ] Test login rate limiting (try 6 wrong passwords, verify lockout)
- [ ] Test password reset flow
- [ ] Test file upload (proposal submission)
- [ ] Test adviser review and status changes
- [ ] Test rubric evaluation by panelists
- [ ] Verify notifications appear in-app
- [ ] Check audit logs to confirm all actions are being logged

### 7. Backup Strategy
- [ ] Set up automated daily database backups
- [ ] Set up automated backups of `uploads/` directory
- [ ] Document restore procedure
- [ ] Test restoring from a backup

### 8. Monitoring
- [ ] Set up log rotation for `logs/php_errors.log` and database logs
- [ ] Monitor disk space (uploads can grow large)
- [ ] Set up alerts for critical errors in PHP error log

## Post-Deployment

### Initial Admin Access
- Default admin credentials (from `sql/seed.php`):
  - Email: `admin@usl.edu.ph`
  - Password: `admin123`
- [ ] **CRITICAL**: Change the default admin password immediately after first login

### First Steps in Production
1. [ ] Create real user accounts for advisers and panelists (admin -> Users -> Add User)
2. [ ] Assign advisers to students (admin -> Assignments)
3. [ ] Create active rubrics for proposal and final defenses (admin -> Rubrics)
4. [ ] Post document templates for students (admin -> Templates)
5. [ ] Set institution-wide deadlines (admin -> Deadlines)

## Common Issues

### "Session expired" immediately after login
- **Cause**: Cookie not being set (likely HTTP instead of HTTPS, or path mismatch)
- **Fix**: Enable HTTPS, verify `base_url` in config matches the actual URL

### File uploads fail with "File type not allowed"
- **Cause**: `finfo` MIME detection mismatch (common with Office files)
- **Fix**: Already handled in code (`mime_types_for_extension()` has fallbacks)

### Email not sending
- **Cause**: `mail()` requires an MTA configured on the server
- **Fix**: Use SMTP via PHPMailer (see `includes/functions.php` comment), or configure local MTA

### Login rate limiting not working
- **Cause**: `login_attempts` table missing
- **Fix**: Re-run `sql/schema.sql` (the updated version creates this table)

### Admin dropdown too crowded
- **Cause**: Normal - fixed in latest version with People/Program grouping
- **Fix**: Already implemented in `includes/header.php`

## Performance Tuning (For Large Deployments)

If your system has 100+ users or 500+ projects:

- [ ] Add indexes to frequently queried columns (already done in schema)
- [ ] Enable MySQL query cache
- [ ] Consider adding pagination to all listing pages (already done)
- [ ] Move `uploads/` to a CDN or separate file server
- [ ] Enable opcode cache (OPcache) in PHP
- [ ] Set up database replication for read-heavy queries

## Security Incident Response

If a security issue is discovered:

1. Check `admin/logs.php` for suspicious activity
2. Review `system_logs` table for unauthorized access patterns
3. Check `login_attempts` for brute-force attempts
4. If an account is compromised:
   - Deactivate the account (admin -> Users -> Edit -> Status: Inactive)
   - Force password reset for all users if needed
   - Review all actions by that user in the audit log

## Maintenance

### Regular Tasks
- **Weekly**: Review system logs for errors
- **Monthly**: Clean up old `login_attempts` and `password_resets` records (automatic cleanup runs periodically)
- **Semester End**: Archive completed projects and their files
- **Yearly**: Review and rotate database credentials

### Updates
- Test any code updates in a staging environment first
- Always back up the database before applying updates
- Run any new migration scripts in `sql/migrations/` (if added in future)

---

## Support

For technical issues:
- Check `logs/php_errors.log` first
- Check browser console for JavaScript errors
- Review `admin/logs.php` for audit trail
- Check this deployment guide for common issues

For feature requests or bugs:
- Document the issue with screenshots
- Include relevant log entries
- Note which user role(s) are affected

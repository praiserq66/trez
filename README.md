1) Place project files on your webserver. Set the document root to project_root/public.
2) Create the database: mysql -u root -p < sql/schema.sql
3) Configure environment variables (.env) or server env: DB_HOST, DB_NAME, DB_USER, DB_PASS, ADMIN_USER, ADMIN_PASS_HASH
   To generate ADMIN_PASS_HASH in PHP: echo password_hash('yourpassword', PASSWORD_DEFAULT);
4) Ensure PHP has PDO MySQL enabled.
5) Secure: disable display_errors in production, use HTTPS, use proper file permissions.
6) For email notifications use PHPMailer and SMTP to avoid relying on mail().
```

---

## Notes & next steps I can implement for you now (pick any):

- Add PHPMailer integration to send admin notification emails when a new contact is created. (I can include SMTP example.)
- Add CSV export in the admin dashboard and a search/filter UI. (I can implement server-side filtering by email/date.)
- Add role-based admin users stored in a secure `admins` table instead of env vars. (Requires migration SQL.)
- Dockerfile + docker-compose to run PHP + MySQL locally for development.

Tell me which of the above (if any) you'd like me to add next and I'll update the scaffold accordingly.
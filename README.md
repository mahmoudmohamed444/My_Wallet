My Wallet - PHP + MySQL

How to use:
1. Edit db.php to set your DB credentials.
2. Import init.sql (or run it in your MySQL) to create the database and sample admin.
3. Upload all files to your PHP host (public_html/my_wallet/).
4. Visit index.php. Click Login.
   Admin sample: username=0001 password=AdminPass123

Security note:
- Passwords are stored in plaintext to match the original spec where admin can view passwords.
- This is insecure for production. To secure:
  * Use password_hash() when storing passwords.
  * Use password_verify() on login.
  * Remove password column display from admin panel.
  * Serve site over HTTPS.

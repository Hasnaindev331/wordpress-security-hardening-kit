# 🔒 WordPress Cyber Security & Hardening Kit

Production-ready security rules, `wp-config.php` hardening snippets, and malware incident response checklist for WordPress & WooCommerce websites.

## 🛡️ Key Protections Included
- **Brute-Force & XML-RPC Defense:** Blocks automated credential stuffing and DDoS amplification vectors.
- **Directory & File Execution Lockdown:** Prevents unauthorized PHP execution inside `/wp-content/uploads/`.
- **Security Headers:** Enforces `X-Frame-Options`, `X-Content-Type-Options`, and `Referrer-Policy`.
- **Database & Admin Hardening:** Disables built-in file editors and enforces SSL on admin sessions.

## 🚀 Quick Deployment
1. Review `wp-config-hardening.php` and append the constants above `/* That's all, stop editing! */`.
2. Merge the rules from `security-headers.htaccess` into your root `.htaccess` file after taking a full backup.

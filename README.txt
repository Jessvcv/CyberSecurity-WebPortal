SecureCourse Web Portal - README

This document explains how to set up the SecureCourse web
portal, including Apache configuration, folder structure,
Unix permissions, groups, and key security features.

1. Apache Setup (macOS)

macOS includes Apache by default.

1. Start Apache:
   sudo apachectl start

2. Verify Apache is running:
   Open http://localhost in a browser.

3. Project location:
   Place the SecureCourse folder inside:
   /Library/WebServer/Documents/securecourse

4. Restart Apache after any changes:
   sudo apachectl restart

5. PHP support:
   PHP is already enabled on most macOS versions.
   If needed, enable in /etc/apache2/httpd.conf:
   LoadModule php_module libexec/apache2/libphp.so

6. Access website:
   http://localhost/securecourse/

Alternatively, you may run a local PHP server:
   cd /Library/WebServer/Documents/securecourse
   php -S localhost:8000

2. Directory Structure

securecourse/
│
├── index.php            Main dashboard
├── login.php            Login page
├── logout.php           Logout handler
├── upload.php           Upload handler
├── materials.php        View course materials
├── assignments.php      View assignments
├── submissions.php      Faculty-only submissions viewer
├── public.php           Public files
├── search.php           Search tool
│
├── includes/
│   ├── layout.php       Header + sidebar layout
│   ├── layout_end.php   Footer layout
│   ├── user.php         User authentication and roles
│   ├── helpers.php      Filename sanitization
│   └── logger.php       Upload/download logging
│
├── static/
│   └── style.css        UI styling
│
└── uploads/
    ├── materials/       Faculty-only
    ├── assignments/     Faculty-only
    ├── submissions/     Students submit work (sticky bit)
    └── public/          World-readable

3. Permissions and Unix Groups

Custom groups were created:

1. Create groups:
   sudo dseditgroup -o create faculty
   sudo dseditgroup -o create students

2. Add user to groups:
   sudo dseditgroup -o edit -a USERNAME -t user faculty
   sudo dseditgroup -o edit -a USERNAME -t user students

3. Folder ownership and permissions:

   Faculty-controlled upload folders:
   sudo chown -R _www:faculty uploads/materials
   sudo chown -R _www:faculty uploads/assignments
   sudo chmod -R 770 uploads/materials uploads/assignments

   Student submission folder:
   sudo chown -R _www:students uploads/submissions
   sudo chmod 770 uploads/submissions
   sudo chmod +t uploads/submissions   (sticky bit enabled)

   Public folder:
   sudo chown -R _www:_www uploads/public
   sudo chmod 775 uploads/public

Explanation of permission logic:
- Faculty group members can write to materials/ and assignments/
- Students can upload only to submissions/
- Sticky bit prevents students from deleting one another’s files
- Public folder may be viewed by anyone

When using the built-in PHP server, permissions may be loosened
because files are served under the logged-in user instead of _www.


4. Security Features Implemented

The SecureCourse portal includes multiple layers of protection:

1. Role-Based Access Control
   - Faculty, Student, and Guest roles
   - Pages enforce access with server-side checks
   - Prevents URL manipulation from bypassing permissions

2. Session Security
   - session_regenerate_id(true) on login
   - Prevents session fixation attacks

3. Input Sanitization
   - All filenames cleaned using a secure filter to prevent
     command injection or special characters.

4. Directory Traversal Protection
   - User uploads cannot contain "../"
   - Sanitized filenames remove dangerous sequences

5. Secure Upload Handling
   - Uploaded files stored in protected directories
   - Permissions restrict which roles can write where
   - is_uploaded_file() and move_uploaded_file() used safely

6. Sticky Bit for submissions/
   - Students cannot delete or overwrite each other’s files

7. Optional Logging
   - Uploads and downloads logged for auditing

8. Optional Password Hashing
   - password_hash() and password_verify() may be used
     to replace plaintext demo passwords

9. Users Cannot Access Other Users’ Files
   - Due to Unix group isolation and role-based code checks


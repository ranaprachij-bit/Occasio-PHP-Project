OCCASIO PHP VERSION

Files:
- index.php       Home, events, process, gallery, reviews
- register.php    User registration
- login.php       User login
- booking.php     Event booking (login required)
- payment.php     Advance payment confirmation
- details.php     Logged-in user's latest booking
- contact.php     Contact form saved to database
- logout.php      Logout
- db.php          MySQL connection
- database.sql    Database and table creation
- css/style.css   Original supplied Occasio blue design

SETUP (XAMPP):
1. Install/start Apache and MySQL.
2. Open phpMyAdmin.
3. Import database.sql.
4. If your MySQL username/password differs, edit db.php.
5. Put the 'occasio_php' folder inside htdocs.
6. Open:
   http://localhost/occasio_php/

This version replaces the original JavaScript localStorage user/booking storage with PHP sessions + MySQL.
Passwords are stored with password_hash().

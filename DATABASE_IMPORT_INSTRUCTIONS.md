ary yrr level of act# DATABASE IMPORT INSTRUCTIONS

## The error "Table 'daily5.user_preferences' doesn't exist" means you need to import the database tables.

## METHOD 1: Using phpMyAdmin (EASIEST)
1. Open your browser and go to: http://localhost/phpmyadmin
2. Click on "SQL" tab at the top
3. Copy ALL the content from `database.sql` file
4. Paste it into the SQL query box
5. Click "Go" button at the bottom
6. Done! All tables will be created

## METHOD 2: Using MySQL Command Line
1. Open Command Prompt (CMD)
2. Navigate to XAMPP mysql bin folder:
   ```
   cd C:\xampp\mysql\bin
   ```
3. Run this command:
   ```
   mysql.exe -u root daily5 < C:\xampp\htdocs\daily5\database.sql
   ```
4. Done!

## METHOD 3: Using XAMPP Shell
1. Open XAMPP Control Panel
2. Click "Shell" button
3. Run this command:
   ```
   mysql -u root daily5 < /xampp/htdocs/daily5/database.sql
   ```
4. Done!

## VERIFY TABLES WERE CREATED
1. Go to http://localhost/phpmyadmin
2. Click on "daily5" database on the left
3. You should see these tables:
   - users
   - user_preferences
   - user_sessions
   - challenge_completions
   - user_stats

## If you get any errors, make sure:
- XAMPP MySQL is running (green in XAMPP Control Panel)
- The database.sql file exists in c:\xampp\htdocs\daily5\

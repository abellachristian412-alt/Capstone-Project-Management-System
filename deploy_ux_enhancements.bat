@echo off
echo ========================================
echo Deploying UX Enhancements to Production
echo ========================================
echo.

echo [1/10] Copying enhanced CSS...
copy /Y "assets\css\enhanced-submissions.css" "C:\xampp\htdocs\capstone-system\assets\css\"

echo [2/10] Copying file-upload.js...
copy /Y "assets\js\file-upload.js" "C:\xampp\htdocs\capstone-system\assets\js\"

echo [3/10] Copying autocomplete.js...
copy /Y "assets\js\autocomplete.js" "C:\xampp\htdocs\capstone-system\assets\js\"

echo [4/10] Copying real-time-validation.js...
copy /Y "assets\js\real-time-validation.js" "C:\xampp\htdocs\capstone-system\assets\js\"

echo [5/10] Copying deadline-manager.js...
copy /Y "assets\js\deadline-manager.js" "C:\xampp\htdocs\capstone-system\assets\js\"

echo [6/10] Copying submission-helpers.js...
copy /Y "assets\js\submission-helpers.js" "C:\xampp\htdocs\capstone-system\assets\js\"

echo [7/10] Copying validate_ajax.php...
copy /Y "includes\validate_ajax.php" "C:\xampp\htdocs\capstone-system\includes\"

echo [8/10] Copying search_students.php...
copy /Y "includes\search_students.php" "C:\xampp\htdocs\capstone-system\includes\"

echo [9/10] Copying header.php...
copy /Y "includes\header.php" "C:\xampp\htdocs\capstone-system\includes\"

echo [10/10] Copying footer.php...
copy /Y "includes\footer.php" "C:\xampp\htdocs\capstone-system\includes\"

echo.
echo ========================================
echo Deployment Complete!
echo ========================================
echo.
echo Next steps:
echo 1. Close any browser tabs with the capstone system
echo 2. Clear your browser cache (Ctrl + Shift + Delete)
echo 3. Visit http://localhost/capstone-system
echo 4. Test the new features!
echo.
pause

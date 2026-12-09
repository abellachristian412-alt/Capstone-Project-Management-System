@echo off
echo ========================================
echo Deploying Rubric Delete Feature
echo ========================================
echo.
echo PLEASE CLOSE YOUR BROWSER TABS FIRST!
echo Press any key when ready...
pause >nul
echo.

echo [1/2] Copying rubric_action.php...
copy /Y "admin\rubric_action.php" "C:\xampp\htdocs\capstone-system\admin\"

echo [2/2] Copying rubric_detail.php...
copy /Y "admin\rubric_detail.php" "C:\xampp\htdocs\capstone-system\admin\"

echo.
echo ========================================
echo Deployment Complete!
echo ========================================
echo.
echo The DELETE button is now available!
echo.
echo To delete the "sgrdg" rubric:
echo 1. Refresh your browser (F5)
echo 2. Click on "Manage" next to "sgrdg"
echo 3. Click the red "Delete" button
echo 4. Confirm the deletion
echo.
echo Note: You can only delete rubrics that are NOT being used
echo in any evaluations or defenses. If it's being used, you can
echo set it to "Inactive" instead.
echo.
pause

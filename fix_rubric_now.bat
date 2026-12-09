@echo off
echo ========================================
echo FIXING RUBRIC DELETE ERROR
echo ========================================
echo.
echo Close your browser tab showing the error first!
echo Then press any key...
pause >nul
echo.
echo Copying fixed file...
copy /Y "admin\rubric_action.php" "C:\xampp\htdocs\capstone-system\admin\rubric_action.php"
echo.
if %ERRORLEVEL% EQU 0 (
    echo SUCCESS! Fixed file deployed.
    echo.
    echo Now refresh your browser and try deleting again!
) else (
    echo FAILED! File is still being used.
    echo.
    echo Please:
    echo 1. Close ALL browser tabs with localhost/capstone-system
    echo 2. Wait 5 seconds
    echo 3. Run this script again
)
echo.
pause

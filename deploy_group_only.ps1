# Deploy Group-Only Workflow Changes
# Removes individual assignments from teacher UI

Write-Host "========================================" -ForegroundColor Cyan
Write-Host " Deploy Group-Only Assignment Workflow" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$workspace = "c:\Users\christian b abella\OneDrive\Desktop\VS CODE_FOR PROJECTS\capstone-system"
$production = "C:\xampp\htdocs\capstone-system"

Write-Host "Deploying files..." -ForegroundColor Yellow

# Close any browser tabs first
Write-Host "Please close any browser tabs showing /teacher/assignments.php" -ForegroundColor Red
Write-Host "Press any key when ready..." -ForegroundColor Yellow
$null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")

try {
    Copy-Item "$workspace\teacher\assignments.php" "$production\teacher\assignments.php" -Force -ErrorAction Stop
    Write-Host "✓ teacher/assignments.php deployed" -ForegroundColor Green
    
    Copy-Item "$workspace\teacher\assignment_submit.php" "$production\teacher\assignment_submit.php" -Force -ErrorAction Stop
    Write-Host "✓ teacher/assignment_submit.php deployed" -ForegroundColor Green
    
    Write-Host ""
    Write-Host "========================================" -ForegroundColor Green
    Write-Host " Deployment Successful!" -ForegroundColor Green
    Write-Host "========================================" -ForegroundColor Green
    Write-Host ""
    Write-Host "Changes made:" -ForegroundColor Cyan
    Write-Host "  • Removed 'Individual Assignments' section" -ForegroundColor White
    Write-Host "  • Removed individual assignment removal action" -ForegroundColor White
    Write-Host "  • System now uses ONLY group-based assignments" -ForegroundColor White
    Write-Host ""
    Write-Host "Refresh your browser to see the changes!" -ForegroundColor Yellow
    Write-Host "URL: http://localhost/capstone-system/teacher/assignments.php" -ForegroundColor Cyan
}
catch {
    Write-Host ""
    Write-Host "========================================" -ForegroundColor Red
    Write-Host " Deployment Failed!" -ForegroundColor Red
    Write-Host "========================================" -ForegroundColor Red
    Write-Host ""
    Write-Host "Error: $_" -ForegroundColor Red
    Write-Host ""
    Write-Host "Make sure:" -ForegroundColor Yellow
    Write-Host "  • XAMPP is running" -ForegroundColor White
    Write-Host "  • All browser tabs are closed" -ForegroundColor White
    Write-Host "  • Files are not open in another editor" -ForegroundColor White
}

Write-Host ""
Write-Host "Press any key to exit..."
$null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")

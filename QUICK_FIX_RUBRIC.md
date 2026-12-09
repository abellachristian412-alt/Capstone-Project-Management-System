# Quick Fix for Rubric Delete Error

## The Error
The error occurred because of a bug in the code on line 56 of rubric_action.php.

## ✅ Fixed!

I've corrected the bug. Now you need to copy the fixed file.

## 📋 Steps to Fix:

### Step 1: Close Browser Tab
Close the browser tab showing the error

### Step 2: Copy the Fixed File

**Manual Copy:**
1. Open File Explorer
2. Go to: `C:\Users\christian b abella\OneDrive\Desktop\VS CODE_FOR PROJECTS\capstone-system\admin\`
3. Copy `rubric_action.php`
4. Go to: `C:\xampp\htdocs\capstone-system\admin\`
5. Paste and replace

**OR use Command:**
1. Open PowerShell in your workspace folder
2. Run:
```powershell
Copy-Item -Path "admin\rubric_action.php" -Destination "C:\xampp\htdocs\capstone-system\admin\" -Force
```

### Step 3: Try Deleting Again
1. Go back to Rubrics page
2. Click "Manage" on "sgrdg"
3. Click "Delete" button
4. Confirm

**It should work now!** ✅

---

## What Was Wrong?

**Before (Wrong):**
```php
$usageCheck = db()->prepare('...')->execute(['id' => $rubricId]);
$usageCount = (int) $usageCheck->fetchColumn();
```

**After (Fixed):**
```php
$usageCheckStmt = db()->prepare('...');
$usageCheckStmt->execute(['id' => $rubricId]);
$usageCount = (int) $usageCheckStmt->fetchColumn();
```

The `execute()` method returns a boolean, not a statement object. We need to call `fetchColumn()` on the statement itself, not on the result of `execute()`.

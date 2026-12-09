# File Preview System - Deployment Checklist

## Pre-Deployment Verification

### ✅ Files Created
- [ ] `shared/file_preview.php` - Main preview UI page
- [ ] `shared/file_view.php` - Inline view endpoint  
- [ ] `shared/file_download.php` - Download endpoint
- [ ] `FILE_PREVIEW_SYSTEM.md` - Complete documentation

### ✅ Files Updated
- [ ] `student/submission_detail.php` - Updated document links
- [ ] `adviser/proposal_review.php` - Updated document links
- [ ] `admin/project_detail.php` - Updated document links
- [ ] `admin/milestone_submissions.php` - Updated document links
- [ ] `panelist/evaluate.php` - Updated document links
- [ ] `README.md` - Added File Preview System feature

---

## Deployment Steps

### Step 1: Backup Current System
```bash
# Backup production files
cd C:\xampp\htdocs\capstone-system
mkdir backup-$(date +%Y%m%d)
cp -r shared backup-$(date +%Y%m%d)/
cp -r student backup-$(date +%Y%m%d)/
cp -r adviser backup-$(date +%Y%m%d)/
cp -r admin backup-$(date +%Y%m%d)/
cp -r panelist backup-$(date +%Y%m%d)/
```

### Step 2: Deploy New Files
```bash
# Copy from workspace to production
# Adjust paths according to your setup

# New preview endpoints
cp "c:\Users\christian b abella\OneDrive\Desktop\VS CODE_FOR PROJECTS\capstone-system\shared\file_preview.php" C:\xampp\htdocs\capstone-system\shared\
cp "c:\Users\christian b abella\OneDrive\Desktop\VS CODE_FOR PROJECTS\capstone-system\shared\file_view.php" C:\xampp\htdocs\capstone-system\shared\
cp "c:\Users\christian b abella\OneDrive\Desktop\VS CODE_FOR PROJECTS\capstone-system\shared\file_download.php" C:\xampp\htdocs\capstone-system\shared\

# Updated document link pages
cp "c:\Users\christian b abella\OneDrive\Desktop\VS CODE_FOR PROJECTS\capstone-system\student\submission_detail.php" C:\xampp\htdocs\capstone-system\student\
cp "c:\Users\christian b abella\OneDrive\Desktop\VS CODE_FOR PROJECTS\capstone-system\adviser\proposal_review.php" C:\xampp\htdocs\capstone-system\adviser\
cp "c:\Users\christian b abella\OneDrive\Desktop\VS CODE_FOR PROJECTS\capstone-system\admin\project_detail.php" C:\xampp\htdocs\capstone-system\admin\
cp "c:\Users\christian b abella\OneDrive\Desktop\VS CODE_FOR PROJECTS\capstone-system\admin\milestone_submissions.php" C:\xampp\htdocs\capstone-system\admin\
cp "c:\Users\christian b abella\OneDrive\Desktop\VS CODE_FOR PROJECTS\capstone-system\panelist\evaluate.php" C:\xampp\htdocs\capstone-system\panelist\
```

### Step 3: Verify File Permissions
```bash
# Ensure web server can read the files
# On Windows/XAMPP, this is usually automatic
# On Linux/Apache:
chmod 644 C:\xampp\htdocs\capstone-system\shared\file_*.php
```

### Step 4: Clear PHP OpCache (if enabled)
```bash
# Restart Apache to clear opcode cache
# Or use Apache control panel in XAMPP
```

---

## Testing Protocol

### Test 1: PDF Preview
1. Log in as student (student@usl.edu.ph / student123)
2. Go to "My Projects"
3. Upload a test PDF file (e.g., sample-proposal.pdf)
4. Click the PDF filename
5. **Expected**: Preview page opens with PDF in iframe
6. **Expected**: Can see PDF content inline
7. Click "Download" button
8. **Expected**: PDF downloads to browser

### Test 2: Image Preview
1. Upload an image file (e.g., diagram.png)
2. Click the image filename
3. **Expected**: Preview page shows image scaled to fit
4. **Expected**: Image loads correctly
5. Click "Download" button
6. **Expected**: Image downloads

### Test 3: Text File Preview
1. Upload a text file (e.g., readme.txt)
2. Click the text filename
3. **Expected**: Preview page shows formatted text
4. **Expected**: Text is readable with line breaks preserved
5. Click "Download" button
6. **Expected**: Text file downloads

### Test 4: Video Preview
1. Upload a video file (e.g., demo.mp4)
2. Click the video filename
3. **Expected**: Preview page shows HTML5 video player
4. **Expected**: Can play, pause, adjust volume
5. Click "Download" button
6. **Expected**: Video file downloads

### Test 5: Office Document
1. Upload a Word document (e.g., report.docx)
2. Click the document filename
3. **Expected**: Preview page shows "Download to view" message
4. **Expected**: Large download button displayed
5. Click "Download" button
6. **Expected**: Document downloads

### Test 6: Access Control
1. Log in as Student A
2. Note a project document ID from Student A's project
3. Log out
4. Log in as Student B
5. Try to access: `http://localhost/capstone-system/shared/file_preview.php?id={Student_A_doc_id}`
6. **Expected**: Error message "Access denied" or redirect
7. **Expected**: Cannot view Student A's document

### Test 7: Direct Download Links
1. On any document list page, find the download button (small icon next to filename)
2. Click the download button
3. **Expected**: File downloads immediately without opening preview page
4. **Expected**: No preview page shown

### Test 8: Back Button
1. View any document preview
2. Click the "Back" button
3. **Expected**: Returns to previous page
4. **Expected**: No browser errors

### Test 9: Mobile Responsive
1. Open preview on mobile device or use browser dev tools responsive mode
2. View a PDF, image, and video
3. **Expected**: Layout adjusts to mobile screen
4. **Expected**: Buttons remain accessible
5. **Expected**: Content scales appropriately

### Test 10: Loading State
1. Upload a large file (5-10 MB PDF)
2. Click to preview
3. **Expected**: Loading spinner shows immediately
4. **Expected**: Spinner disappears when content loads
5. **Expected**: No flash of unstyled content

---

## Rollback Plan

If issues occur after deployment:

### Quick Rollback
```bash
# Restore from backup
cd C:\xampp\htdocs\capstone-system
cp -r backup-YYYYMMDD/* ./
# Restart Apache
```

### Partial Rollback (Keep new endpoints, restore old links)
If new endpoints work but links are broken:
```bash
# Only restore the page files, keep shared/file_*.php
cp backup-YYYYMMDD/student/submission_detail.php student/
cp backup-YYYYMMDD/adviser/proposal_review.php adviser/
cp backup-YYYYMMDD/admin/project_detail.php admin/
cp backup-YYYYMMDD/admin/milestone_submissions.php admin/
cp backup-YYYYMMDD/panelist/evaluate.php panelist/
```

---

## Post-Deployment Monitoring

### Week 1: Watch For
- [ ] Error logs in `C:\xampp\apache\logs\error.log`
- [ ] User complaints about downloads
- [ ] Slow preview loading times
- [ ] Access control violations
- [ ] Missing file errors

### Metrics to Track
- [ ] Preview page views
- [ ] Download button clicks
- [ ] Error rate (404s, 403s)
- [ ] Average preview load time
- [ ] File type distribution

### User Feedback
- [ ] Survey users: "Is the new file preview helpful?"
- [ ] Collect feedback on preview quality
- [ ] Note any file types that don't preview well
- [ ] Ask about download speed

---

## Troubleshooting Guide

### Issue: "File not found" error
**Cause**: Document record exists but physical file missing
**Solution**: 
1. Check `uploads/` directory for file
2. Verify `storage_path` in database matches actual file location
3. Check file permissions

### Issue: PDF not loading in iframe
**Cause**: Browser security settings or MIME type issue
**Solution**:
1. Check browser console for errors
2. Verify Content-Type header is `application/pdf`
3. Test in different browser
4. Try direct download as fallback

### Issue: "Access denied" for valid user
**Cause**: Permission check logic error
**Solution**:
1. Check user role in database
2. Verify project assignment (for students/advisers)
3. Check defense assignment (for panelists)
4. Review audit log for user actions

### Issue: Download button not working
**Cause**: JavaScript error or incorrect URL
**Solution**:
1. Check browser console
2. Verify `file_download.php` exists and is accessible
3. Test direct URL: `/shared/file_download.php?id=X`

### Issue: Images too large/small
**Cause**: CSS styling issue
**Solution**:
1. Check responsive breakpoints
2. Adjust max-width in file_preview.php
3. Test on various screen sizes

### Issue: Video won't play
**Cause**: Unsupported codec or browser
**Solution**:
1. Check video codec (MP4/H.264 most compatible)
2. Test in different browser
3. Verify MIME type
4. Consider transcoding video

---

## Success Criteria

After deployment, the system should meet all these criteria:

✅ **Functional Requirements**
- [ ] Users can preview PDFs inline
- [ ] Users can preview images inline
- [ ] Users can preview videos inline
- [ ] Users can preview text files inline
- [ ] Office docs show download message
- [ ] Download button forces file download
- [ ] Back button returns to previous page

✅ **Performance Requirements**
- [ ] Preview page loads in <2 seconds (normal files)
- [ ] Large files (>5MB) show loading spinner
- [ ] No timeout errors on large files

✅ **Security Requirements**
- [ ] Students cannot view other students' files
- [ ] Advisers can only view assigned projects
- [ ] Panelists can only view assigned defenses
- [ ] Admins can view all files
- [ ] Unauthenticated users cannot access files

✅ **UX Requirements**
- [ ] Preview opens on single click (no forced download)
- [ ] Loading state visible during file load
- [ ] Clear download button always visible
- [ ] Mobile responsive layout
- [ ] No broken links or 404 errors

✅ **Documentation Requirements**
- [ ] FILE_PREVIEW_SYSTEM.md exists and is accurate
- [ ] Code comments explain logic
- [ ] README.md updated with feature
- [ ] This checklist completed

---

## Sign-Off

**Deployed By**: _________________________  
**Date**: _________________________  
**All Tests Passed**: ☐ Yes ☐ No  
**Issues Found**: _________________________  
**Rollback Required**: ☐ Yes ☐ No  

**Notes**:
________________________________________________
________________________________________________
________________________________________________

---

**Next Review Date**: _________________________

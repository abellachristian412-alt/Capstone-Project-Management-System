# File Preview System Documentation

## Overview
The USLT Capstone System now includes a professional file preview system that allows users to view documents directly in the browser without requiring downloads for common file types.

## Architecture

The system consists of three separate endpoints following senior developer standards:

### 1. **file_preview.php** - Main Preview UI
- **URL Pattern**: `/shared/file_preview.php?id={document_id}`
- **Purpose**: Full-featured preview page with UI, back button, and download option
- **When to use**: Default link for all document references in the application

### 2. **file_view.php** - Inline View Endpoint
- **URL Pattern**: `/shared/file_view.php?id={document_id}`
- **Purpose**: Serves files with `Content-Disposition: inline` for embedding
- **When to use**: Internal use by iframes, img tags, and media players

### 3. **file_download.php** - Download Endpoint
- **URL Pattern**: `/shared/file_download.php?id={document_id}`
- **Purpose**: Forces file download with `Content-Disposition: attachment`
- **When to use**: Direct download buttons and links

## Supported File Types

### PDF Files
- **Preview**: Full-document viewer using browser's native PDF renderer
- **Features**: Embedded toolbar, zoom, navigation
- **Fallback**: Download link if browser doesn't support PDF viewing

### Images (jpg, jpeg, png, gif, svg, webp, bmp, ico)
- **Preview**: Full-size image display with responsive scaling
- **Features**: Max-width constraint, background for contrast
- **Fallback**: None needed (all browsers support image display)

### Text Files (txt, log, md, json, xml, csv, sql)
- **Preview**: Formatted text display with syntax preservation
- **Features**: First 100KB shown, line wrapping, monospace font
- **Limitations**: Large files are truncated with notice

### Video Files (mp4, webm, ogg, mov)
- **Preview**: HTML5 video player
- **Features**: Play/pause, fullscreen, volume controls
- **Fallback**: Download link if format not supported

### Audio Files (mp3, wav, ogg, m4a)
- **Preview**: HTML5 audio player
- **Features**: Play/pause, timeline, volume controls
- **Fallback**: Download link if format not supported

### Office Documents (doc, docx, xls, xlsx, ppt, pptx)
- **Preview**: Download-only with message
- **Reason**: Requires Microsoft Office or LibreOffice to view properly
- **Future Enhancement**: Could integrate Office Online or LibreOffice conversion

### Unsupported Files (exe, zip, rar, etc.)
- **Preview**: Download-only with message
- **Action**: Provides prominent download button

## User Interface Features

### Loading State
- Animated spinner shown while file loads
- Prevents user confusion during large file loads
- Automatically hidden when content renders

### Navigation
- **Back Button**: Returns to previous page (uses browser history)
- **Download Button**: Direct download of current file
- Dual-action interface gives users clear options

### File Metadata
- Filename displayed prominently
- File size shown in human-readable format (KB/MB)
- File type badge for quick identification

### Responsive Design
- Mobile-friendly layout
- Touch-optimized buttons
- Responsive iframes and images
- Adapts to screen size

## Security

### Access Control
All three endpoints enforce the same security rules:
1. User must be authenticated (`require_login()`)
2. Document must exist in database
3. User must have permission to access the file:
   - **Students**: Own project documents only
   - **Advisers**: Assigned project documents
   - **Panelists**: Assigned defense documents
   - **Admin**: All documents

### File Validation
- File existence checked before serving
- MIME type validated against file extension
- Path traversal attacks prevented
- SQL injection prevented via prepared statements

### Error Handling
- Graceful 404 for missing files
- 403 for unauthorized access
- User-friendly error messages
- No sensitive path information leaked

## Implementation Examples

### Basic Document Link
```php
<!-- Clicking opens preview page -->
<a href="<?= base_url('shared/file_preview.php?id=' . $doc['id']) ?>">
    <?= e($doc['original_filename']) ?>
</a>
```

### Document List with Download Button
```php
<div class="d-flex align-items-start justify-content-between">
    <div class="flex-grow-1">
        <a href="<?= base_url('shared/file_preview.php?id=' . $doc['id']) ?>">
            <?= e($doc['original_filename']) ?>
        </a>
        <?= document_type_badge($doc['document_type']) ?>
    </div>
    <a href="<?= base_url('shared/file_download.php?id=' . $doc['id']) ?>" 
       class="btn btn-sm btn-outline-secondary"
       download>
        <svg><!-- download icon --></svg>
    </a>
</div>
```

### Direct Download Only (Templates)
```php
<!-- Templates bypass preview and download directly -->
<a href="<?= base_url('shared/template_download.php?id=' . $template['id']) ?>">
    Download Template
</a>
```

## File Structure

```
shared/
├── file_preview.php      # Main preview UI page
├── file_view.php         # Inline serving endpoint
├── file_download.php     # Download forcing endpoint
├── download.php          # (DEPRECATED - replaced by above)
└── template_download.php # Template-specific download (unchanged)
```

## Migration Notes

### What Changed
- **Old**: `shared/download.php?id=X` (single endpoint with view/download modes)
- **New**: Separate endpoints for view and download operations

### Updated Files
1. `student/submission_detail.php` - Project documents
2. `adviser/proposal_review.php` - Proposal documents
3. `admin/project_detail.php` - Admin project view
4. `admin/milestone_submissions.php` - Milestone submissions
5. `panelist/evaluate.php` - Defense documents

### Backward Compatibility
The old `download.php` file can remain for backward compatibility if needed, but all new links use the new system.

## Testing Checklist

- [ ] PDF preview loads correctly in iframe
- [ ] Images display at correct size
- [ ] Text files show formatted content
- [ ] Video player controls work
- [ ] Audio player controls work
- [ ] Office files show download message
- [ ] Unsupported files show download button
- [ ] Download button forces file download
- [ ] Back button returns to previous page
- [ ] Loading spinner appears and disappears
- [ ] Access control prevents unauthorized access
- [ ] Mobile view is responsive
- [ ] Large files (>10MB) handle gracefully

## Future Enhancements

1. **Office Document Conversion**
   - Integrate LibreOffice headless mode
   - Convert Office docs to PDF for preview
   - Command: `soffice --headless --convert-to pdf file.docx`

2. **Document Thumbnails**
   - Generate preview thumbnails for faster loading
   - Show in file lists before opening preview

3. **Annotations**
   - Allow advisers/panelists to annotate PDFs
   - Store annotations in database
   - Display alongside document

4. **Version Comparison**
   - Side-by-side view of document versions
   - Highlight changes between versions

5. **Full-Text Search**
   - Index document contents
   - Search within uploaded files

## Support

For issues or questions about the file preview system:
1. Check browser console for errors
2. Verify file exists in uploads directory
3. Confirm user has proper access rights
4. Test with different file types
5. Check server PHP error logs

---

**Last Updated**: November 7, 2026  
**Version**: 1.0  
**Author**: Development Team

# 🔧 Troubleshooting Guide

## Common Issues and Solutions

### 1. "Symbolic link already exists" Error

**Problem:** When running `php artisan storage:link`

**Solution:**
```bash
# Remove existing link
rm public/storage

# Create new link
php artisan storage:link
```

Or on Windows:
```cmd
rmdir public\storage
php artisan storage:link
```

---

### 2. Files Not Showing in Public Storage

**Problem:** Uploaded files don't appear or URLs don't work

**Solutions:**

1. Make sure symbolic link exists:
```bash
php artisan storage:link
ls -la public/storage  # Should show link to storage/app/public
```

2. Check file permissions:
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

3. Verify files are in correct directory:
```bash
ls -la storage/app/public/
```

---

### 3. "Class 'League\Flysystem\AwsS3V3\AwsS3V3Adapter' not found"

**Problem:** Trying to use S3 or R2 without AWS SDK

**Solution:**
```bash
composer require league/flysystem-aws-s3-v3 "^3.0"
```

---

### 4. S3: "The bucket does not exist"

**Problem:** S3 operations failing

**Check these:**

1. Bucket name is correct in `.env`:
```env
AWS_BUCKET=exact-bucket-name  # Case sensitive!
```

2. Region matches bucket region:
```env
AWS_DEFAULT_REGION=us-east-1  # Match your bucket's region
```

3. Credentials are valid:
- Check AWS Console → IAM → Users
- Verify access key is active
- Check policy has S3 permissions

4. Bucket permissions allow your IAM user access

---

### 5. R2: "Access Denied" or "Invalid Credentials"

**Problem:** R2 operations failing

**Solutions:**

1. Verify R2 credentials in `.env`:
```env
R2_ACCESS_KEY_ID=your-key-id
R2_SECRET_ACCESS_KEY=your-secret-key
R2_BUCKET=your-bucket-name
R2_ENDPOINT=https://account-id.r2.cloudflarestorage.com
```

2. Check API token permissions in Cloudflare:
- Must have "Read" and "Write" permissions
- Scope should include your bucket

3. Endpoint URL format:
```env
# Correct format:
R2_ENDPOINT=https://abc123.r2.cloudflarestorage.com

# NOT:
R2_ENDPOINT=https://abc123.r2.cloudflarestorage.com/bucket-name
```

---

### 6. "File Not Found" When Viewing

**Problem:** Getting 404 when trying to view files

**Check:**

1. File path encoding:
```php
// URL should use base64 encoding
route('local.view', base64_encode($filePath))
```

2. File actually exists:
```bash
# Check local files
ls -la storage/app/

# Check public files
ls -la storage/app/public/
```

---

### 7. Prepend/Append Not Working

**Problem:** Text not being added to files

**Common causes:**

1. **File doesn't exist yet**
   - Create file first with `Storage::put('file.txt', 'initial content')`
   
2. **Permission issues**
```bash
chmod -R 775 storage
```

3. **Using wrong disk**
```php
// Make sure disk matches where file is stored
Storage::disk('local')->prepend('uploads/file.txt', 'text');
```

---

### 8. Temporary URLs Not Working (S3/R2)

**Problem:** Temporary URL returns error or access denied

**Solutions:**

1. **Check file visibility:**
```php
// File can be private for temporary URLs
Storage::disk('s3')->setVisibility($file, 'private');
```

2. **Verify bucket CORS (for browser access):**
```json
{
  "AllowedOrigins": ["*"],
  "AllowedMethods": ["GET"],
  "AllowedHeaders": ["*"],
  "MaxAgeSeconds": 3000
}
```

3. **Check credentials have presigning permission**

---

### 9. Upload File Too Large

**Problem:** "File too large" error

**Solutions:**

1. **Update validation in controller:**
```php
'file' => 'required|file|max:20480', // 20MB instead of 10MB
```

2. **Increase PHP limits in `php.ini`:**
```ini
upload_max_filesize = 20M
post_max_size = 20M
max_execution_time = 300
```

3. **For Laravel Sail/Docker, update docker-compose.yml:**
```yaml
environment:
  PHP_UPLOAD_MAX_FILESIZE: 20M
  PHP_POST_MAX_SIZE: 20M
```

---

### 10. Directory Not Created

**Problem:** `makeDirectory()` fails

**Solution:**
```bash
# Ensure storage directory has proper permissions
chmod -R 775 storage
chown -R www-data:www-data storage  # Linux/Mac
```

Or check if directory already exists:
```php
if (!Storage::disk('local')->exists('my-folder')) {
    Storage::disk('local')->makeDirectory('my-folder');
}
```

---

### 11. Public URLs Return 404

**Problem:** Public storage URLs not working

**Checklist:**

1. ✅ Symbolic link created: `php artisan storage:link`
2. ✅ Files in `storage/app/public/` not `storage/app/`
3. ✅ APP_URL correct in `.env`: `APP_URL=http://localhost:8000`
4. ✅ Using `Storage::disk('public')` not `Storage::disk('local')`

---

### 12. Cloud Storage Slow

**Problem:** S3/R2 uploads taking too long

**Tips:**

1. **Choose region closest to you:**
```env
AWS_DEFAULT_REGION=us-east-1  # Or closer region
```

2. **Use multipart uploads for large files:**
```php
Storage::disk('s3')->putFile('uploads', $file, [
    'visibility' => 'public',
    'Metadata' => ['uploaded_at' => now()->toString()]
]);
```

3. **Check your internet connection**

4. **For R2, consider using European endpoint if in EU**

---

### 13. IDE Showing Method Errors

**Problem:** PHPStorm/IDE shows "Method not found" for `url()`, `temporaryUrl()`

**This is normal!** These are false positives. The methods exist at runtime through Laravel's Storage facade. The code will work fine.

**To suppress:**
- Add PHPStorm Laravel plugin
- Or add `@mixin` doc block (not necessary for functionality)

---

### 14. Error: "Driver [r2] is not supported"

**Problem:** R2 disk not recognized

**Solution:**
The R2 disk configuration uses `'driver' => 's3'` (not 'r2') because R2 is S3-compatible:

```php
'r2' => [
    'driver' => 's3',  // Important: use 's3' driver
    'key' => env('R2_ACCESS_KEY_ID'),
    // ... rest of config
],
```

---

### 15. Testing Cloud Storage Without Credentials

**Problem:** Want to demo but don't have S3/R2 setup

**Solution:**

The controllers handle this gracefully:
- S3 page shows: "S3 not configured. Please set AWS credentials in .env file."
- R2 page shows: "Cloudflare R2 not configured. Please set R2 credentials in .env file."

You can still demonstrate:
- ✅ Local Storage
- ✅ Public Storage
- ✅ Private Storage

These require no additional setup!

---

## Debug Tips

### Enable Debug Mode

In `.env`:
```env
APP_DEBUG=true
```

### Check Laravel Logs

```bash
tail -f storage/logs/laravel.log
```

### Test Storage Connection

Create `routes/web.php` test route:
```php
Route::get('/test-storage', function() {
    try {
        Storage::disk('local')->put('test.txt', 'Hello World');
        return 'Local: ✅ ' . Storage::disk('local')->get('test.txt');
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});
```

---

## Still Having Issues?

1. Check Laravel version compatibility: `php artisan --version`
2. Clear caches: `php artisan config:clear && php artisan cache:clear`
3. Verify PHP version: `php -v` (Laravel 11 requires PHP 8.2+)
4. Check file permissions: `ls -la storage/`
5. Review Laravel logs: `storage/logs/laravel.log`

---

## Quick Fixes Summary

```bash
# Reset everything
php artisan config:clear
php artisan cache:clear
php artisan view:clear
chmod -R 775 storage bootstrap/cache
rm public/storage
php artisan storage:link

# Test
php artisan serve
```

Then visit http://localhost:8000 and try uploading to Local Storage first.

# 🚀 Laravel Storage Demo - Quick Start

## Instant Demo (No Setup Required)

```bash
php artisan storage:link
mkdir -p storage/app/private
php artisan serve
```

Then visit: **http://localhost:8000**

---

## 📚 What's Included

### Controllers (5)
1. `LocalStorageController` - Local filesystem operations
2. `PublicStorageController` - Public URLs & downloads
3. `PrivateStorageController` - Private files with auth
4. `S3StorageController` - Amazon S3 cloud storage
5. `R2StorageController` - Cloudflare R2 storage

### Features Demonstrated

#### ✅ Local Storage (`/local`)
- Upload files to any directory
- Create directories dynamically
- **Prepend** text to files (add to beginning)
- **Append** text to files (add to end)
- View file contents
- Browse all files and directories
- Delete files/directories

#### ✅ Public Storage (`/public`)
- Upload files to public disk
- Get **permanent public URLs**
- Direct browser access
- Download files
- Symbolic link demonstration

#### ✅ Private Storage (`/private`)
- Upload to private (non-web-accessible) location
- Controlled download via routes
- **Temporary URL** generation
- Secure file handling

#### ✅ S3 Storage (`/s3`)
- Upload with public/private visibility
- **Temporary signed URLs** (expires in 5 min)
- **Permanent URLs** for public files
- Change visibility dynamically
- Cloud file management

#### ✅ R2 Storage (`/r2`)
- S3-compatible API
- Zero egress fees
- Same features as S3
- Cost-effective alternative

---

## 🎯 Demo Routes

| Route | Purpose |
|-------|---------|
| `/` | Home - Navigation page |
| `/local` | Local storage demo |
| `/public` | Public storage demo |
| `/private` | Private storage demo |
| `/s3` | Amazon S3 demo |
| `/r2` | Cloudflare R2 demo |

---

## 🔑 Key Laravel Methods Shown

```php
// Basic Operations
Storage::disk('local')->put('file.txt', 'content');
Storage::disk('local')->get('file.txt');
Storage::disk('local')->exists('file.txt');
Storage::disk('local')->delete('file.txt');

// File Information
Storage::size('file.txt');
Storage::lastModified('file.txt');

// Directory Operations
Storage::makeDirectory('my-folder');
Storage::allFiles();
Storage::allDirectories();
Storage::deleteDirectory('my-folder');

// Advanced Operations
Storage::prepend('file.txt', 'Add to beginning');
Storage::append('file.txt', 'Add to end');

// URLs
Storage::url('file.jpg');  // Permanent URL
Storage::temporaryUrl('file.jpg', now()->addMinutes(5));  // Temp URL
Storage::download('file.pdf');  // Force download

// Visibility
Storage::setVisibility('file.jpg', 'public');
Storage::setVisibility('file.jpg', 'private');
```

---

## 🛠️ Optional: Cloud Setup

### For S3:
```bash
composer require league/flysystem-aws-s3-v3 "^3.0"
```

Add to `.env`:
```env
AWS_ACCESS_KEY_ID=xxx
AWS_SECRET_ACCESS_KEY=xxx
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=my-bucket
```

### For R2:
Same package as S3, just add to `.env`:
```env
R2_ACCESS_KEY_ID=xxx
R2_SECRET_ACCESS_KEY=xxx
R2_BUCKET=my-bucket
R2_ENDPOINT=https://xxx.r2.cloudflarestorage.com
R2_URL=https://my-domain.com
```

---

## 💡 Teaching Points

1. **Local vs Cloud**: Local = single server, Cloud = global scale
2. **Public vs Private**: Public = direct URL, Private = auth required
3. **Temporary URLs**: Perfect for downloads, streaming, temporary access
4. **S3 Compatibility**: Many services (R2, Spaces, MinIO) use S3 API
5. **Best Practice**: Private for sensitive, public for assets

---

## ✨ Demo Flow (20 min total)

1. **Local Storage** (7 min)
   - Upload a text file
   - Create directory
   - Prepend/append to file
   - View file contents
   - Show directory listing

2. **Public Storage** (4 min)
   - Upload an image
   - Show permanent URL in browser
   - Explain `storage:link`

3. **Private Storage** (4 min)
   - Upload file
   - Try to access directly (fails!)
   - Use download route (works!)
   - Generate temp URL

4. **S3/R2** (5 min if configured)
   - Upload with visibility toggle
   - Generate temporary signed URL
   - Explain cloud benefits

---

## 🐛 Common Issues

**"Symbolic link already exists"**
```bash
rm public/storage && php artisan storage:link
```

**"AWS SDK not found"**
```bash
composer require league/flysystem-aws-s3-v3 "^3.0"
```

**Files not showing**
- Local: Check `storage/app/`
- Public: Run `php artisan storage:link`
- S3/R2: Verify credentials in `.env`

---

## 📖 Documentation

- Laravel Storage: https://laravel.com/docs/12.x/filesystem
- AWS S3: https://aws.amazon.com/s3/
- Cloudflare R2: https://developers.cloudflare.com/r2/

---

**Ready to demo!** 🎉

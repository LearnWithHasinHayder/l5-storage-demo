# Laravel Storage System Demo

This is a comprehensive demonstration of Laravel's Storage System capabilities for class demonstration.

## Features Demonstrated

### 1. **Local Storage**
- File uploads to local filesystem
- Directory traversing and listing
- Creating directories
- Prepending content to files
- Appending content to files
- Viewing file contents
- Deleting files and directories
- File metadata (size, last modified)

### 2. **Public Storage**
- Public file uploads
- Permanent public URLs
- Direct file downloads
- Symbolic link setup (`storage:link`)

### 3. **Private Storage**
- Private file uploads (not web-accessible)
- Controlled download routes
- Temporary URL generation
- Secure file access

### 4. **Amazon S3 Storage**
- Cloud file uploads
- Public/Private visibility control
- Temporary signed URLs (time-limited access)
- Permanent public URLs
- Changing file visibility dynamically
- File deletion from cloud

### 5. **Cloudflare R2 Storage**
- S3-compatible storage
- Zero egress fees
- Same features as S3 (temporary/permanent URLs, visibility control)
- Cost-effective cloud storage

## Setup Instructions

### 1. Install Dependencies

```bash
composer install
npm install
```

### 2. Environment Configuration

Copy `.env.example` to `.env`:

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Configure Storage Drivers

#### For Local and Public Storage (No configuration needed)

Just run:
```bash
php artisan storage:link
```

#### For Amazon S3

Add to your `.env`:
```env
AWS_ACCESS_KEY_ID=your-access-key
AWS_SECRET_ACCESS_KEY=your-secret-key
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=your-bucket-name
```

Install the S3 package if not already installed:
```bash
composer require league/flysystem-aws-s3-v3 "^3.0"
```

#### For Cloudflare R2

Add to your `.env`:
```env
R2_ACCESS_KEY_ID=your-r2-access-key
R2_SECRET_ACCESS_KEY=your-r2-secret-key
R2_BUCKET=your-r2-bucket-name
R2_ENDPOINT=https://your-account-id.r2.cloudflarestorage.com
R2_URL=https://your-public-r2-domain.com
```

### 4. Run the Application

```bash
php artisan serve
```

Visit `http://localhost:8000` to see the demo.

## Demo Structure

```
├── Controllers/
│   ├── LocalStorageController.php    # Local filesystem operations
│   ├── PublicStorageController.php   # Public storage with URLs
│   ├── PrivateStorageController.php  # Private storage with auth
│   ├── S3StorageController.php       # Amazon S3 operations
│   └── R2StorageController.php       # Cloudflare R2 operations
│
├── Views/
│   └── storage/
│       ├── index.blade.php           # Main navigation page
│       ├── local.blade.php           # Local storage demo
│       ├── public.blade.php          # Public storage demo
│       ├── private.blade.php         # Private storage demo
│       ├── s3.blade.php              # S3 storage demo
│       ├── r2.blade.php              # R2 storage demo
│       └── view-file.blade.php       # File viewer
│
└── Routes/
    └── web.php                        # All demo routes
```

## Key Laravel Storage Concepts Demonstrated

### Storage Facade Methods

- `Storage::disk('name')` - Select storage disk
- `Storage::put()` - Write file contents
- `Storage::putFile()` - Store uploaded file
- `Storage::get()` - Read file contents
- `Storage::exists()` - Check if file exists
- `Storage::size()` - Get file size
- `Storage::lastModified()` - Get last modified timestamp
- `Storage::url()` - Get public URL
- `Storage::temporaryUrl()` - Generate temporary signed URL
- `Storage::download()` - Download file
- `Storage::delete()` - Delete file(s)
- `Storage::allFiles()` - List all files
- `Storage::allDirectories()` - List all directories
- `Storage::makeDirectory()` - Create directory
- `Storage::deleteDirectory()` - Delete directory
- `Storage::prepend()` - Prepend content to file
- `Storage::append()` - Append content to file
- `Storage::setVisibility()` - Change file visibility

### Best Practices Shown

1. **Separation of Concerns**: Each storage type has its own controller
2. **Error Handling**: Try-catch blocks for cloud storage operations
3. **Validation**: File upload validation (size, type)
4. **Security**: Private files not directly accessible
5. **User Feedback**: Success/error messages
6. **Temporary URLs**: Time-limited access to private files
7. **Visibility Control**: Public vs private file management

## Documentation

Official Laravel Documentation: https://laravel.com/docs/12.x/filesystem

## Demo Usage Tips

- Start with Local Storage to understand basic operations
- Move to Public Storage to see URL generation
- Explore Private Storage for secure file handling
- Try S3 or R2 if you have cloud credentials configured
- Use the view file feature to see file contents
- Test prepend/append operations with text files
- Experiment with temporary URLs (they expire!)

## Notes for Demonstration

- Local storage files are in `storage/app/`
- Public storage files are in `storage/app/public/`
- The `storage:link` command creates a symbolic link from `public/storage` to `storage/app/public`
- S3 and R2 require proper credentials to function
- Temporary URLs typically expire after 5 minutes (configurable)
- All controllers include error handling for missing credentials

---

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>


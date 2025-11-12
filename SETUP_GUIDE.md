# Quick Setup Guide for Laravel Storage Demo

## Instant Setup (Local Storage Only)

If you just want to test local and public storage without cloud services:

```bash
# 1. Create symlink for public storage
php artisan storage:link

# 2. Create private directory
mkdir -p storage/app/private

# 3. Start the server
php artisan serve
```

Visit: http://localhost:8000

That's it! You can now test:
- ✅ Local Storage
- ✅ Public Storage  
- ✅ Private Storage

---

## Cloud Storage Setup (Optional)

### Amazon S3 Setup

1. **Get AWS Credentials:**
   - Log in to [AWS Console](https://console.aws.amazon.com/)
   - Go to IAM → Users → Create User
   - Attach policy: `AmazonS3FullAccess`
   - Create access keys

2. **Create S3 Bucket:**
   - Go to S3 → Create Bucket
   - Note the bucket name and region

3. **Install AWS SDK:**
   ```bash
   composer require league/flysystem-aws-s3-v3 "^3.0"
   ```

4. **Add to `.env`:**
   ```env
   AWS_ACCESS_KEY_ID=your-key-id
   AWS_SECRET_ACCESS_KEY=your-secret-key
   AWS_DEFAULT_REGION=us-east-1
   AWS_BUCKET=your-bucket-name
   ```

---

### Cloudflare R2 Setup

1. **Get R2 Credentials:**
   - Log in to [Cloudflare Dashboard](https://dash.cloudflare.com/)
   - Go to R2 → Create Bucket
   - Create API Token (with R2 read/write permissions)

2. **Configure Public Access (Optional):**
   - In R2 bucket settings → Connect Custom Domain
   - Or use R2.dev subdomain for public URLs

3. **Install AWS SDK** (R2 uses S3-compatible API):
   ```bash
   composer require league/flysystem-aws-s3-v3 "^3.0"
   ```

4. **Add to `.env`:**
   ```env
   R2_ACCESS_KEY_ID=your-r2-key-id
   R2_SECRET_ACCESS_KEY=your-r2-secret-key
   R2_BUCKET=your-bucket-name
   R2_ENDPOINT=https://your-account-id.r2.cloudflarestorage.com
   R2_URL=https://your-custom-domain.com
   ```

---

## Troubleshooting

### "Symbolic link already exists"
```bash
# Remove old link and recreate
rm public/storage
php artisan storage:link
```

### "Class 'League\Flysystem\AwsS3V3\AwsS3V3Adapter' not found"
```bash
# Install AWS S3 package
composer require league/flysystem-aws-s3-v3 "^3.0"
```

### "The bucket does not exist"
- Make sure bucket name in `.env` matches exactly
- Verify region is correct
- Check bucket permissions

### Files not showing in Public Storage
```bash
# Make sure symbolic link exists
php artisan storage:link

# Check if files are in correct directory
ls -la storage/app/public/
```

---

## Demo Flow Suggestion

For class demonstration, follow this order:

1. **Start with Local Storage** (5-7 minutes)
   - Upload a file
   - Create a directory
   - View file contents
   - Demonstrate prepend/append to a text file
   - Show directory traversing

2. **Move to Public Storage** (3-5 minutes)
   - Upload an image
   - Show permanent URL
   - Access file directly in browser
   - Explain storage:link

3. **Private Storage** (3-5 minutes)
   - Upload a file
   - Show it's not publicly accessible
   - Demonstrate controlled download
   - Generate temporary URL

4. **S3 (if configured)** (5 minutes)
   - Upload with public visibility
   - Show permanent URL
   - Change to private
   - Generate temporary signed URL
   - Explain cloud storage benefits

5. **R2 (if configured)** (3 minutes)
   - Show S3 compatibility
   - Explain zero egress fees
   - Quick upload/download demo

---

## Testing Checklist

- [ ] Local: Upload file
- [ ] Local: Create directory
- [ ] Local: Prepend to file
- [ ] Local: Append to file
- [ ] Local: View file
- [ ] Local: Delete file
- [ ] Public: Upload file
- [ ] Public: Access via URL
- [ ] Public: Download file
- [ ] Private: Upload file
- [ ] Private: Generate temp URL
- [ ] S3: Upload with visibility
- [ ] S3: Generate signed URL
- [ ] R2: Upload and access

---

## Key Points to Highlight

1. **Local vs Cloud**: Local is free but limited to one server, cloud scales globally
2. **Public vs Private**: Public files have permanent URLs, private need authentication
3. **Temporary URLs**: Time-limited access to private files (great for downloads, media)
4. **S3 Compatibility**: R2, DigitalOcean Spaces, MinIO all use S3 API
5. **Best Practices**: 
   - Use private for sensitive files
   - Use public for assets (images, CSS, JS)
   - Use cloud for scalability and CDN
   - Always validate uploads
   - Set file size limits

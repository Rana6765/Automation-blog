# Automation Blog System - Complete Guide

## 🚀 Overview

A comprehensive automation system for WordPress that streamlines blog content creation and publishing. Users provide blog topics or reference URLs in a Google Sheet, which are automatically processed through ChatGPT to generate engaging content with AI-generated images, drafted in WordPress, and published with one click.

### **Key Features**
- ✅ Google Sheets integration for content requests
- ✅ ChatGPT-powered content generation
- ✅ Automatic image generation (3 images per post)
- ✅ WordPress draft creation
- ✅ One-click publishing to live blog
- ✅ Professional blog theme with side navigation
- ✅ Category management & filtering
- ✅ n8n automation workflow
- ✅ REST API endpoints for external integration
- ✅ Slack notifications for automation events
- ✅ Responsive mobile-friendly design

---

## 📋 Prerequisites

Before starting, ensure you have:

### **Required Software**
- WordPress 5.0 or higher
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Node.js 14+ (for n8n)
- Docker (optional, for containerized n8n)

### **Required API Keys & Services**
1. **OpenAI API Key** - For ChatGPT content generation
   - Sign up at: https://platform.openai.com/api-keys
   - Budget: ~$0.02-0.10 per post (depending on content length)

2. **Google Sheets** - For content request management
   - Create a Google Sheet for blog topics
   - Set up Google Cloud credentials

3. **n8n Automation** - Workflow orchestration
   - Self-hosted or cloud instance
   - Free tier available

4. **Optional: Image Generation**
   - Unsplash API (free, limited)
   - Pexels API (free, unlimited)
   - OpenAI DALL-E (paid, premium quality)

---

## 🔧 Installation & Setup

### **Step 1: Prepare WordPress Environment**

```bash
# Navigate to your WordPress directory
cd /path/to/wordpress

# Ensure wp-content directory is writable
chmod -R 755 wp-content/

# Create themes and plugins directories if missing
mkdir -p wp-content/themes
mkdir -p wp-content/plugins
```

### **Step 2: Install WordPress Theme**

```bash
# Copy theme to WordPress themes directory
cp -r automation-blog-pro /path/to/wordpress/wp-content/themes/

# Activate theme in WordPress admin or via WP-CLI
wp theme activate automation-blog-pro
```

### **Step 3: Install WordPress Plugin**

```bash
# Copy plugin to WordPress plugins directory
cp -r automation-blog-system /path/to/wordpress/wp-content/plugins/

# Activate plugin
wp plugin activate automation-blog-system
```

If you don't have WP-CLI, activate through WordPress admin dashboard:
1. Go to **Plugins** → **Add New** → **Upload Plugin**
2. Select the plugin zip file
3. Click **Activate**

### **Step 4: Configure Environment Variables**

```bash
# Copy and configure environment file
cp config/.env.example config/.env

# Edit with your API keys and settings
nano config/.env
```

**Required Configuration:**
```env
OPENAI_API_KEY=sk-your-key-here
GOOGLE_SHEETS_ID=your-sheet-id
N8N_WEBHOOK_URL=http://your-n8n-instance/webhook/blog
```

### **Step 5: Set Up n8n Workflow**

#### **Option A: Using n8n Cloud**
1. Go to https://app.n8n.cloud and sign up
2. Create a new workflow
3. Import the workflow from `n8n-workflows/blog-automation-workflow.json`
4. Configure credentials:
   - OpenAI API Key
   - Google Sheets OAuth2
   - WordPress OAuth2

#### **Option B: Self-Hosted n8n (Docker)**

```bash
# Run n8n with Docker
docker run -it --rm \
  -p 5678:5678 \
  -v ~/.n8n:/home/node/.n8n \
  n8nio/n8n

# Access at http://localhost:5678
```

**Import Workflow:**
1. Open n8n dashboard
2. Click **Create New Workflow**
3. Click **⋮** (menu) → **Import from File**
4. Select `n8n-workflows/blog-automation-workflow.json`
5. Configure all credentials

### **Step 6: Set Up Google Sheets**

#### **Create Blog Request Sheet**

Create a Google Sheet with these columns:
```
A | Topic
B | Description
C | Category (optional)
D | Status (pending/draft/published)
E | Reference URL (optional)
F | Keywords (comma-separated)
G | Post ID (auto-filled)
H | Generated Date (auto-filled)
```

**Example Data:**
```
| Topic | Description | Category | Status | Reference URL |
|-------|-------------|----------|--------|---------------|
| AI in Marketing | Latest trends... | Technology | pending | https://example.com |
| Web Design 2024 | Modern principles... | Design | pending | |
```

#### **Configure Google Sheets API**

1. Go to https://console.cloud.google.com
2. Create a new project
3. Enable Google Sheets API
4. Create Service Account credentials
5. Download JSON key file
6. Share your Google Sheet with the service account email

#### **Add to n8n**

In n8n Google Sheets node:
- Add OAuth2 credentials OR
- Upload service account JSON file

### **Step 7: Configure WordPress REST API**

Generate OAuth2 credentials for WordPress integration:

```bash
# Using WP-CLI
wp rest-client generate-credentials

# Or manually in WordPress admin:
# Users → Add New → Create user with "Editor" role
```

Add these credentials to n8n's WordPress node.

### **Step 8: Configure Plugin Settings**

1. Go to **WordPress Admin** → **Automation Blog** → **Settings**
2. Enter:
   - OpenAI API Key
   - Google Sheets ID
   - n8n Webhook URL
3. Save settings

---

## 📚 Complete Workflow Walkthrough

### **Flow Diagram**
```
Google Sheet
    ↓
n8n Workflow Triggered
    ↓
Read from Google Sheet (Pending Status)
    ↓
ChatGPT Generate Content (1500-2000 words)
    ↓
ChatGPT Generate 3 Images
    ↓
Create WordPress Draft Post
    ↓
Update Google Sheet Status → "draft"
    ↓
Send Slack Notification
    ↓
[Admin Reviews & Edits in WordPress]
    ↓
WordPress Publish
    ↓
Appears on Blog Home Page
```

### **Step-by-Step User Flow**

1. **Add Content Request**
   - User adds topic row to Google Sheet
   - Sets Status to "pending"
   - Saves sheet

2. **n8n Automation Triggers**
   - Webhook detects new row
   - Reads topic, description, category
   - Passes to ChatGPT

3. **Content Generation**
   - ChatGPT writes article (1500-2000 words)
   - Generates 3 relevant images
   - Returns formatted content

4. **WordPress Draft Creation**
   - Plugin creates draft post
   - Attaches images
   - Sets category & featured image
   - Updates Google Sheet with Post ID

5. **Admin Review**
   - Admin reviews draft in WordPress
   - Can edit content/images
   - Previews before publishing

6. **Publishing**
   - Admin clicks "Publish"
   - Post goes live on home page
   - Google Sheet Status updates to "published"
   - Slack notification sent

---

## 🎨 Theme Features

### **Responsive Design**
- Mobile-first approach
- Works perfectly on all devices
- Adaptive grid layout

### **Navigation**
- Sidebar with category filtering
- Archive browsing
- Recent posts widget
- Search functionality

### **Blog Layout**
- Card-based post grid
- Featured images with hover effects
- Post metadata (author, date, read time)
- Category badges
- "Read More" links

### **Single Post Page**
- Full-width article layout
- Featured image
- Post metadata header
- Related posts section
- Image gallery (automation images displayed)
- Tags & categories

### **Performance Optimized**
- Lazy loading images
- CSS animations
- Minimal JavaScript
- Fast load times

---

## 🔌 API Endpoints

The plugin provides REST API endpoints for external integration:

### **Get Drafts**
```bash
GET /wp-json/automation-blog/v1/drafts?page=1&per_page=10
Authorization: Bearer YOUR_TOKEN
```

**Response:**
```json
{
  "success": true,
  "total": 15,
  "total_pages": 2,
  "posts": [
    {
      "id": 123,
      "title": "Blog Title",
      "excerpt": "...",
      "category": "Technology",
      "date": "2024-01-15T10:00:00",
      "images": [...]
    }
  ]
}
```

### **Get Single Post**
```bash
GET /wp-json/automation-blog/v1/post/123
Authorization: Bearer YOUR_TOKEN
```

### **Publish Post**
```bash
POST /wp-json/automation-blog/v1/publish-post
Authorization: Bearer YOUR_TOKEN
Content-Type: application/json

{
  "post_id": 123
}
```

### **Create Draft from n8n**
```bash
POST /wp-json/automation-blog/v1/create-draft
Content-Type: application/json
X-WP-Nonce: YOUR_NONCE

{
  "title": "Blog Post Title",
  "content": "Full HTML content...",
  "excerpt": "Short description",
  "category_id": 5,
  "featured_image_url": "https://...",
  "images": [
    {"url": "https://...", "alt": "Image 1"},
    {"url": "https://...", "alt": "Image 2"},
    {"url": "https://...", "alt": "Image 3"}
  ]
}
```

---

## 🔐 Security Configuration

### **Best Practices**

1. **API Keys Security**
   - Store in environment variables only
   - Never commit to version control
   - Use `.env` file with `.gitignore`

```bash
# .gitignore
config/.env
config/.env.local
.wordpress-cli.yml
wp-cli.log
```

2. **WordPress Security**
   - Update WordPress, plugins, theme regularly
   - Use strong admin passwords
   - Enable two-factor authentication
   - Limit REST API access

3. **n8n Security**
   - Use HTTPS for webhooks
   - Implement webhook signature verification
   - Restrict webhook access to trusted IPs
   - Use environment variables for secrets

4. **Database Security**
   - Regular backups
   - Strong database passwords
   - Limit database user permissions

---

## 🐛 Troubleshooting

### **Issue: n8n Can't Connect to WordPress**

**Solution:**
1. Check WordPress REST API is enabled
   ```bash
   wp rest-client verify
   ```

2. Verify OAuth credentials in n8n
3. Check firewall allows external connections
4. Test with curl:
   ```bash
   curl -H "Authorization: Bearer TOKEN" \
   https://yoursite.com/wp-json/wp/v2/posts
   ```

### **Issue: ChatGPT Content Not Generated**

**Solution:**
1. Verify OpenAI API key is valid
2. Check API usage/quota in OpenAI dashboard
3. Verify rate limits aren't exceeded
4. Check n8n logs for errors

### **Issue: Images Not Downloading**

**Solution:**
1. Check image URLs are accessible
2. Verify WordPress has permission to create uploads
   ```bash
   chmod -R 755 wp-content/uploads/
   ```

3. Check PHP memory limit
   ```php
   // In wp-config.php
   define('WP_MEMORY_LIMIT', '256M');
   ```

### **Issue: Google Sheets Not Syncing**

**Solution:**
1. Verify Google service account has sheet access
2. Check Google Sheet sharing permissions
3. Verify Sheet ID matches configuration
4. Check n8n Google Sheets credentials

### **Issue: Plugin Activation Error**

**Solution:**
1. Check PHP version (7.4+)
2. Verify file permissions
3. Check WordPress error logs
   ```bash
   tail -f wp-content/debug.log
   ```

4. Disable conflicting plugins temporarily

### **Issue: Images Not Uploading to WordPress**

**Solution:**
1. Check WordPress uploads directory permissions
2. Verify disk space available
3. Check PHP upload limits in php.ini
   ```ini
   upload_max_filesize = 64M
   post_max_size = 64M
   ```

4. Check WordPress media settings

---

## 📊 Monitoring & Logging

### **Enable Debug Mode**

Edit `config/.env`:
```env
DEBUG_MODE=true
LOG_LEVEL=debug
LOG_FILE_PATH=/var/log/automation-blog.log
```

### **View Logs**

```bash
# WordPress debug log
tail -f wp-content/debug.log

# Plugin automation log
tail -f wp-content/plugins/automation-blog-system/logs/automation.log

# n8n logs
docker logs n8n-container
```

### **Monitor API Usage**

In WordPress admin:
1. Go to **Automation Blog** → **Dashboard**
2. View statistics:
   - Total published posts
   - Draft posts awaiting review
   - Categories
   - Recent activity

### **Set Up Slack Notifications**

1. Create Slack webhook: https://api.slack.com/messaging/webhooks
2. Add to `config/.env`:
   ```env
   SLACK_WEBHOOK_URL=https://hooks.slack.com/...
   SLACK_CHANNEL=#blog-automation
   ```

3. Receive notifications for:
   - New drafts created
   - Posts published
   - Automation errors
   - Daily summary reports

---

## 🚀 Advanced Features & Customization

### **Content Quality Filters**

Edit ChatGPT prompt in n8n to customize:
- Writing style (formal, casual, technical)
- Content length
- SEO optimization level
- Target audience

### **Image Selection**

Choose image source in `config/.env`:
```env
IMAGE_SOURCE=OPENAI  # Premium quality AI images
IMAGE_SOURCE=UNSPLASH  # Stock photos
IMAGE_SOURCE=PEXELS  # Creative commons
```

### **Auto-Publishing Schedule**

Enable automatic publishing in plugin settings:
```env
AUTO_PUBLISH=true
AUTO_PUBLISH_SCHEDULE=0 9 * * 1  # Every Monday at 9 AM
```

### **Custom Category Management**

WordPress admin:
1. Posts → Categories
2. Create categories matching your blog topics
3. n8n automatically assigns based on topic match

### **Extend with Additional Features**

**Add Email Notifications:**
```php
// In plugin hooks
add_action( 'automation_blog_post_published', function( $post_id ) {
    wp_mail( 
        get_bloginfo( 'admin_email' ),
        'New Post Published',
        'Post ID: ' . $post_id
    );
} );
```

**Add Post Scheduling:**
Modify n8n workflow to:
1. Create draft
2. Schedule for specific date
3. Auto-publish on schedule

---

## 📦 Deployment

### **Production Checklist**

- [ ] Enable SSL/HTTPS
- [ ] Set up database backups
- [ ] Configure monitoring alerts
- [ ] Implement CDN for images
- [ ] Set up DNS failover
- [ ] Test disaster recovery
- [ ] Document all API keys locations
- [ ] Train team on publishing workflow

### **Recommended Hosting Setup**

```
┌─────────────────────┐
│   CDN (Cloudflare)  │  ← Cache images & assets
└──────────┬──────────┘
           │
┌──────────▼──────────┐
│  WordPress Hosting  │  ← Fast SSD, PHP 7.4+
│  (AWS, Kinsta, etc) │
└──────────┬──────────┘
           │
┌──────────▼──────────┐
│   n8n Server        │  ← Separate VPS for automation
│   (DigitalOcean)    │
└─────────────────────┘
```

### **Backup Strategy**

```bash
# Daily WordPress backup
30 2 * * * /usr/local/bin/backup-wordpress.sh

# Database backup
0 3 * * * mysqldump -u user -p'password' wordpress > backup.sql.gz

# Upload to cloud storage
0 4 * * * aws s3 sync /backups s3://my-backups
```

---

## 🤝 Contributing

Contributions welcome! Please:
1. Fork the repository
2. Create feature branch (`git checkout -b feature/amazing-feature`)
3. Commit changes (`git commit -m 'Add amazing feature'`)
4. Push to branch (`git push origin feature/amazing-feature`)
5. Open Pull Request

---

## 📞 Support & Community

- **Documentation**: See `/docs` folder
- **Issues**: GitHub Issues
- **Discussions**: GitHub Discussions
- **Email**: info.rana012@gmail.com
- **Community Forum**: https://calendly.com/fozle-rabbi-rana/30

---

## 📄 License

This project is licensed under the MIT License - see [LICENSE](LICENSE) file for details.

---

## 🙏 Acknowledgments

- Built with WordPress, n8n, OpenAI API
- Theme inspired by modern blog design patterns
- Security best practices from OWASP

---

## 🎯 Roadmap

### **v1.1 (Q1 2024)**
- [ ] Multi-language support
- [ ] Advanced SEO optimization
- [ ] Analytics dashboard
- [ ] Content calendar

### **v1.2 (Q2 2024)**
- [ ] AI-powered image editing
- [ ] Social media auto-posting
- [ ] Email newsletter integration
- [ ] Advanced caching

### **v2.0 (Q3 2024)**
- [ ] Mobile app
- [ ] Advanced AI model options
- [ ] Custom workflow builder
- [ ] Enterprise features

---

**Last Updated**: December 2024
**Version**: 1.0.0
**Status**: Production Ready ✅

---

## Quick Reference

### Essential Commands

```bash
# Activate plugin via WP-CLI
wp plugin activate automation-blog-system

# Activate theme via WP-CLI
wp theme activate automation-blog-pro

# Create test post
wp post create --post_type=post --post_title="Test" --post_status=draft

# Export drafts
wp post list --post_status=draft --format=csv > drafts.csv

# Clear cache
wp cache flush

# Check database integrity
wp db check-tables
```

### File Structure
```
automation-blog/
├── wordpress-theme/          # Theme files
│   ├── style.css
│   ├── functions.php
│   ├── index.php
│   └── single.php
├── wordpress-plugin/         # Plugin files
│   ├── automation-blog-system.php
│   ├── includes/            # Plugin includes
│   └── assets/              # JS & CSS
├── n8n-workflows/           # n8n workflow exports
├── config/                  # Configuration
│   └── .env.example
├── docs/                    # Additional documentation
└── README.md               # This file
```

For detailed technical documentation, see individual files in the `/docs` directory.

# Quick Start Guide - Automation Blog System

## 5-Minute Setup Overview

### Prerequisites Checklist
- [ ] WordPress 5.0+ installed
- [ ] OpenAI API key (https://platform.openai.com)
- [ ] Google Sheets account
- [ ] n8n instance (cloud or self-hosted)
- [ ] Slack account (optional, for notifications)

---

## Phase 1: WordPress Setup (10 minutes)

### Step 1: Install Theme
```bash
# Copy theme to WordPress
cp -r wordpress-theme /path/to/wp-content/themes/automation-blog-pro

# Activate in WordPress admin:
# Dashboard → Appearance → Themes → Activate "Automation Blog Pro"
```

### Step 2: Install Plugin
```bash
# Copy plugin to WordPress
cp -r wordpress-plugin /path/to/wp-content/plugins/automation-blog-system

# Activate in WordPress admin:
# Dashboard → Plugins → Activate "Automation Blog System"
```

### Step 3: Configure Plugin
1. Go to WordPress admin
2. Click **Automation Blog** → **Settings**
3. Fill in your OpenAI API key
4. Save settings

---

## Phase 2: Google Sheets Setup (10 minutes)

### Step 1: Create Blog Request Sheet
1. Go to https://sheets.google.com
2. Create new sheet
3. Add columns:
   ```
   A: Topic | B: Description | C: Category | D: Status | E: Reference URL
   ```

### Step 2: Set Up Google Sheets API
1. Go to https://console.cloud.google.com
2. Create new project
3. Enable **Google Sheets API**
4. Create **Service Account** credentials
5. Download JSON key
6. Share your sheet with service account email

---

## Phase 3: n8n Workflow Setup (15 minutes)

### Step 1: Launch n8n

**Option A - Cloud (Easiest)**
```
1. Go to https://app.n8n.cloud
2. Sign up and create account
3. Skip to Step 2
```

**Option B - Docker (Recommended)**
```bash
docker run -it --rm \
  -p 5678:5678 \
  n8nio/n8n:latest
```

### Step 2: Import Workflow
1. Open n8n dashboard (http://localhost:5678)
2. Click **Create new workflow**
3. Click **⋮** (menu) → **Import from file**
4. Select `n8n-workflows/blog-automation-workflow.json`

### Step 3: Add Credentials
1. **OpenAI**: Paste your API key
2. **Google Sheets**: Upload JSON key file or use OAuth
3. **WordPress**: Enter your site URL + admin credentials

### Step 4: Test Workflow
1. Add test row to Google Sheet with Status = "pending"
2. Click **Execute workflow** in n8n
3. Check WordPress for new draft
4. Verify Google Sheet updated

---

## Phase 4: Start Using! (5 minutes)

### Create Your First Automated Post

1. **Open Google Sheet**
   ```
   Topic: "10 Ways to Improve Productivity"
   Description: "Best practices for work efficiency"
   Category: 1
   Status: pending
   ```

2. **n8n Processes It**
   - Reads your topic
   - Generates 1500-2000 word article
   - Creates 3 AI images
   - Posts as draft to WordPress

3. **Review in WordPress**
   - Go to WordPress admin
   - Draft → Review content
   - Edit if needed
   - Click **Publish**

4. **Post Goes Live**
   - Appears on blog homepage
   - Google Sheet status → "published"
   - Slack notification sent

---

## File Structure

```
automation-blog/
├── README.md                          ← Full documentation
├── docs/
│   ├── N8N_SETUP.md                  ← n8n detailed guide
│   ├── GOOGLE_SHEETS_SETUP.md        ← Sheets detailed guide
│   └── THEME_DOCUMENTATION.md        ← Theme customization
├── config/
│   └── .env.example                  ← Copy to .env
├── wordpress-theme/
│   ├── style.css                     ← Theme styling
│   ├── functions.php                 ← Theme functions
│   ├── index.php                     ← Home page template
│   └── single.php                    ← Post page template
├── wordpress-plugin/
│   ├── automation-blog-system.php    ← Main plugin file
│   └── includes/                     ← Plugin modules
└── n8n-workflows/
    └── blog-automation-workflow.json ← n8n workflow
```

---

## Common Issues & Quick Fixes

### n8n Can't Connect to WordPress
```
❌ Error: "WordPress authentication failed"
✅ Fix: 
   1. Check WordPress user exists
   2. Verify user is Editor or Admin
   3. Ensure WordPress REST API enabled
   4. Test: curl https://yoursite.com/wp-json/wp/v2/posts
```

### Google Sheets Not Syncing
```
❌ Error: "Sheet not found"
✅ Fix:
   1. Copy correct Sheet ID from URL
   2. Verify service account has access
   3. Check sheet was shared with service account email
   4. Reload n8n credentials
```

### ChatGPT Not Generating Content
```
❌ Error: "Invalid API key"
✅ Fix:
   1. Check key at https://platform.openai.com/api-keys
   2. Verify key hasn't expired
   3. Check OpenAI account has credits
   4. Copy-paste key exactly (no spaces)
```

---

## Testing Checklist

- [ ] Theme activates and displays properly
- [ ] Plugin activates without errors
- [ ] Plugin Settings page accessible
- [ ] n8n workflow imports successfully
- [ ] All n8n credentials configured
- [ ] Test row in Google Sheet processed
- [ ] Draft post created in WordPress
- [ ] Images downloaded successfully
- [ ] Post publishes without errors
- [ ] Post visible on homepage

---

## Next Steps

1. **Customize Content**
   - Edit ChatGPT prompt in n8n
   - Change image count (1-4 per post)
   - Adjust content length

2. **Add Notifications**
   - Configure Slack alerts
   - Setup email notifications
   - Create daily summaries

3. **Scale Up**
   - Create multiple workflows
   - Set up automatic scheduling
   - Add quality filters

4. **Optimize Performance**
   - Use gpt-3.5-turbo (cheaper)
   - Add caching
   - Batch process multiple posts

---

## Support Resources

- **Full README**: See `README.md`
- **n8n Guide**: See `docs/N8N_SETUP.md`
- **Google Sheets Guide**: See `docs/GOOGLE_SHEETS_SETUP.md`
- **Theme Guide**: See `docs/THEME_DOCUMENTATION.md`

---

## Quick Command Reference

```bash
# Check WordPress installation
wp --version
wp core verify-checksums

# List available WordPress users
wp user list

# Activate theme
wp theme activate automation-blog-pro

# Activate plugin
wp plugin activate automation-blog-system

# Create test post
wp post create --post_type=post --post_title="Test" --post_status=draft

# List posts
wp post list --posts_per_page=5
```

---

## Success! 🎉

You now have a fully automated blog system that:
- ✅ Reads blog topics from Google Sheets
- ✅ Generates content with ChatGPT
- ✅ Creates professional images
- ✅ Drafts posts in WordPress
- ✅ Publishes with one click
- ✅ Displays on beautiful responsive theme

**What's next?**
1. Start adding blog topics to Google Sheet
2. Let n8n work its magic
3. Review & publish drafts
4. Scale your content production!

---

**Version**: 1.0.0  
**Last Updated**: December 2024  
**Status**: Ready to Launch 🚀

For detailed instructions, see the main [README.md](../README.md)

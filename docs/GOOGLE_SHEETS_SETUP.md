# Google Sheets Setup Guide

## Creating Your Blog Request Sheet

### Step 1: Create New Google Sheet

1. Go to https://sheets.google.com
2. Click **+ Blank** to create new sheet
3. Name it: "Blog Automation Requests"
4. Right-click tab → **Rename** to organize

### Step 2: Set Up Column Headers

Create columns for:

| Column | Header | Type | Notes |
|--------|--------|------|-------|
| A | Topic | Text | **Required** - Blog post topic |
| B | Description | Text | Brief description or reference |
| C | Category | Number | WordPress category ID |
| D | Status | Text | Options: pending, draft, published |
| E | Reference URL | URL | Optional - source article URL |
| F | Keywords | Text | Comma-separated keywords for SEO |
| G | Post ID | Number | Auto-filled by automation |
| H | Generated Date | Date | Auto-filled when created |

### Step 3: Add Sample Data

```
Row 2: 
- Topic: "10 AI Marketing Tools in 2024"
- Description: "Best AI-powered marketing tools"
- Category: 1
- Status: pending
- Reference URL: (leave blank or add URL)
- Keywords: "AI, marketing, tools, automation"
```

### Step 4: Set Up Data Validation

For Category column (C):
1. Select column C
2. Data → **Validation**
3. Criteria: **List of items**
4. Items: `1, 2, 3, 4, 5` (your category IDs)
5. Click **Done**

For Status column (D):
1. Select column D
2. Data → **Validation**
3. Criteria: **List of items**
4. Items: `pending, draft, published`
5. Click **Done**

## Google Sheets API Setup

### Step 1: Create Google Cloud Project

1. Go to https://console.cloud.google.com
2. Click **Create Project**
3. Name: "Automation Blog"
4. Click **Create**
5. Wait for project to initialize

### Step 2: Enable Google Sheets API

1. Search for **"Google Sheets API"**
2. Click on result
3. Click **Enable**
4. Wait for enablement

### Step 3: Create Service Account

1. Go to **APIs & Services** → **Credentials**
2. Click **Create Credentials** → **Service Account**
3. Fill in:
   - Service account name: `automation-blog`
   - Service account ID: auto-generated
   - Description: "n8n workflow automation"
4. Click **Create and Continue**
5. Grant role: **Editor** (skip this step if not needed)
6. Click **Continue**
7. Click **Done**

### Step 4: Create Service Account Key

1. Click on newly created service account
2. Go to **Keys** tab
3. Click **Add Key** → **Create new key**
4. Choose **JSON**
5. Click **Create**
6. **Save the JSON file** - you'll need it for n8n

**Important**: Keep this JSON file secure! It has permissions to modify your sheets.

### Step 5: Share Google Sheet with Service Account

1. Open your Blog Automation sheet
2. Click **Share** button
3. Copy the service account email from JSON file
   - Format: `automation-blog@PROJECT-ID.iam.gserviceaccount.com`
4. Paste email in share dialog
5. Give **Editor** permission
6. Uncheck "Notify people"
7. Click **Share**

### Step 6: Get Your Sheet ID

Your Sheet ID is in the URL:
```
https://docs.google.com/spreadsheets/d/{SHEET-ID-HERE}/edit#gid=0
                                        ^^^^^^^^^^^^^^^^
```

Copy the SHEET ID for configuration.

## Setting Up n8n Integration

### Option 1: OAuth2 (Easier - Manual)

1. In n8n, create new workflow
2. Add **Google Sheets** trigger node
3. Click **Create New** next to credential
4. Select **OAuth2** as auth type
5. Click **Sign in with Google**
6. Authorize n8n
7. Automatically selects sheet

**Advantage**: No key management needed
**Disadvantage**: Requires manual authorization

### Option 2: Service Account (Automated)

1. In n8n credential, select **Service Account** auth
2. Paste entire JSON key file content
3. n8n auto-fills all fields
4. Test connection
5. Configure sheet range

**Advantage**: Fully automated, no human intervention
**Disadvantage**: Need to store and manage JSON key

## Connecting to WordPress

### Google Sheets to WordPress Mapping

In n8n workflow, map sheet columns to WordPress:

```javascript
{
  "title": "{{$node['Google Sheets'].json.Topic}}",
  "content": "{{$node['ChatGPT'].json.content}}",
  "excerpt": "{{$node['Google Sheets'].json.Description}}",
  "categories": [{{$node['Google Sheets'].json.Category}}],
  "meta": {
    "keywords": "{{$node['Google Sheets'].json.Keywords}}",
    "reference_url": "{{$node['Google Sheets'].json.Reference URL}}"
  }
}
```

## Automating Sheet Updates

### Auto-Update Post ID Column

After WordPress post created:

1. Add **Google Sheets** update node
2. Configure:
   - Spreadsheet: Your blog sheet
   - Range: G2:G (Post ID column)
   - Column: Post ID
   - Row: Match row from trigger
   - Value: `{{$node['WordPress'].json.id}}`

### Auto-Update Status

After draft created:

```javascript
{
  "range": "D2:D", // Status column
  "values": [["draft"]]
}
```

## Organizing Multiple Projects

### Create Separate Sheets

For different blog categories:

1. Create sheets:
   - "Tech Blog Requests"
   - "Business Blog Requests"
   - "Design Blog Requests"

2. Create separate n8n workflows for each

3. Use workflow routing:
   ```
   IF status = pending → Route to correct blog
   THEN Generate content for that topic
   ```

## Sheet Management Best Practices

### Archive Old Requests

1. Create **Archive** sheet
2. Move completed rows (status=published) to archive
3. Keep active sheet focused on pending items

### Add Helper Columns

**Word Count Formula**:
```
=LEN(TRIM(SUBSTITUTE(I2," ",)))/5
```

**Status Color Coding**:
1. Select Status column
2. Format → **Conditional formatting**
3. Format text green if "published"
4. Format text yellow if "draft"
5. Format text red if "pending"

### Sheet Backups

Enable version history:
1. Click **File** → **Version history** → **See all versions**
2. Google automatically keeps version history
3. Rollback if needed

## Advanced Features

### Google Forms Integration

Create form for blog requests:

1. Create new Google Form
2. Add fields:
   - Topic (short text)
   - Description (paragraph)
   - Category (dropdown)
   - Reference URL (URL)

3. Set form response destination → Your blog sheet
4. Share form with team
5. Responses auto-populate sheet

**Form Share Link**:
```
https://forms.gle/FORM_ID_HERE
```

### Real-Time Collaboration

1. Share sheet with team members
2. Enable comment notifications
3. Team can discuss topics in cells
4. All changes sync instantly

### Filter Views

Create filtered views for different roles:

**Editor View**:
- Show only "draft" and "pending" status
- Hide internal comments
- Share with editors

**Manager View**:
- Show all statuses with timestamps
- Show author assignments
- Show completion metrics

To create:
1. Click **Filter icon** on toolbar
2. Create new filter view
3. Add filters for role
4. Save as named view
5. Share filtered view link

## Troubleshooting

### Sheet Won't Sync

**Problem**: n8n shows "Sheet not found"

**Solutions**:
1. Verify Sheet ID is correct
2. Verify service account has access
3. Re-share sheet with service account email
4. Check if service account email appears in "Shared with"

### Credentials Keep Expiring

**Problem**: OAuth2 credentials stop working

**Solutions**:
1. Use Service Account instead
2. Or: Click credential → **Refresh** in n8n
3. Re-authenticate with Google

### Wrong Data Mapping

**Problem**: Content goes to wrong WordPress fields

**Solutions**:
1. Verify column headers match exactly
2. Check row numbers start at 2 (headers = row 1)
3. Use `{{$node['trigger'].json['Column Name']}}` syntax
4. Test with dummy row first

### Performance Issues

**Problem**: Workflow runs slow with many rows

**Solutions**:
1. Filter sheet: Only read "pending" status rows
2. Archive completed rows monthly
3. Delete test rows
4. Split into separate sheets by category

## Security Best Practices

### Protect Sensitive Data

1. Don't share raw service account JSON
2. Use environment variables in n8n
3. Restrict sheet access to team only
4. Remove personal data from reference URLs

### Monitor Access

1. Check sheet sharing:
   - Remove inactive users
   - Change access levels as needed
2. Review Google Cloud activity:
   - Go to Cloud Console
   - Check service account usage

### Backup Sheet

1. Monthly: File → **Download as** → CSV
2. Store backup securely
3. Keep version history enabled

---

**Last Updated**: December 2024
**Version**: 1.0.0

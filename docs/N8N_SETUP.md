# n8n Workflow Setup Guide

## Overview

This guide explains how to set up and configure the n8n automation workflow for the Automation Blog System.

## Installation Methods

### Method 1: n8n Cloud (Easiest)

1. Sign up at https://app.n8n.cloud
2. No installation required
3. Access from anywhere
4. Limited to 3 workflows on free tier

**Pros:**
- No server management
- Automatic updates
- Instant setup

**Cons:**
- Limited free tier
- External dependency

### Method 2: Self-Hosted Docker (Recommended)

```bash
# Create data directory
mkdir -p ~/n8n/data

# Run n8n container
docker run -it --rm \
  --name n8n \
  -p 5678:5678 \
  -e N8N_BASIC_AUTH_ACTIVE=true \
  -e N8N_BASIC_AUTH_USER=admin \
  -e N8N_BASIC_AUTH_PASSWORD=your_password \
  -v ~/.n8n:/home/node/.n8n \
  n8nio/n8n:latest

# Access at http://localhost:5678
```

### Method 3: Linux Installation

```bash
# Install Node.js
curl -sL https://deb.nodesource.com/setup_16.x | sudo -E bash -
sudo apt-get install -y nodejs

# Install n8n globally
sudo npm install -g n8n

# Run n8n
n8n
```

## Importing the Workflow

1. Open n8n dashboard
2. Click **Create new workflow** or **+ New**
3. Click the **⋮** (menu) icon
4. Select **Import from file**
5. Choose `n8n-workflows/blog-automation-workflow.json`
6. Click **Import**

## Configuring Credentials

### OpenAI API

1. In the workflow, click on **ChatGPT - Generate Content** node
2. Click **Create New** next to OpenAI credential
3. Enter:
   - **API Key**: Your OpenAI API key (from https://platform.openai.com/api-keys)
   - **Org ID** (optional): Your OpenAI organization ID
4. Click **Create**
5. Repeat for **ChatGPT - Generate Images** node

### Google Sheets

1. Click on **Google Sheets Trigger** node
2. Click **Create New** next to Google Sheets credential
3. Select authentication method:
   - **OAuth2**: Recommended for connected sheets
   - **Service Account**: For programmatic access

**For OAuth2:**
1. Click **Sign in with Google**
2. Authorize n8n access
3. Select your spreadsheet
4. Configure range (e.g., `Sheet1!A1:H100`)

**For Service Account:**
1. Create service account in Google Cloud Console
2. Download JSON key file
3. Upload in n8n credential setup
4. Share spreadsheet with service account email

### WordPress

1. Click on **WordPress - Create Draft Post** node
2. Create new WordPress credential:
   - **Site URL**: Your WordPress domain
   - **Username**: WordPress user with Editor+ role
   - **Password**: User password
3. Or use WordPress OAuth if configured

### Slack (Optional)

1. Click on **Success Notification** node
2. Create new Slack credential:
   - Go to https://api.slack.com/messaging/webhooks
   - Create incoming webhook
   - Paste URL in n8n

## Workflow Components Explained

### 1. Google Sheets Trigger
- **Type**: Trigger node
- **Function**: Monitors Google Sheet for changes
- **Configuration**:
  - Sheet: Select your blog requests spreadsheet
  - Trigger On: "update" (when cells change)
  - Range: A1:H100 (adjust as needed)
- **Output**: Sheet row data as JSON

### 2. Filter - Only Pending Posts
- **Type**: IF node
- **Function**: Processes only rows with status = "pending"
- **Logic**: Checks `json.status` equals "pending"
- **If true**: Continue to content generation
- **If false**: Stop (ignore other statuses)

### 3. ChatGPT - Generate Content
- **Type**: OpenAI node
- **Function**: Writes blog post content
- **Configuration**:
  - Model: gpt-4 (or gpt-3.5-turbo for cheaper)
  - Temperature: 0.7 (balance creativity/consistency)
  - Max Tokens: 2000 (word count limit)
- **Prompt**: Customizable via `messages` array
- **Output**: Generated blog post text

### 4. ChatGPT - Generate Images
- **Type**: OpenAI node
- **Function**: Creates 3 relevant images
- **Configuration**:
  - Resource: "image"
  - Size: 1024x768 (adjust as needed)
  - Count: 3 (number of images)
- **Prompt**: Uses topic from sheet
- **Output**: Image URLs

### 5. WordPress - Create Draft Post
- **Type**: HTTP Request node
- **Function**: Creates draft post in WordPress
- **Method**: POST
- **Endpoint**: `wp-json/wp/v2/posts`
- **Body**: Combines content + images + metadata
- **Response**: Post ID and details

### 6. Google Sheets - Update Status
- **Type**: Google Sheets node
- **Function**: Updates sheet after post created
- **Updates**: 
  - Status → "draft"
  - Post ID → WordPress post ID
  - Generated Date → Current timestamp

### 7. Success Notification
- **Type**: Slack node (or other)
- **Function**: Notifies team of successful creation
- **Message**: Includes post title, ID, and link

## Testing the Workflow

### Manual Test

1. Click **Test workflow** button
2. Add test row to Google Sheet with:
   ```
   Topic: "10 Tips for Productivity"
   Description: "Best practices for staying productive"
   Category: 1 (category ID)
   Status: "pending"
   ```
3. Trigger should activate
4. Check WordPress for new draft
5. Verify Google Sheet updated

### Debug Mode

To see detailed execution:

1. Click **Execute workflow** (run icon)
2. Check each node's output
3. Expand node results to see data
4. Look for red error indicators
5. Click **Logs** tab for full details

## Advanced Customization

### Modify Content Generation Prompt

Edit the ChatGPT node message:

```javascript
{
  "role": "system",
  "content": "You are a professional tech blogger..."
},
{
  "role": "user",
  "content": `Write a blog post about: {{$node['Google Sheets Trigger'].json.topic}}
  
  Requirements:
  - Length: 1500-2000 words
  - Include: Introduction, 3 sections, conclusion
  - Style: Professional and engaging
  - Include key points from: {{$node['Google Sheets Trigger'].json.description}}
  - Keywords: {{$node['Google Sheets Trigger'].json.keywords}}`
}
```

### Add Email Notifications

1. Add new **Email** node after success notification
2. Configure SMTP settings
3. Map fields:
   - To: `{{$node['Variables'].json.notification_email}}`
   - Subject: `New draft: {{$node['Google Sheets Trigger'].json.title}}`
   - Body: Include post details

### Add Post Categories

Enhance **WordPress - Create Draft Post**:

```json
"categories": [{{$node['Google Sheets Trigger'].json.category_id}}],
"tags": "{{$node['Google Sheets Trigger'].json.keywords}}"
```

### Add Schedule Trigger

Create scheduled execution:

1. Remove Google Sheets Trigger
2. Add **Schedule** trigger (daily/weekly)
3. Set time and timezone
4. Add **Google Sheets** node to read pending posts
5. Continue with rest of workflow

## Error Handling

### Add Error Handling Node

1. Click node → **Output** tab
2. Add conditional logic:
   ```
   If error → Send Slack error message
   If success → Continue
   ```

### Common Errors

**Error**: "Invalid API Key"
- Solution: Verify API key in credentials
- Check API usage limits in OpenAI dashboard

**Error**: "Sheet not found"
- Solution: Verify sheet ID matches
- Ensure n8n service account has access

**Error**: "WordPress authentication failed"
- Solution: Check username/password
- Verify user has Editor+ role

**Error**: "Image download failed"
- Solution: Check image URL is public
- Verify WordPress uploads folder writable

## Monitoring

### Enable Workflow Logging

1. Click **Settings** (gear icon)
2. Enable **Save Execution Data**
3. Set retention period
4. Monitor in **Execution History** tab

### Set Up Alerts

1. Add **Email** node for errors
2. Configure to send on failure
3. Include error details in message

### Performance Optimization

- Use cheaper models (gpt-3.5-turbo) for cost savings
- Reduce image generation to 1 per post if needed
- Add caching to avoid duplicate requests
- Schedule during off-peak hours

## Backup & Export

### Export Workflow

1. Click **⋮** menu
2. Select **Download workflow**
3. Save JSON file for backup

### Export Credentials

In n8n settings:
1. Go to Credentials
2. Export as encrypted JSON
3. Store securely

## Support

For detailed n8n documentation:
- Official Docs: https://docs.n8n.io
- Community: https://community.n8n.io
- GitHub Issues: https://github.com/n8n-io/n8n/issues

---

**Last Updated**: December 2024
**Version**: 1.0.0

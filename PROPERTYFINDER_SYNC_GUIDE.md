# PropertyFinder & Bayut Lead Sync Integration

This integration syncs leads from PropertyFinder API and receives leads from Bayut webhook to your CRM system automatically.

## 📋 Overview

The system:

- Fetches leads from PropertyFinder's Atlas API
- Receives leads from Bayut's WhatsApp webhook
- Stores them in your local `tblleads` table with proper mapping
- Auto-assigns leads to staff based on email matching
- Determines source (Bayut/Dubizzle) from webhook URLs

## 🗂️ Files Created/Modified

### New Files

1. **Migration**: `application/migrations/304_version_304.php`

   - Creates `tblpropertyfinder_tokens` table for storing access tokens
   - Adds `prope_api_last_created_at_1` and `prope_api_last_created_at_2` options for tracking sync progress per API key

2. **Service**: `application/services/PropertyFinderAPI.php`

   - Handles API authentication
   - Manages access token lifecycle (auto-refresh when expired)
   - Provides methods for fetching leads and users by publicProfileId
   - Helper methods for status/source/tag creation

3. **Controller**: `application/controllers/LeadSync.php`

   - Main PropertyFinder sync controller
   - Maps PropertyFinder data to CRM lead structure
   - Fetches user from API using publicProfileId and assigns lead to matching staff
   - Handles duplicate checking with proper table prefixes
   - Can be run via CLI: `php index.php leadSync`

4. **Controller**: `application/controllers/BayutWebhook.php`
   - Receives Bayut WhatsApp lead webhooks
   - Validates signature using MD5 hash
   - Determines source (Bayut/Dubizzle) by checking agent.url and listing.url
   - Maps enquirer data to CRM lead fields
   - Assigns to agent by email or defaults to admin

### Modified Files

1. **Settings View**: `application/views/admin/settings/includes/leads.php`

   - PropertyFinder API Configuration: 4 fields (2 keys + 2 secrets)
   - Bayut API Configuration: 2 secret fields only

2. **Lead Forms**:

   - `application/views/admin/leads/profile.php` - Only phone and source are required
   - `application/views/admin/db_leads/db_lead.php` - Only phone and source are required
   - `application/views/admin/contact_cards/profile.php` - Only phone and source are required

3. **Config**: `application/config/app-config.php`
   - Added CSRF whitelist for `/bayutwebhook` endpoint

## 🔧 Setup Instructions

### Step 1: Run Database Migration

Navigate to: **Setup → Database → Migrations**

Or run via CLI:

```bash
php index.php migrate
```

This creates the `tblpropertyfinder_tokens` table and adds required options.

### Step 2: Create Lead Sources

Create three sources in `tblleads_sources`:

```sql
INSERT INTO tblleads_sources (name) VALUES
('Property Finder'),
('Bayut'),
('Dubizzle');
```

### Step 3: Configure API Keys and Secrets

1. Go to **Setup → Settings → Leads Tab**
2. Configure credentials:
   - **PropertyFinder API Configuration**: API Key 1 & 2 with their secrets
   - **Bayut API Configuration**: API Secret 1 & 2 (no keys needed)
3. Enter your credentials from respective platforms

**Manual Database Setup** (if needed):

```sql
INSERT INTO tbloptions (name, value, autoload) VALUES
('prope_api_key_1', 'YOUR_API_KEY_1', 0),
('prope_api_secret_1', 'YOUR_API_SECRET_1', 0),
('prope_api_key_2', 'YOUR_API_KEY_2', 0),
('prope_api_secret_2', 'YOUR_API_SECRET_2', 0),
('bayut_api_secret_1', 'YOUR_BAYUT_SECRET', 0),
('bayut_api_secret_2', '', 0),
('lead_unique_validation', '["email","phonenumber"]', 0);
```

### Step 4: Set Duplicate Validation Rules

The system checks for duplicates based on the `lead_unique_validation` option.

Default setting (in `tbloptions`):

```sql
UPDATE tbloptions
SET value = '["email","phonenumber"]'
WHERE name = 'lead_unique_validation';
```

Valid options: `["email"]`, `["phonenumber"]`, or `["email","phonenumber"]`

## 🚀 Running PropertyFinder Sync

### Method 1: Via CLI (Recommended for Cron Jobs)

```bash
cd /path/to/emirates-crm
php index.php leadSync
```

Output example:

```
=== PropertyFinder Lead Sync Started at 2026-01-15 22:25:51 ===

Processing: prope_api_key_1
  Access token retrieved successfully
  Fetching leads with params: {"page":1,"perPage":50,...}
  Fetched 4 leads
  Inserted: 0, Skipped (duplicates): 4

Processing: prope_api_key_2
  Access token retrieved successfully
  Fetching leads with params: {"page":1,"perPage":50,...}
  Fetched 1 leads
  Inserted: 0, Skipped (duplicates): 1

=== Summary ===
Total Synced: 0
Total Skipped: 5
Total Errors: 0
=== Sync Completed at 2026-01-15 22:25:54 ===
```

**This is the cleanest approach** - it properly bootstraps CodeIgniter and works perfectly in cron jobs.

### Method 2: Via Web Browser

Navigate to:

```
https://yoursite.com/admin/leadsync
```

You'll see real-time sync progress in plain text format.

**Note:** You must be logged in as an admin user to access this URL.

### Method 3: Test API Credentials Only

Test your API credentials without running full sync:

```bash
cd /path/to/emirates-crm
# Edit test_api_credentials.php and add your API key and secret
php test_api_credentials.php
```

This quick test verifies:

- ✅ API credentials are valid
- ✅ Can fetch access token
- ✅ Can retrieve leads from PropertyFinder

### Method 4: Cron Job Setup (Production)

### Method 4: Cron Job Setup (Production)

**Option A: Using PHP CLI (Recommended - Cleanest Approach)**

Add to your crontab to run every 15 minutes:

```bash
crontab -e
```

Add this line:

```bash
*/15 * * * * cd /path/to/emirates-crm && /usr/bin/php index.php leadSync >> /var/log/propertyfinder_sync.log 2>&1
```

**For Hostinger/cPanel:**

1. Go to **Cron Jobs** in cPanel
2. Add new cron job:
   - **Command**: `cd /home/username/public_html && /usr/bin/php index.php leadSync`
   - **Frequency**: `*/15 * * * *` (every 15 minutes)
   - **Log file**: Optional, specify a log file path

**Option B: Using wget/curl (Alternative if PHP CLI doesn't work)**

Using wget:

```bash
*/15 * * * * /usr/bin/wget -q -O - "https://yoursite.com/admin/leadsync" >> /path/to/logs/propertyfinder_sync.log 2>&1
```

Or using curl:

```bash
*/15 * * * * /usr/bin/curl -s "https://yoursite.com/admin/leadsync" >> /path/to/logs/propertyfinder_sync.log 2>&1
```

**Note:** For web-based cron (wget/curl), you'll need to set up authentication bypass for the cron job IP or use an authentication token.

## 📊 How It Works

### 1. Token Management

- Access tokens are fetched from PropertyFinder using API key + secret
- Tokens are stored in `tblpropertyfinder_tokens` with expiry time
- Automatically refreshed when expired (tokens expire in 30 minutes)

### 2. Lead Fetching Logic

**First Run:**

- Fetches latest 10 leads only (to avoid overwhelming the system)
- Stores the latest `createdAt` timestamp

**Subsequent Runs:**

- Fetches all leads created since last sync using `createdAtFrom` parameter
- Updates the timestamp after successful sync
- Maximum 50 leads per page (API limit)

### 3. Data Mapping

**PropertyFinder Leads:**

| PropertyFinder Field                             | CRM Field     | Notes                                                        |
| ------------------------------------------------ | ------------- | ------------------------------------------------------------ |
| `sender.name`                                    | `name`        | Lead's name                                                  |
| `sender.contacts[type=email]`                    | `email`       | First email contact                                          |
| `sender.contacts[type=phone]`                    | `phonenumber` | First phone contact (+ stripped)                             |
| `createdAt`                                      | `dateadded`   | Converted to Y-m-d H:i:s format                              |
| `status`                                         | `status`      | Mapped to `tblleads_status` (created if doesn't exist)       |
| `publicProfile.id`                               | `assigned`    | Fetches user from API, looks up staff by email, assigns lead |
| Fixed value                                      | `source`      | Always set to "Property Finder" from `tblleads_sources`      |
| `id`, `entityType`, `channel`, `listing.*`, etc. | `description` | Combined into comma-separated description                    |
| `tags[]`                                         | Tags          | Associated with lead via `tbltags` + `tbltaggables`          |

**Bayut Webhook Leads:**

| Bayut Field                            | CRM Field     | Notes                                                             |
| -------------------------------------- | ------------- | ----------------------------------------------------------------- |
| `enquirer.name`                        | `name`        | Lead's name                                                       |
| `enquirer.email`                       | `email`       | Email address (if present)                                        |
| `enquirer.phone_number`                | `phonenumber` | Phone number (+ stripped)                                         |
| `received_at`                          | `dateadded`   | Converted to Y-m-d H:i:s format                                   |
| `agent.url` or `listing.url`           | `source`      | Determined by URL keyword: "bayut" → Bayut, "dubizzle" → Dubizzle |
| `agent.email`                          | `assigned`    | Looks up staff by agent email, defaults to admin if not found     |
| `id`, `listing.*`, `message`, `intent` | `description` | Combined into comma-separated description                         |

### 4. Lead Assignment Logic

**PropertyFinder:**

1. Extract `publicProfile.id` from lead data
2. Call `/v1/users?publicProfileId={id}` API endpoint
3. Get user's email from response
4. Look up staff in `tblstaff` by email (must be active)
5. If found → assign lead to that staff
6. If not found → assign to first active admin

**Bayut:**

1. Extract `agent.email` from webhook payload
2. Look up staff in `tblstaff` by email (must be active)
3. If found → assign lead to that staff
4. If not found → assign to first active admin

### 5. Status Mapping

| PropertyFinder Status | CRM Status |
| --------------------- | ---------- |
| `sent`                | Sent       |
| `delivered`           | Delivered  |
| `read`                | Read       |
| `replied`             | Replied    |

**Bayut:** Uses default lead status from settings

### 6. Source Determination

**PropertyFinder:** Always uses "Property Finder" source (fixed value)

**Bayut/Dubizzle:** Determined by checking URLs:

- If `agent.url` or `listing.url` contains "bayut" → Source: Bayut
- If `agent.url` or `listing.url` contains "dubizzle" → Source: Dubizzle
- Default if no keyword found → Source: Bayut

### 7. Duplicate Prevention

Before inserting, the system checks for existing leads based on `lead_unique_validation`:

- If `["email"]`: Checks for duplicate email
- If `["phonenumber"]`: Checks for duplicate phone
- If `["email","phonenumber"]`: Checks for duplicate email OR phone
- Duplicates are skipped and counted

## 🗄️ Database Structure

### New Table: `tblpropertyfinder_tokens`

```sql
CREATE TABLE `tblpropertyfinder_tokens` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `api_key_option` VARCHAR(100) NOT NULL,
  `access_token` TEXT NOT NULL,
  `token_type` VARCHAR(50) DEFAULT 'Bearer',
  `expires_in` INT(11) NOT NULL,
  `created_at` DATETIME NOT NULL,
  `expires_at` DATETIME NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `api_key_option` (`api_key_option`)
);
```

### New Options

| Option Name                   | Purpose                                     |
| ----------------------------- | ------------------------------------------- |
| `prope_api_last_created_at_1` | Tracks last synced lead timestamp for key 1 |
| `prope_api_last_created_at_2` | Tracks last synced lead timestamp for key 2 |
| `prope_api_key_1`             | PropertyFinder API Key 1                    |
| `prope_api_secret_1`          | PropertyFinder API Secret 1                 |
| `prope_api_key_2`             | PropertyFinder API Key 2                    |
| `prope_api_secret_2`          | PropertyFinder API Secret 2                 |
| `bayut_api_secret_1`          | Bayut Webhook Secret Key 1                  |
| `bayut_api_secret_2`          | Bayut Webhook Secret Key 2                  |

## 🎣 Bayut Webhook Setup

### Configure Webhook URL

Provide this URL to Bayut for webhook integration:

```
https://yourdomain.com/bayutwebhook
```

### Signature Validation

The webhook validates incoming requests using MD5 signature:

```php
$expectedSignature = md5($secretKey . $requestBody, false);
```

The signature is sent in the `X-Bayut-Signature` header.

### Test Webhook

Use the test script to verify webhook integration:

```bash
# Edit test_bayut_webhook.php and set your secret key
php test_bayut_webhook.php
```

Expected output:

```
=== Bayut Webhook Test ===

Testing with:
  Endpoint: http://localhost:8000/bayutwebhook
  Secret Key: 133351e408...
  Signature: d0820654764c0d7229dbfa0968e1d5e3

Sending webhook request...
HTTP Status: 200
✅ SUCCESS!

Response:
{
    "success": true,
    "lead_id": 123,
    "bayut_id": "1291df0-afca-453e-a9b7-20cdfbb9f074",
    "message": "Lead created successfully"
}
```

## 📝 Form Validation Changes

### Required Fields

Only two fields are now required on all lead forms:

- **Phone Number** (phonenumber) - Required
- **Source** (source) - Required

All other fields are optional, including:

- Name, Email, Company, Address, etc.

**Files Updated:**

- `application/views/admin/leads/profile.php`
- `application/views/admin/db_leads/db_lead.php`
- `application/views/admin/contact_cards/profile.php`

## 🔍 Monitoring & Logs

### Activity Log

All sync operations are logged in the CRM activity log:

```
PropertyFinder Lead Sync: Synced=17, Skipped=3, Errors=0
```

### Error Logs

Check `application/logs/` for detailed error messages.

### View Synced Leads

Go to **Leads** section in your CRM to see newly synced leads.

## 🐛 Troubleshooting

### Issue: "Could not get access token"

**Solution:**

1. Check API key format in settings
2. Verify credentials with PropertyFinder
3. Check `tblpropertyfinder_tokens` table for error details

### Issue: "Failed to fetch leads from API"

**Solution:**

1. Check internet connectivity
2. Verify API endpoint is accessible: `https://atlas.propertyfinder.com`
3. Check if access token is valid

### Issue: Leads not syncing

**Solution:**

1. Check separate timestamp options for each key:
   ```sql
   SELECT * FROM tbloptions WHERE name LIKE 'prope_api_last_created_at%';
   ```
2. Manually reset them to fetch older leads:
   ```sql
   DELETE FROM tbloptions WHERE name IN ('prope_api_last_created_at_1', 'prope_api_last_created_at_2');
   ```
3. Run sync again

### Issue: Bayut webhook returning 403/419 error

**Solution:**

1. Verify `/bayutwebhook` is in CSRF whitelist in `application/config/app-config.php`
2. Check that `bayut_api_secret_1` is configured in database
3. Verify signature calculation matches: `md5($secret . $body, false)`

### Issue: "Ambiguous column 'id'" error

**Solution:**

This has been fixed by adding proper table prefixes to all queries. If you still encounter it:

1. Update to latest version of the code
2. Ensure all `isDuplicate()` methods use `$tableName . '.id'` format

### Issue: All leads being skipped as duplicates

**Solution:**

1. Check `lead_unique_validation` setting
2. Verify existing leads in database don't have matching email/phone
3. Temporarily adjust validation rules if needed

## 🔐 Security Notes

1. **API Keys**: Store securely in database, never commit to version control
2. **Access Tokens**: Auto-expire and refresh, stored in database
3. **Admin Access**: Web-based sync requires admin privileges
4. **CLI Access**: Ensure CLI script has proper file permissions (chmod 750)

## 📈 Performance

- **Sync Speed**: ~50 leads per request (API limit)
- **Token Lifetime**: 30 minutes (auto-refresh)
- **Recommended Frequency**: Every 15-30 minutes
- **First Run**: Fetches only 10 leads to avoid overload

## 🎯 Features Summary

### PropertyFinder Integration

- ✅ Dual API key support (2 separate accounts)
- ✅ Automatic token refresh (30-min expiry)
- ✅ Separate timestamp tracking per API key
- ✅ User assignment via publicProfileId lookup
- ✅ Fixed "Property Finder" source
- ✅ Channel info in description
- ✅ Tag assignment support
- ✅ Duplicate detection with configurable rules
- ✅ CLI execution for cron jobs
- ✅ Detailed logging with createdAt timestamps

### Bayut/Dubizzle Integration

- ✅ Webhook receiver with signature validation
- ✅ Auto source detection (Bayut vs Dubizzle from URLs)
- ✅ Agent assignment by email lookup
- ✅ WhatsApp lead capture
- ✅ Duplicate prevention
- ✅ CSRF protection bypass

### Form Improvements

- ✅ Only phone & source required
- ✅ All other fields optional
- ✅ Applied to all lead forms (leads, db_leads, contact_cards)

---

**Last Updated**: January 16, 2026  
**Version**: 2.0.0  
**Compatible with**: Emirates CRM v3.0+

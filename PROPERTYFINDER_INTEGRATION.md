# PropertyFinder & Bayut Integration

## Overview

This document outlines the implementation of PropertyFinder and Bayut portal integration for the Emirates CRM system. The integration enables automated property listing submission to both portals with DLD compliance support.

## Implementation Date

January 31, 2026

---

## Media Structure

### Database Columns Used

- `architecture_images` - JSON array of full image URLs `[large_url, medium_url, original_url, watermarked_url]`
- `thumbnail` - Single image URL for thumbnail
- `youtube_video` - YouTube video URL

### PropertyFinder API Media Format

```json
{
  "media": {
    "images": [
      {
        "large": { "height": 600, "url": "...", "width": 800 },
        "medium": { "height": 300, "url": "...", "width": 400 },
        "original": { "height": 1200, "url": "...", "width": 1600 },
        "thumbnail": { "height": 150, "url": "...", "width": 200 },
        "watermarked": { "height": 600, "url": "...", "width": 800 }
      }
    ],
    "videos": {
      "default": "youtube_url",
      "view360": null
    }
  }
}
```

### Mapping Logic

- `architecture_images[0]` → `large`
- `architecture_images[1]` → `medium`
- `architecture_images[2]` → `original`
- `architecture_images[3]` → `watermarked`
- `thumbnail` → `thumbnail`
- `youtube_video` → `videos.default`

**Note**: URLs in database are already complete - no `base_url()` wrapper needed.

---

## Database Changes

### Migration: `312_version_312.php`

Added 7 new fields to the `properties` table:

| Field Name                  | Type         | Description                                             |
| --------------------------- | ------------ | ------------------------------------------------------- |
| `category`                  | VARCHAR(100) | Property category (residential/commercial)              |
| `listing_type`              | VARCHAR(100) | Off-plan or Secondary (migrated from old property_type) |
| `permit_type`               | VARCHAR(255) | DLD permit type for compliance                          |
| `permit_number`             | VARCHAR(255) | DLD permit number (required for Dubai)                  |
| `license_number`            | VARCHAR(255) | Broker license number                                   |
| `propertyfinder_listing_id` | VARCHAR(255) | Tracks published PropertyFinder listing ID              |
| `bayut_listing_id`          | VARCHAR(255) | Tracks published Bayut listing ID                       |

### Data Migration

- Existing `property_type` values (Off-plan/Secondary) automatically migrated to `listing_type`
- All existing properties set to default `property_type` of 'apartment'
- New property types now reflect actual property classifications (apartment, villa, office-space, etc.)

---

## New Property Type System

### Categories

- **Residential**: Apartment, Villa, Townhouse, Penthouse, Duplex, etc.
- **Commercial**: Office Space, Retail, Warehouse, Showroom, etc.

### Property Types (API-compliant)

Replaced generic "Off-plan/Secondary" with PropertyFinder API standard types:

- Residential: apartment, villa, townhouse, penthouse, duplex, compound, hotel-apartment, bungalow, full-floor, half-floor, whole-building, bulk-rent-unit, bulk-sale-unit, land
- Commercial: office-space, retail, shop, showroom, warehouse, factory, labor-camp, staff-accommodation, business-center, co-working-space, villa, land, farm

---

## API Integration

### Service: `PropertyFinderAPI.php`

New methods added:

#### Listing Management

- `createListing($accessToken, $listingData)` - Create new listing
- `publishListing($accessToken, $listingId)` - Make listing live
- `unpublishListing($accessToken, $listingId)` - Deactivate listing
- `getListing($accessToken, $listingId)` - Get listing status
- **Note**: Update functionality removed - system always creates new listings

#### Location & User Lookup

- `searchLocation($accessToken, $searchQuery)` - Search PropertyFinder locations API by string, returns location ID
  - Endpoint: `/v1/locations?search={query}`
  - Returns location object with ID
- `searchUserByEmail($accessToken, $email)` - Search PropertyFinder users by email, returns user ID for assignedTo field
  - Endpoint: `/v1/users?email={email}`
  - Returns user object with ID

#### DLD Compliance Validation

- `getComplianceDetails($accessToken, $permitType, $permitNumber, $licenseNumber)` - Retrieve DLD compliance data
  - Endpoint: `/v1/compliances/{permitNumber}/{licenseNumber}?permitType={permitType}`
  - **Required for Dubai/Abu Dhabi listings** - submission will be rejected if this fails
  - Returns compliance data including:
    - `listingType` - DLD listing type (Unit, Villa, Building, Land)
    - `permitIssueDate` - Permit issue date
    - `permitExpirationDate` - Permit expiration date
    - `unitNo` - Unit number
    - `projectNumber` - Project number
    - `propertyType` - DLD property type
    - `propertySubType` - DLD property sub-type
    - `isMaster` - Master project flag
  - DLD listingType mapping to PropertyFinder types:
    - Unit → apartment/office-space
    - Villa → villa
    - Building → whole-building
    - Land → land

#### Data Mapping

- `mapPropertyToListing($property, $portal, $city, $complianceData)` - Convert CRM property to PropertyFinder API format
  - Maps offering type (sale/rent) to API price structure
  - Formats property type to API standards (kebab-case)
  - Resolves location ID via API search (REQUIRED)
  - Resolves assignedTo user ID via email lookup (optional)
  - Uses `architecture_images`, `thumbnail`, `youtube_video_link` from DB
  - Proper media structure with large/medium/original/thumbnail/watermarked
  - Uses `area` field (decimal, rounded to int) - not `size`
  - Parses amenities from JSON, extracts names, converts to kebab-case
  - Converts parking count to `hasParkingOnSite` boolean
  - Includes DLD compliance data for Dubai/Abu Dhabi listings
  - Converts bedrooms/bathrooms to string values ("studio", "1", "2", "none")
  - Adds `uaeEmirate` field from city parameter

---

## Controller Updates

### Properties Controller (`Properties.php`)

New endpoint: `publish_to_propertyfinder($id)` (renamed from `publish_to_portal`)

#### Processing Flow

1. Validates portal and city parameters
2. Retrieves property from database
3. **DLD Compliance Retrieval (Dubai/Abu Dhabi ONLY)**:
   - Checks if `permit_number` and `license_number` exist
   - **REJECTS** listing if either is missing for Dubai/Abu Dhabi
   - Calls `getComplianceDetails()` API
   - **REJECTS** listing if compliance retrieval fails
   - Stores compliance data for payload mapping
4. **Location Lookup (REQUIRED)**:
   - Calls `searchLocation()` with property's location string
   - **REJECTS** listing if location not found
5. **User Lookup (Optional)**:
   - Gets assigned agent's email from staff table
   - Calls `searchUserByEmail()` if email exists
   - Continues without user ID if lookup fails
6. **Required Field Validation**:
   - Validates 18+ required fields (see below)
   - **REJECTS** listing with specific error messages if any required field is missing
7. **Payload Preparation**:
   - Maps property data using `mapPropertyToListing()`
   - Logs complete payload with `JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE`
   - Note: Log may truncate long descriptions, but actual API call sends complete data
8. **API Submission** (currently commented out for testing):
   - Creates listing via API
   - Publishes listing immediately
   - Stores listing ID in property record
9. Returns success/error response

#### Required Fields Validation

The system validates the following fields before submission:

**Basic Required Fields:**

- `category` - Property category (residential/commercial)
- `type` - Property type (apartment, villa, etc.)
- `furnishingType` - Furnishing status (furnished, unfurnished, partly-furnished)
- `media.images` - At least one image with original URL
- `price.type` - Sale or rent
- `price.amounts` - Numeric price value
- `location` - Must resolve to valid PropertyFinder location ID
- `uaeEmirate` - City (Dubai/Abu Dhabi)
- `reference` - Unique property reference
- `title.en` - English title
- `description.en` - English description
- `size` - Property area (from `area` field)

**Conditional Required Fields:**

- `bathrooms` - Required UNLESS property type is Land or Farm
- `price.downpayment` - Required for sale listings
- **`compliance` object - REQUIRED for Dubai/Abu Dhabi listings** (permit_number, license_number, permit_type, compliance data)

**Optional But Validated:**

- `bedrooms` - Converted to string ("studio", "1", "2", etc.)
- `hasParkingOnSite` - Boolean from parking count
- `assignedTo` - User ID from agent email lookup

---

## UI Enhancements

### Property Form (`property.php`)

Added fields:

1. **Category** - Dropdown (Residential/Commercial)
2. **Property Type** - Dynamic dropdown based on category selection
3. **Listing Type** - Dropdown (Off-plan/Secondary)
4. **Portal Compliance Section**:
   - Permit Type
   - Permit Number (required for Dubai)
   - License Number

### Portal Modal (`portal_modal.php`)

Features:

- Display all property details including new fields
- Portal Compliance panel for Dubai listings
- Warning indicators for missing permit details
- AJAX-based publish button with city selection
- Real-time status updates

### Properties Table (`properties.php`)

- Property type column now displays formatted labels (e.g., "Bulk Rent Unit" instead of "bulk-rent-unit")
- Bayut and Property Finder action buttons with city dropdowns
- Separate buttons for Dubai and Abu Dhabi submissions

### PDF Export (`projectpdf.php`)

Added to info cards:

- Category
- Listing Type

---

## Import System

### Import Library (`Import_properties.php`)

Updated with:

- Guidelines for new fields
- Sample data format methods
- CSV column mappings for:
  - category
  - listing_type
  - permit_type
  - permit_number
  - license_number

---

## Language Strings (`english_lang.php`)

Added translations:

- `category` - Category
- `listing_type` - Listing Type
- `permit_type` - Permit Type
- `permit_number` - Permit Number
- `license_number` - License Number
- `portal_compliance` - Portal Compliance
- `publish_to_portal` - Publish to Portal
- `residential` - Residential
- `commercial` - Commercial

---

## API Configuration

### Environment Variables Required

Setup in CRM Settings → PropertyFinder Integration:

**Dubai (API Key 1)**

- `prope_api_key_1` - Dubai API Key
- `prope_api_secret_1` - Dubai API Secret

**Abu Dhabi (API Key 2)**

- `prope_api_key_2` - Abu Dhabi API Key
- `prope_api_secret_2` - Abu Dhabi API Secret

---

## DLD Compliance (Dubai)

### Requirements

For Dubai listings, the following are mandatory:

- Permit Number
- License Number (optional but recommended)

### Validation

The system validates Dubai-specific requirements before submission and displays warnings in the portal modal if permit details are missing.

---

## Workflow

### Publishing a Property

1. Navigate to Properties list
2. Click Bayut or Property Finder dropdown
3. Select city (Dubai/Abu Dhabi)
4. System opens portal modal showing property details
5. Verify compliance details (for Dubai/Abu Dhabi)
6. Click "Push to Portal"
7. System Processing:
   - **Validates portal and city parameters**
   - **Dubai/Abu Dhabi ONLY: Retrieves DLD compliance** (REQUIRED - rejects if fails)
   - **Looks up location ID** from PropertyFinder locations API (REQUIRED - rejects if not found)
   - **Looks up agent user ID** from PropertyFinder users API by email (optional)
   - **Validates all required fields** (18+ checks - rejects if any missing)
   - Maps property data to API format with proper media structure
   - **Logs complete payload** to activity log with JSON_UNESCAPED flags
   - **Testing Mode**: API calls commented out, returns success immediately
   - **Production Mode** (when enabled):
     - Creates new listing (always creates new, no updates)
     - Publishes listing immediately
     - Stores listing ID in property record
   - Returns success/error message with specific validation details

### Property Data Resolution Flow

1. **Location Resolution** (REQUIRED):
   - CRM `location` field (string, e.g., "Dubai Marina")
   - → API: `GET /v1/locations?search=Dubai Marina`
   - → Returns location object with ID
   - → Used in payload as `location` field

2. **Assigned Agent Resolution** (Optional):
   - CRM `assigned_agent` (staff ID)
   - → Gets email from `tblstaff` table
   - → API: `GET /v1/users?email=agent@example.com`
   - → Returns user object with ID
   - → Used in payload as `assignedTo` field
   - → Falls back to null if email not found or API fails

3. **DLD Compliance Resolution** (Dubai/Abu Dhabi REQUIRED):
   - CRM fields: `permit_type`, `permit_number`, `license_number`
   - → API: `GET /v1/compliances/{permitNumber}/{licenseNumber}?permitType={permitType}`
   - → Returns compliance object with listingType, dates, unit details
   - → Used in payload as `compliance` object
   - → **Submission REJECTED if this fails for Dubai/Abu Dhabi**

---

## Error Handling

### Validation Errors (Rejected Before API Submission)

**Missing Required Fields:**

- Returns JSON response listing all missing required fields
- Example: `{"success": false, "message": "Missing required fields: title.en, description.en, media.images.original"}`

**Dubai/Abu Dhabi Compliance Failures:**

- Missing `permit_number`: "Permit number is required for Dubai/Abu Dhabi listings"
- Missing `license_number`: "License number is required for Dubai/Abu Dhabi listings"
- Compliance API failure: "Failed to retrieve DLD compliance data"

**Location Not Found:**

- "Could not find location in PropertyFinder database"

**Invalid Property Data:**

- Missing category, type, furnishingType, price, reference, title, description
- Missing bathrooms (unless Land/Farm type)
- Missing downpayment (for sale listings)

### API Errors (After Validation Passes)

**Authentication Failures:**

- Logs error with API credentials status
- Returns error message to user

**Listing Creation Failures:**

- Logs full API error response
- Returns specific error from PropertyFinder API

**Publish Failures:**

- Listing created but not published
- Logs publish error
- Listing ID still stored (can retry publish later)

**Connection Errors:**

- Network timeouts
- CURL errors
- Logged with full details

All errors logged to activity log with:

- Error type
- Error message
- Property ID
- Portal and city
- Timestamp

---

## Activity Logging

### What Gets Logged

**Success Cases:**

- Property published to portal (with property ID, portal name, city)
- Listing ID stored in property record

**Payload Logging:**

- **Complete JSON payload** logged before submission
- Uses `JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE` flags for proper Unicode characters
- **Note**: Activity log may truncate very long descriptions in the display, but the actual API call sends the complete untruncated data

**Error Cases:**

- Authentication failures (token fetch errors)
- Location lookup failures
- Compliance retrieval failures (CURL errors only, not informational)
- Required field validation failures
- Listing creation failures
- Publish failures

### What Is NOT Logged (To Keep Logs Clean)

- Successful location lookups
- Successful user lookups
- Successful compliance retrievals (unless it fails)
- Informational messages

### Testing Mode

Currently, actual API calls are **commented out** in the controller:

- System validates all fields
- System logs complete payload
- System returns success response WITHOUT making API calls
- Useful for testing payload structure and validation logic

To enable production mode:

1. Uncomment the API call blocks in `publish_to_propertyfinder()` method
2. Test with a single property first
3. Monitor activity logs for any errors

---

## Testing Checklist

- [ ] Run migration: `php index.php migrate`
- [ ] Verify new fields in properties table
- [ ] Test property creation with new fields
- [ ] Test category-based property type filtering
- [ ] **Test Dubai listing with DLD compliance (permit_number, license_number)**
- [ ] **Test compliance validation - verify rejection if missing**
- [ ] Test Abu Dhabi listing with compliance
- [ ] **Test location lookup - verify rejection if location not found**
- [ ] **Test required field validation - verify rejection for missing fields**
- [ ] Test PropertyFinder API authentication (token retrieval)
- [ ] **Test payload logging - verify complete JSON in activity log**
- [ ] **Testing Mode: Verify success response without actual API calls**
- [ ] **Production Mode (when enabled):**
  - [ ] Test listing creation with real API
  - [ ] Test listing publish with real API
  - [ ] Verify listing ID storage
- [ ] Test CSV import with new fields
- [ ] Test PDF generation with new fields
- [ ] Verify property type labels in table view (formatted, not kebab-case)

### Validation Testing Scenarios

**Should Succeed:**

- ✅ Property with all required fields + Dubai compliance
- ✅ Property with all required fields + Abu Dhabi compliance
- ✅ Property with valid location that exists in PropertyFinder
- ✅ Land/Farm type without bathrooms field

**Should Fail (Reject):**

- ❌ Dubai property without permit_number
- ❌ Dubai property without license_number
- ❌ Property with location not found in PropertyFinder
- ❌ Property missing title.en
- ❌ Property missing description.en
- ❌ Property without images
- ❌ Sale property without downpayment
- ❌ Non-Land property without bathrooms

---

## Support & Maintenance

### Common Issues

1. **Authentication Failures**:
   - Check API keys and secrets in CRM Settings → PropertyFinder Integration
   - Verify correct API key selected for city (Dubai=Key1, Abu Dhabi=Key2)

2. **Dubai/Abu Dhabi Validation Errors**:
   - Ensure `permit_number` is filled
   - Ensure `license_number` is filled
   - Ensure `permit_type` is selected
   - Verify DLD compliance API is accessible

3. **Location Not Found**:
   - Check that location string matches PropertyFinder location names
   - Try more generic location names (e.g., "Dubai Marina" instead of "Dubai Marina Tower 1")
   - Use PropertyFinder location search to find valid location strings

4. **Required Field Validation Failures**:
   - Check activity log for specific missing fields
   - Verify all required fields are populated in property form
   - For sale properties, ensure downpayment is set
   - For non-Land properties, ensure bathrooms is set

5. **Property Type Mismatches**:
   - Use hyphenated lowercase values (e.g., 'office-space')
   - Refer to property type list in documentation

6. **Description Truncated in Logs**:
   - This is normal - activity log display may truncate long text
   - Actual API payload contains complete untruncated description
   - Check with `JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE` flags

### Testing vs Production Mode

**Current State: Testing Mode**

- API calls commented out in controller
- Validates all fields and logs payload
- Returns success without making actual API requests
- Safe for testing payload structure

**To Enable Production:**

1. Open `application/controllers/admin/Properties.php`
2. Find `publish_to_propertyfinder()` method
3. Uncomment the API call blocks (createListing, publishListing)
4. Test with a single property first
5. Monitor activity logs for errors

### Future Enhancements

- Bulk publishing support (publish multiple properties at once)
- Scheduled automatic republishing (keep listings fresh)
- Listing status synchronization (sync from PropertyFinder back to CRM)
- Advanced analytics dashboard (track listing performance)
- Multi-image optimization (automatic resizing for different formats)
- Video support (upload and manage property videos)
- Draft mode (save listings without publishing)

---

## Files Modified/Created

### Created

- `application/migrations/312_version_312.php`

### Modified

- `application/services/PropertyFinderAPI.php`
- `application/controllers/admin/Properties.php`
- `application/models/Properties_model.php`
- `application/views/admin/properties/property.php`
- `application/views/admin/properties/portal_modal.php`
- `application/views/admin/tables/properties.php`
- `application/views/themes/perfex/views/projectpdf.php`
- `application/libraries/import/Import_properties.php`
- `application/language/english/english_lang.php`

---

**End of Documentation**

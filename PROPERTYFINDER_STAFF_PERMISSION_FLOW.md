# PropertyFinder Staff Permission Flow

## Overview

Staff members can request permission to publish properties to PropertyFinder portal when they don't have access.

## Flow Diagram

```
Staff clicks disabled PropertyFinder button
    ↓
Confirmation dialog: "Request Portal Access?"
    ↓
Staff confirms request
    ↓
Request saved to database (tblproperty_portal_requests)
    ↓
Notifications sent to:
    - Admin (Staff ID 1)
    - All Team Managers of the requesting staff
    ↓
[Admin/Manager receives notification]
    ↓
Admin/Manager clicks notification
    ↓
Approval page opens showing:
    - Property details
    - Requester information
    - Portal requested
    - Date requested
    ↓
Admin/Manager chooses:
    ├─→ APPROVE
    │     ├─ Staff ID added to property_access field
    │     ├─ Request deleted from database
    │     ├─ Notification sent to requester
    │     └─ Staff can now publish
    │
    └─→ DENY
          ├─ Request deleted from database
          ├─ Notification sent to requester
          └─ Staff must request again if needed
```

## Database Schema

### tblproperties

- **property_access**: TEXT field containing comma-separated staff IDs who can publish

### tblproperty_portal_requests

- **id**: INT (Primary Key)
- **staffid**: INT (Requesting staff member)
- **property_id**: INT (Property being requested)
- **portal**: VARCHAR (property_finder or bayut)
- **dateadded**: DATETIME

## Button States

1. **Has Access**: Enabled dropdown with Dubai/Abu Dhabi options
2. **Pending Request**: Disabled button with "Request Already Sent" tooltip
3. **No Access**: Clickable button with "Request Portal Access" tooltip

## Notification Types

1. **Request Notification** (`not_portal_access_request`)
   - Sent to: Admin + Team Managers
   - Format: "%s requests portal access for %s (%s)"
   - Example: "John Smith requests portal access for Palm Villa (Property Finder)"

2. **Approval Notification** (`not_portal_access_approved`)
   - Sent to: Requesting staff member
   - Format: "Your %s access request for %s has been approved"
   - Example: "Your Property Finder access request for Palm Villa has been approved"

3. **Denial Notification** (`not_portal_access_denied`)
   - Sent to: Requesting staff member
   - Format: "Your %s access request for %s has been denied"
   - Example: "Your Property Finder access request for Palm Villa has been denied"

## Key Files

- **Controller**: `application/controllers/admin/Properties_staff.php`
- **Table View**: `application/views/admin/tables/properties_staff.php`
- **Approval Page**: `application/views/admin/properties_staff/portal_access_request.php`
- **Manage Properties**: `application/views/admin/properties_staff/manage_properties.php`
- **Migration**: `application/migrations/313_version_313.php`
- **Language**: `application/language/english/english_lang.php`

## Security

- Only admin and team managers can approve/deny requests
- Staff can only request access for properties they can view
- Duplicate requests prevented with UI feedback
- All actions logged in activity log

## Implementation Notes

- Notifications use `serialize()` for additional_data (not JSON)
- Table auto-reloads after request to update button states
- Approval page similar to client.php layout for consistency
- Portal parameter allows future Bayut implementation

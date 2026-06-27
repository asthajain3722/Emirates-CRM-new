Module Overview
The Deals Module is designed to act as a dedicated pipeline for managing real estate transactions. It replaces or enhances the standard "Lead to Customer" flow with a "Lead to Deal" workflow. The module allows you to convert a Lead into a Deal, capture key financial/property details, upload documents, and track commissions.

Key Workflows
Lead to Deal Conversion:
Trigger: On a Lead's profile, the "Convert to Customer" button initiates the process.
Logic: The button is hidden if the lead status is "Closed Deal" (case-insensitive) to prevent duplicates or invalid flows.
Form: A modal opens (convert_to_customer.php) pre-filled with Lead data (Name, Phone, Email).
New Fields: It now asks for Deal Name, Deal Status (mapped from Lead Status), and a Password (now mandatory).
Action: On submission, it creates a new Deal record and automatically sets the close_date to the current date.
Deal Management:
After conversion, you are redirected to the Deal Form (deal.php).
Here you manage the full lifecycle details: Property Information, Financial Breakdown (Price, Deposit, Fees), and Agent Commissions.
Attachments: A Dropzone file uploader allows you to drag-and-drop multiple files (contracts, IDs) directly to the deal.
Files & Components Involved
1. Controllers
application/controllers/admin/Leads.php
:
Modified convert_to_deal(): The core logic that accepts the conversion form data, sets the close_date, and creates the deal in the database.
application/controllers/admin/Deals.php
:
The main controller for the Deals module. Handles listing deals, saving deal data, and processing file uploads via 
add_attachment()
 and delete_attachment().
2. Views (UI)
application/views/admin/leads/convert_to_customer.php
:
Customized: Transformed to serve as the "Convert to Deal" form.
Validation: Added custom inline JavaScript (appValidateForm) to enforce fields like client_name, deal_name, and password are required.
application/views/admin/deals/deal.php
:
Design: The main entry form for Deals.
Layout: Refined to use a 2-column layout for input fields (Property, Financials).
Summary: A "Deal Summary" section that displays labels and values on the same row with right-aligned values for a clean invoice-style look.
Inputs: Changed "Deal Status" and "Deal Type" from dropdowns to text inputs per your request.
application/views/admin/leads/profile.php
:
Logic: Added a check to hide the conversion button if stripos($lead->status_name, 'closed deal') !== false.
3. Database & Migrations
application/migrations/319_version_319.php
:
Schema: Defines the tbldeals table structure.
Update: Recently updated to ensure the password column is NOT NULL.
4. Helpers
application/helpers/upload_helper.php
:
Function: Added handle_deal_attachments($id) to process server-side file uploads for deals, storing them in the correct folder structure.
Data Structure (Fields)
The module tracks the following key data points:

Core: Deal Name, Source, Status, Deal Type, Close Date.
Client: Client Name, Phone, Email, Country, Password.
Property: Property Title, Reference Number.
Financials: Price, Deposit, Net to Owner, Transfer Fees.
Commissions: Total Commission, Agent Commission, Listing Agent, Selling Agent.
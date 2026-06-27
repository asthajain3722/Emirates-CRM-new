# Emirates CRM - Application Architecture Guide

This is a **CodeIgniter 3.1.11** based CRM system (based on Perfex CRM). This guide explains the core architecture and how to build upon it.

---

## Table of Contents

1. [Application Structure](#1-application-structure)
2. [Authentication & Authorization](#2-authentication--authorization)
3. [Routing System](#3-routing-system)
4. [View Rendering & Layouts](#4-view-rendering--layouts)
5. [Hooks System](#5-hooks-system)
6. [Adding New Features](#6-adding-new-features)

---

## 1. APPLICATION STRUCTURE

### REQUEST LIFECYCLE - COMPLETE FLOW

**Understanding how a request flows through the system:**

```
HTTP Request: GET /admin/staff/member/5
    ↓
┌─────────────────────────────────────────────────────────────────┐
│ 1. index.php (Entry Point)                                      │
│    - Define constants (APPPATH, BASEPATH, FCPATH)               │
│    - Load system/core/CodeIgniter.php                           │
└─────────────────────────────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────────────────────────────┐
│ 2. HOOK: pre_system (application/config/hooks.php)              │
│    - EnhanceSecurity->protect()                                 │
│    - App_Autoloader->register()                                 │
│    - InitModules->handle()                                      │
└─────────────────────────────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────────────────────────────┐
│ 3. Load Core Classes                                            │
│    - Routing: Determine controller/method from URL             │
│    - Load common resources (config, database, session)         │
└─────────────────────────────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────────────────────────────┐
│ 4. HOOK: pre_controller_constructor                             │
│    - _app_init() from InitHook.php                             │
│    - Loads libraries: app_menu, app_modules, etc.              │
│    - Loads activated modules                                    │
│    - Fires: modules_loaded action hook                         │
└─────────────────────────────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────────────────────────────┐
│ 5. App_Controller->__construct()                                │
│    - Reconnect to database                                      │
│    - Set timezone                                               │
│    - Load Authentication_model                                  │
│    - Call autologin() (remember-me check)                      │
│    - Load language files                                        │
│    - Fire: app_init action hook                                │
└─────────────────────────────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────────────────────────────┐
│ 6. AdminController->__construct()                               │
│    - Fire: pre_admin_init action hook                          │
│    - Check: is_staff_logged_in()                               │
│         ↓ NO → redirect to /admin/authentication               │
│         ↓ YES → Continue                                        │
│    - Query DB: Get current user from tblstaff                  │
│    - Store: $GLOBALS['current_user'] = $user                   │
│    - Build menus:                                               │
│         • $sidebar_menu = app_menu->get_sidebar_menu_items()   │
│         • $setup_menu = app_menu->get_setup_menu_items()       │
│    - Query DB: Get task statuses from tbltasksstatus           │
│    - Load vars: Make variables available to ALL views          │
│    - Fire: admin_init action hook                              │
└─────────────────────────────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────────────────────────────┐
│ 7. Staff Controller->__construct()                              │
│    - Load staff_model                                           │
│    - Your custom initialization                                 │
└─────────────────────────────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────────────────────────────┐
│ 8. Staff Controller->member($id = 5)                            │
│    - Check permissions: has_permission('staff', '', 'view')    │
│    - Load data: $data = staff_model->get(5)                    │
│    - Load view: $this->load->view('admin/staff/member', $data) │
└─────────────────────────────────────────────────────────────────┘
    ↓
┌─────────────────────────────────────────────────────────────────┐
│ 9. View Rendering (admin/staff/member.php)                      │
│    - init_head() loads:                                         │
│         • admin/includes/head.php (HTML, CSS)                  │
│         • admin/includes/header.php (Top nav)                  │
│         • admin/includes/setup_menu.php (uses $setup_menu)     │
│         • admin/includes/aside.php (uses $sidebar_menu)        │
│    - Your view content with $current_user, $data               │
│    - init_tail() loads:                                         │
│         • admin/includes/scripts.php (JS, closing tags)        │
└─────────────────────────────────────────────────────────────────┘
    ↓
HTML Response Sent to Browser
```

### WHAT IS `app_menu`?

**File:** `application/libraries/App_menu.php`

**What it is:** A library class that manages the admin sidebar navigation and setup menu structure.

**How it works:**

```php
// application/libraries/App_menu.php
class App_menu {
    public function add_sidebar_menu_item($slug, $item)
    {

    }

    public function get_sidebar_menu_items() {

    }

    public function add_sidebar_menu_item($slug, $data) {

    }
    ///...etc
}
```

```php
function app_init_admin_sidebar_menu_items()
{
    $CI = &get_instance();
    $CI->app_menu->add_sidebar_menu_item('dashboard', [
        'slug'     => 'dashboard',
        'name'     => 'Dashboard',
        'icon'     => 'fa fa-dashboard',
        'href'     => admin_url('dashboard'),
        'position' => 1,
    ]);
    ///...etc
}
```

**When menus are populated:**

1. **Pre-controller stage** - `app_menu` library is loaded and initialized with core items
2. **Module initialization** - Modules can add their menu items via hooks
3. **AdminController constructor** - Calls `get_sidebar_menu_items()` to get final menu
4. **View rendering** - Menu is rendered in `admin/includes/aside.php`

### INITIALIZATION SEQUENCE (Detailed)

**1. Pre-System Hooks** (`application/hooks/`)

```php
// EnhanceSecurity.php
class EnhanceSecurity {
    public function protect() {
        // Security checks (SQL injection, XSS prevention)
        // Runs BEFORE anything else
    }
}

// App_Autoloader.php
class App_Autoloader {
    public function register() {
        // Registers custom class autoloading
        // Allows loading classes from app/services, etc.
    }
}

// InitModules.php
class InitModules {
    public function handle() {
        // Discovers installed modules
        // Prepares module loading (but doesn't execute them yet)
    }
}
```

**2. Pre-Controller Hook** (`application/hooks/InitHook.php`)

```php
// This runs AFTER system loads, BEFORE any controller
function _app_init() {
    $ci = &get_instance();

    // ============================================
    // LOAD CORE LIBRARIES (This is the key!)
    // ============================================
    $ci->load->library([
        'app_modules',              // Module management
        'app_menu',                 // ← Menu system initialized HERE
        'app_tabs',                 // Tab interface
        'app_module_migration',     // Database migrations
        'assets/app_scripts',       // JS management
        'assets/app_css',           // CSS management
        'sms/app_sms',             // SMS functionality
        'mails/app_mail_template',  // Email templates
        'merge_fields/app_merge_fields', // Mail merge
        'app_object_cache',         // In-memory caching
    ]);
    // Now app_menu is available as: $this->app_menu

    // ============================================
    // LOAD AND EXECUTE MODULES
    // ============================================
    $modules = $ci->app_modules->get_activated();

    foreach ($modules as $module) {
        // Each module has an init.php file
        require_once($module['init_file']);

        // Module's init.php can:
        // - Add menu items: $ci->app_menu->add_sidebar_menu_item()
        // - Register hooks: hooks()->add_action()
        // - Add permissions: hooks()->add_filter('staff_permissions')
    }

    // ============================================
    // FIRE HOOK: modules_loaded
    // ============================================
    hooks()->do_action('modules_loaded');
}
```

**3. App_Controller Constructor**

```php
// File: application/core/App_Controller.php
class App_Controller extends CI_Controller {
    public function __construct() {
        parent::__construct();

        // Database operations
        $this->db->reconnect();

        // Timezone
        date_default_timezone_set(get_option('default_timezone'));

        // Auto-login (remember me)
        $this->load->model('authentication_model');
        $this->authentication_model->autologin();

        // Language loading
        load_admin_language();

        // Fire hook
        hooks()->do_action('app_init');
    }
}
```

**4. AdminController Constructor** (THE KEY PART)

```php
// File: application/core/AdminController.php
class AdminController extends App_Controller {
    public function __construct() {
        parent::__construct(); // Runs App_Controller first

        // ==========================================
        // STEP 1: Check Authentication
        // ==========================================
        if (!is_staff_logged_in()) {
            redirect(admin_url('authentication'));
        }

        // ==========================================
        // STEP 2: Load Current User
        // ==========================================
        $this->load->model('staff_model');
        $currentUser = $this->staff_model->get(get_staff_user_id());
        // Query: SELECT * FROM tblstaff WHERE staffid = ?
        // Also loads: permissions from tblstaff_permissions

        // ==========================================
        // STEP 3: Make User Globally Available
        // ==========================================
        $GLOBALS['current_user'] = $currentUser;

        // ==========================================
        // STEP 4: Build Menus (NOW app_menu is used!)
        // ==========================================
        // app_menu was loaded in _app_init() earlier
        // Now we GET the menu items (already populated)
        $sidebar_menu = $this->app_menu->get_sidebar_menu_items();
        $setup_menu = $this->app_menu->get_setup_menu_items();

        // ==========================================
        // STEP 5: Load Task Statuses
        // ==========================================
        $this->load->model('tasks_model');
        $task_statuses = $this->tasks_model->get_statuses();
        // Query: SELECT * FROM tbltasksstatus ORDER BY statusorder

        // ==========================================
        // STEP 6: Auto-load to ALL Views
        // ==========================================
        $vars = [
            'current_user'    => $currentUser,
            'sidebar_menu'    => $sidebar_menu,
            'setup_menu'      => $setup_menu,
            'task_statuses'   => $task_statuses,
        ];

        // This makes these variables available in EVERY view
        $this->load->vars($vars);

        // Fire hook
        hooks()->do_action('admin_init');
    }
}
```

**Key Points:**

1. **Libraries loaded BEFORE any controller runs** - This is why `$this->app_menu` is available
2. **Menus are code-based** - Defined in `App_menu.php`, modified by modules/hooks
3. **Data is DB-based** - User info comes from database queries
4. **AdminController ties it all together** - Collects everything and makes it available to views

### Core Controllers (application/core/)

The application has **three main base controllers** that all controllers extend:

#### **A. App_Controller**

**File:** [application/core/App_Controller.php](application/core/App_Controller.php)

- **Base controller** for the entire application
- Extends CodeIgniter's `CI_Controller`
- **Constructor responsibilities:**
  - Calls pre-controller hooks
  - Checks for required PHP extensions (mbstring)
  - Reconnects to database
  - Sets timezone from options
  - Handles mobile detection
  - Loads `Authentication_model` and calls `autologin()` for remember-me functionality
  - Loads appropriate language (admin/client)

#### **B. AdminController**

**File:** [application/core/AdminController.php](application/core/AdminController.php)

- **For all staff/admin area controllers**
- Extends `App_Controller`
- **Authentication Gateway:** If not logged in → redirects to `admin/authentication`

**Constructor Flow:**

```php
public function __construct() {
    parent::__construct();

    // 1. Check if staff is logged in
    if (!is_staff_logged_in()) {
        redirect(admin_url('authentication'));
    }

    // 2. Get current user from database
    $currentUser = $this->staff_model->get(get_staff_user_id());

    // 3. Store in global variable (accessible in all views)
    $GLOBALS['current_user'] = $currentUser;

    // 4. Auto-load variables for views
    $vars = [
        'current_user'    => $currentUser,           // From DB: tblstaff table
        'sidebar_menu'    => $this->app_menu->get_sidebar_menu_items(),  // From app_menu library (code + hooks)
        'setup_menu'      => $this->app_menu->get_setup_menu_items(),    // From app_menu library (code + hooks)
        'task_statuses'   => $this->tasks_model->get_statuses(),         // From DB: tbltasksstatus table
    ];

    // 5. Make variables available to all views
    $this->load->vars($vars);
}


 * WHERE DO THESE COME FROM?
 *
 * 1. current_user:
 *    - Database query from tblstaff table
 *    - Includes: firstname, lastname, email, admin status, permissions array, etc.
 *
 * 2. sidebar_menu & setup_menu:
 *    - NOT from database
 *    - Generated by app_menu library (application/libraries/App_menu.php)
 *    - Built from hardcoded menu structure + module menus + hook modifications
 *    - Cached in memory during request
 *

```

**Key Point:** Any controller in `application/controllers/admin/` that extends `AdminController` automatically gets:

- Authentication check
- Current user with permissions loaded
- Auto-loaded view variables

#### **C. ClientsController**

**File:** [application/core/ClientsController.php](application/core/ClientsController.php)

- **For all client-facing controllers**
- Extends `App_Controller`
- Handles client authentication and themed layouts

---

## 2. AUTHENTICATION & AUTHORIZATION

### Authentication Flow

#### **Staff (Admin) Login:**

**Entry Point:** `application/controllers/admin/Authentication.php`

```php
// URL: yoursite.com/admin/authentication
public function admin() {
    // 1. Validate form
    $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
    $this->form_validation->set_rules('password', 'Password', 'required');

    // 2. Attempt login
    $success = $this->Authentication_model->login(
        $this->input->post('email'),
        $this->input->post('password', false),
        $this->input->post('remember'),
        true  // is staff
    );

    // 3. If successful, session is created:
    // Session: staff_user_id, staff_logged_in, staff_extension, staff_team_id

    // 4. Redirect to admin dashboard
    redirect(admin_url());
}
```

**Session Helpers:**

- `is_staff_logged_in()` - Checks if `staff_logged_in` exists in session
- `get_staff_user_id()` - Returns staff ID from session
- `is_admin($staffid)` - Checks if user has `admin = 1` in database

### Permission System

#### **Database Structure:**

**Table:** `tblstaff_permissions`

```sql
staff_id | feature   | capability
---------|-----------|----------
5        | invoices  | create
5        | invoices  | view
5        | expenses  | edit
```

#### **Permission Checking in Controllers:**

Every admin controller method that needs permission check:

```php
class Invoices extends AdminController {
    public function index() {
        // Check permission
        if (!has_permission('invoices', '', 'view')) {
            access_denied('invoices');
        }

        // Your code here...
    }

    public function create() {
        if (!has_permission('invoices', '', 'create')) {
            access_denied('invoices');
        }

        // Your code here...
    }
}
```

#### **Permission Functions:**

**File:** [application/helpers/admin_helper.php](application/helpers/admin_helper.php)

```php
// Modern way (recommended)
staff_can('create', 'invoices')  // Can staff create invoices?
staff_can('view', 'projects')    // Can staff view projects?

// Legacy way (still works)
has_permission('invoices', '', 'create')
```

**How it works:**

1. `staff_can()` first checks if user is admin → returns `true` (admins bypass all checks)
2. If not admin, retrieves permissions from `$GLOBALS['current_user']->permissions`
3. Checks if the specific `feature` + `capability` combination exists
4. Returns `true` or `false`

#### **Available Capabilities:**

**File:** [application/helpers/staff_helper.php](application/helpers/staff_helper.php) - `get_available_staff_permissions()`

- `view` - View all records globally
- `view_own` - View only records created by/assigned to user
- `create` - Create new records
- `edit` - Edit records
- `delete` - Delete records
- Custom capabilities per module (e.g., `edit_timesheet` for tasks)

**Features with Permissions:**
`customers`, `invoices`, `estimates`, `expenses`, `projects`, `tasks`, `leads`, `contracts`, `proposals`, `subscriptions`, `staff`, `roles`, `settings`, etc.

#### **Where is `get_available_staff_permissions()` used?**

**Purpose:** Defines the structure of all available permissions in the system.

**Used in:**

1. **Admin Role Management** - When creating/editing roles (Setup → Roles)
2. **Staff Member Management** - When assigning permissions to non-admin staff
3. **Module Development** - Modules can hook into this to add their own permissions

**Example - Adding custom permissions for a module:**

```php
// In your module's init.php
hooks()->add_filter('staff_permissions', function($permissions, $data) {
    $permissions['my_module'] = [
        'name' => 'My Custom Module',
        'capabilities' => [
            'view' => 'View',
            'create' => 'Create',
            'delete' => 'Delete',
        ]
    ];
    return $permissions;
});
```

---

## 3. ROUTING SYSTEM

### How URLs Map to Controllers

**File:** [application/config/routes.php](application/config/routes.php)

CodeIgniter follows this URL pattern:

```
yoursite.com/controller/method/param1/param2
```

#### **Example 1: URL `/admin/staff/member/5`**

**Resolution:**

1. **Segment 1:** `admin` - Triggers special routing
2. **Segment 2:** `staff` - Controller name
3. **Segment 3:** `member` - Method name
4. **Segment 4:** `5` - Parameter passed to method

**Maps to:**

```php
// File: application/controllers/admin/Staff.php
class Staff extends AdminController {
    public function member($id = '') {
        // $id will be 5
        if (!has_permission('staff', '', 'view')) {
            access_denied('staff');
        }

        // Load staff member with ID 5
        $data['member'] = $this->staff_model->get($id);
        $this->load->view('admin/staff/member', $data);
    }
}
```

#### **Example 2: URL `/admin`**

**Custom Route in routes.php:**

```php
$route['admin'] = 'admin/dashboard';
```

**Resolution:**

- `/admin` is rewritten to `/admin/dashboard`
- Maps to `application/controllers/admin/Dashboard.php`
- Calls `index()` method (default)

#### **Example 3: URL `/invoice/12345/a1b2c3d4`**

**Custom Route:**

```php
$route['invoice/(:num)/(:any)'] = 'invoice/index/$1/$2';
```

**Maps to:**

```php
// File: application/controllers/Invoice.php
class Invoice extends ClientsController {
    public function index($id, $hash) {
        // $id = 12345
        // $hash = a1b2c3d4
        // Verify and display invoice
    }
}
```

#### **Clean URLs in routes.php:**

```php
// Authentication shortcuts
$route['login'] = 'authentication/login';
$route['logout'] = 'authentication/logout';

// Clean admin URLs
$route['admin/profile/(:num)'] = 'admin/staff/profile/$1';

// Knowledge base
$route['knowledge-base/article/(:any)'] = 'knowledge_base/article/$1';
```

**Pattern Matching:**

- `(:num)` - Matches numbers only
- `(:any)` - Matches any characters
- You can use regular expressions for complex patterns

---

## 4. VIEW RENDERING & LAYOUTS

### Admin Area Views

#### **The Layout System:**

Admin views use a common layout structure assembled via helper functions:

**File:** [application/helpers/admin_helper.php](application/helpers/admin_helper.php)

```php
// Initialize admin layout
function init_head($aside = true) {
    $CI = &get_instance();
    $CI->load->view('admin/includes/head');       // <html>, <head>, CSS
    $CI->load->view('admin/includes/header', [    // Top navigation bar
        'startedTimers' => $CI->misc_model->get_staff_started_timers()
    ]);
    $CI->load->view('admin/includes/setup_menu'); // Setup dropdown menu
    if ($aside == true) {
        $CI->load->view('admin/includes/aside');  // Left sidebar navigation
    }
}

function init_tail() {
    $CI = &get_instance();
    $CI->load->view('admin/includes/scripts');    // JavaScript, </body>, </html>
}
```

#### **Using the Layout in Controllers:**

**File:** `application/controllers/admin/Staff.php` (example)

```php
class Staff extends AdminController {
    public function index() {
        // 1. Check permissions
        if (!has_permission('staff', '', 'view')) {
            access_denied('staff');
        }

        // 2. Prepare data
        $data['staff_members'] = $this->staff_model->get('', ['active' => 1]);
        $data['title'] = _l('staff_members');

        // 3. Load the view
        $this->load->view('admin/staff/manage', $data);
    }
}
```

#### **The View File Structure:**

**File:** `application/views/admin/staff/manage.php`

```php
<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php init_head(); ?> <!-- Loads: head, header, setup_menu, aside -->

<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                        <h4><?php echo $title; ?></h4>

                        <!-- Your content here -->
                        <table class="table">
                            <?php foreach($staff_members as $staff): ?>
                                <tr>
                                    <td><?php echo $staff['firstname']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php init_tail(); ?> <!-- Loads: scripts, closing tags -->
```

#### **Auto-loaded View Variables:**

These variables are automatically available in ALL admin views (loaded in AdminController constructor):

**1. `$current_user`** - Current staff member object

```php
// In any view file:
<?php echo $current_user->firstname; ?>
<?php echo $current_user->email; ?>
<?php if($current_user->admin == 1): ?>
    <button>Admin Only Button</button>
<?php endif; ?>

// Check permissions in views
<?php if(has_permission('invoices', '', 'create')): ?>
    <a href="<?php echo admin_url('invoices/create'); ?>">New Invoice</a>
<?php endif; ?>
```

**2. `$sidebar_menu`** - Left sidebar navigation items

```php
// Generated by: $this->app_menu->get_sidebar_menu_items()
// Used in: application/views/admin/includes/aside.php
// Source: application/libraries/App_menu.php

// NOT stored in database - built dynamically from:
// 1. Hardcoded core menu items in App_menu library
// 2. Module menu items (loaded from modules)
// 3. Hook modifications (your custom additions)

// Structure:
[
    'slug' => 'dashboard',
    'name' => 'Dashboard',
    'icon' => 'fa fa-dashboard',
    'href' => 'admin/dashboard',
    'position' => 1,
]
```

**How Sidebar Menu Works:**

- **File:** `application/libraries/App_menu.php`
- **Method:** `get_sidebar_menu_items()`
- Core items are hardcoded (Dashboard, Customers, Invoices, etc.)
- Modules can add their own menu items
- You can add/modify via hooks (see section on modifying menus)
- Items are sorted by `position` property
- Permission checks happen in the view (items hidden if no permission)

**3. `$setup_menu`** - Setup dropdown menu items

```php
// Generated by: $this->app_menu->get_setup_menu_items()
// Used in: application/views/admin/includes/setup_menu.php
// Source: application/libraries/App_menu.php

// Also NOT stored in database - built dynamically
// Contains: Settings, Roles, Staff, Custom Fields, etc.
```

**4. `$task_statuses`** - Task status options

```php
// Generated by: $this->tasks_model->get_statuses()
// Source: Database table tbltasksstatus

// STORED IN DATABASE
// Query: SELECT * FROM tbltasksstatus ORDER BY statusorder ASC

// Structure:
[
    'id' => 1,
    'name' => 'Not Started',
    'statusorder' => 1,
    'color' => '#989898',
    'filter_default' => 1,
]
```

**Database vs. Code-Based Variables:**

| Variable         | Source                      | Can Admin Modify?              | File Location                        |
| ---------------- | --------------------------- | ------------------------------ | ------------------------------------ |
| `$current_user`  | Database (`tblstaff`)       | Yes, via Staff Management      | N/A - DB query                       |
| `$sidebar_menu`  | Code + Hooks                | Via hooks/code only            | `application/libraries/App_menu.php` |
| `$setup_menu`    | Code + Hooks                | Via hooks/code only            | `application/libraries/App_menu.php` |
| `$task_statuses` | Database (`tbltasksstatus`) | Yes, via Setup → Task Statuses | N/A - DB query                       |

#### **Layout Customization Files:**

**Key View Files:**

- `application/views/admin/includes/head.php` - HTML head, CSS loading
- `application/views/admin/includes/header.php` - Top navigation bar
- `application/views/admin/includes/aside.php` - Left sidebar (uses `$sidebar_menu`)
- `application/views/admin/includes/setup_menu.php` - Setup dropdown (uses `$setup_menu`)
- `application/views/admin/includes/scripts.php` - JavaScript files, closing tags

**To modify the layout:**

1. **Don't edit core files directly**
2. Use CSS overrides in `assets/css/custom.css`
3. Use hooks to add menu items
4. Override views by copying to a theme/module

### Client Area Views

Client views use a different layout system through `ClientsController`:

```php
class My_Controller extends ClientsController {
    public function index() {
        $data = [
            'clients' => $this->clients_model->get(),
            'title' => 'My Page',
        ];

        $this->data($data);
        $this->view('my_view_file');
        $this->layout();
    }
}
```

**Theme Views:** `application/views/themes/{theme_name}/`

---

## 5. HOOKS SYSTEM

### What are Hooks?

CodeIgniter's hooks allow you to tap into and modify the core framework functionality **without modifying core files**. Think of them as "events" that fire at specific points.

**Two types of hooks in this application:**

#### **A. CodeIgniter Native Hooks**

**File:** [application/config/hooks.php](application/config/hooks.php)

These are **framework-level hooks** that run at specific points in the CodeIgniter execution:

```php
// 1. PRE-SYSTEM: Very first thing, before anything loads
$hook['pre_system'][] = [
    'class'    => 'EnhanceSecurity',
    'function' => 'protect',
    'filename' => 'EnhanceSecurity.php',
    'filepath' => 'hooks',
];

// 2. PRE-CONTROLLER: After system loaded, before controller runs
$hook['pre_controller_constructor'][] = [
    'class'    => '',
    'function' => '_app_init',
    'filename' => 'InitHook.php',
    'filepath' => 'hooks',
];
```

**Execution Order:**

```
1. pre_system          → EnhanceSecurity->protect()
2. pre_system          → App_Autoloader->register()
3. pre_system          → InitModules->handle()
4. pre_controller      → _app_init()
5. Controller loads
6. post_controller_constructor
7. post_controller
8. post_system
```

**Where these hooks are defined:**

- **By the framework:** CodeIgniter provides the hook points
- **By the application:** The hook implementations are in `application/hooks/`

#### **B. Custom Action Hooks (Application-Level)**

**File:** Throughout the application using `hooks()` helper

These are **custom events** created by the application developers that modules/plugins can hook into:

```php
// Define an action hook (firing the event)
hooks()->do_action('pre_admin_init');
hooks()->do_action('after_invoice_created', $invoice_id);
hooks()->do_action('before_staff_login', ['email' => $email, 'userid' => $user_id]);

// Listen to action hook (in your module/plugin)
hooks()->add_action('after_invoice_created', function($invoice_id) {
    // Send notification
    // Log to external system
    // Update analytics
});
```

**Filter Hooks (modify data):**

```php
// Define a filter hook
$permissions = hooks()->apply_filters('staff_permissions', $corePermissions, $data);

// Listen to filter hook (in your module)
hooks()->add_filter('staff_permissions', function($permissions, $data) {
    // Add your custom permissions
    $permissions['my_module'] = [
        'name' => 'My Module',
        'capabilities' => ['view', 'create'],
    ];
    return $permissions;
});
```

### Common Hook Points in the Application

**File:** Search for `hooks()->do_action()` throughout codebase

```php
// Authentication
hooks()->do_action('before_staff_login', $data);
hooks()->do_action('after_staff_login');
hooks()->do_action('before_client_login', $data);

// Controllers
hooks()->do_action('pre_admin_init');
hooks()->do_action('admin_init');
hooks()->do_action('app_init');

// Data operations
hooks()->do_action('before_create_staff_member', $data);
hooks()->do_action('staff_member_created', $staffid);
hooks()->do_action('before_delete_staff_member', $data);
hooks()->do_action('staff_member_deleted', $data);

// Filters
hooks()->apply_filters('admin_body_class', $classes);
hooks()->apply_filters('staff_permissions', $corePermissions, $data);
hooks()->apply_filters('staff_can', $retVal, $capability, $feature, $staff_id);
```

### How to Use Hooks in Your Custom Code

**Create a file:** `application/config/my_hooks.php`

```php
<?php
defined('BASEPATH') or exit('No direct script access allowed');

// Listen to staff login
hooks()->add_action('after_staff_login', function() {
    $staffId = get_staff_user_id();
    // Log to your custom system
    log_activity('Staff logged in via my custom hook');
});

// Modify permissions
hooks()->add_filter('staff_permissions', function($permissions, $data) {
    $permissions['my_custom_module'] = [
        'name' => 'My Custom Module',
        'capabilities' => [
            'view' => 'View My Module',
            'create' => 'Create in My Module',
            'delete' => 'Delete from My Module',
        ]
    ];
    return $permissions;
}, 10, 2);

// Add menu item
hooks()->add_action('admin_init', function() {
    $CI = &get_instance();
    $CI->app_menu->add_sidebar_menu_item('my-custom-module', [
        'slug' => 'my-custom-module',
        'name' => 'My Module',
        'icon' => 'fa fa-cube',
        'href' => admin_url('my_custom_module'),
        'position' => 50,
    ]);
});
```

**Include your hooks file:**

Edit: `application/config/hooks.php` (bottom of file)

```php
if (file_exists(APPPATH . 'config/my_hooks.php')) {
    include_once(APPPATH . 'config/my_hooks.php');
}
```

---

## 6. ADDING NEW FEATURES

### Step-by-Step Guide to Add a New Module

#### **1. Create Controller**

**File:** `application/controllers/admin/My_module.php`

```php
<?php
defined('BASEPATH') or exit('No direct script access allowed');

class My_module extends AdminController {
    public function __construct() {
        parent::__construct();
        $this->load->model('my_module_model');
    }

    public function index() {
        // Check permission
        if (!has_permission('my_module', '', 'view')) {
            access_denied('my_module');
        }

        $data['items'] = $this->my_module_model->get_all();
        $data['title'] = 'My Module';
        $this->load->view('admin/my_module/manage', $data);
    }

    public function create() {
        if (!has_permission('my_module', '', 'create')) {
            access_denied('my_module');
        }

        if ($this->input->post()) {
            $data = $this->input->post();
            $id = $this->my_module_model->add($data);

            if ($id) {
                set_alert('success', 'Item created successfully');
                redirect(admin_url('my_module'));
            }
        }

        $data['title'] = 'Create New Item';
        $this->load->view('admin/my_module/form', $data);
    }
}
```

#### **2. Create Model**

**File:** `application/models/My_module_model.php`

```php
<?php
defined('BASEPATH') or exit('No direct script access allowed');

class My_module_model extends App_Model {
    public function get_all($where = []) {
        $this->db->where($where);
        return $this->db->get(db_prefix() . 'my_module_table')->result_array();
    }

    public function get($id) {
        $this->db->where('id', $id);
        return $this->db->get(db_prefix() . 'my_module_table')->row();
    }

    public function add($data) {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['staff_id'] = get_staff_user_id();

        $this->db->insert(db_prefix() . 'my_module_table', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        $this->db->where('id', $id);
        $this->db->update(db_prefix() . 'my_module_table', $data);
        return $this->db->affected_rows() > 0;
    }

    public function delete($id) {
        $this->db->where('id', $id);
        $this->db->delete(db_prefix() . 'my_module_table');
        return $this->db->affected_rows() > 0;
    }
}
```

#### **3. Create View**

**File:** `application/views/admin/my_module/manage.php`

```php
<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php init_head(); ?>

<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s">
                    <div class="panel-body">
                        <div class="_buttons">
                            <?php if(has_permission('my_module', '', 'create')): ?>
                                <a href="<?php echo admin_url('my_module/create'); ?>"
                                   class="btn btn-primary">
                                    <i class="fa fa-plus"></i> New Item
                                </a>
                            <?php endif; ?>
                        </div>
                        <div class="clearfix"></div>
                        <hr class="hr-panel-heading" />

                        <table class="table dt-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($items as $item): ?>
                                <tr>
                                    <td><?php echo $item['id']; ?></td>
                                    <td><?php echo $item['name']; ?></td>
                                    <td><?php echo $item['created_at']; ?></td>
                                    <td>
                                        <?php if(has_permission('my_module', '', 'edit')): ?>
                                            <a href="<?php echo admin_url('my_module/edit/'.$item['id']); ?>">
                                                Edit
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php init_tail(); ?>
```

#### **4. Add Permissions**

**File:** `application/config/my_hooks.php`

```php
<?php
// Add permissions for your module
hooks()->add_filter('staff_permissions', function($permissions, $data) {
    $permissions['my_module'] = [
        'name' => 'My Module',
        'capabilities' => [
            'view' => 'View My Module',
            'create' => 'Create Items',
            'edit' => 'Edit Items',
            'delete' => 'Delete Items',
        ]
    ];
    return $permissions;
}, 10, 2);
```

#### **5. Add Menu Item**

**File:** `application/config/my_hooks.php`

```php
<?php
// Add menu item to sidebar
hooks()->add_action('admin_init', function() {
    $CI = &get_instance();

    if (has_permission('my_module', '', 'view')) {
        $CI->app_menu->add_sidebar_menu_item('my-module', [
            'slug' => 'my-module',
            'name' => 'My Module',
            'icon' => 'fa fa-cube',
            'href' => admin_url('my_module'),
            'position' => 50,
        ]);
    }
});
```

#### **6. Create Database Table**

**File:** `application/migrations/XXX_add_my_module.php`

```php
<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_my_module extends App_module_migration {
    public function up() {
        $CI = &get_instance();

        if (!$CI->db->table_exists(db_prefix() . 'my_module_table')) {
            $CI->db->query('CREATE TABLE `' . db_prefix() . 'my_module_table` (
              `id` int(11) NOT NULL AUTO_INCREMENT,
              `name` varchar(255) NOT NULL,
              `description` text,
              `staff_id` int(11) NOT NULL,
              `created_at` datetime NOT NULL,
              PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=' . $CI->db->char_set . ';');
        }
    }

    public function down() {
        $CI = &get_instance();
        if ($CI->db->table_exists(db_prefix() . 'my_module_table')) {
            $CI->db->query('DROP TABLE `' . db_prefix() . 'my_module_table`;');
        }
    }
}
```

---

## Summary: Key Development Patterns

### 1. **Always Check Permissions**

```php
if (!has_permission('feature', '', 'capability')) {
    access_denied('feature');
}
```

### 2. **Use Hooks for Extensibility**

```php
hooks()->do_action('after_my_action', $data);
$data = hooks()->apply_filters('modify_my_data', $data);
```

### 3. **Follow the Layout Pattern**

```php
<?php init_head(); ?>
<!-- Your content -->
<?php init_tail(); ?>
```

### 4. **Access Current User**

```php
$currentUser = $GLOBALS['current_user'];
$staffId = get_staff_user_id();
```

### 5. **Log Activities**

```php
log_activity('My custom action performed');
```

### 6. **Use Session Alerts**

```php
set_alert('success', 'Operation completed');
set_alert('danger', 'Error occurred');
```

---

CI FLOW:

- hooks.php
  (via Hooks class)
- config.php (via Config class)
- routes.php(via Router class)
  application/controllers/admin/Properties.php
  and does require_once.
  Inside CI_Controller::\_\_construct():
  It loads the Loader class(the overriden one is App_Loader).
  autoload.php is read.
  (via Controller instantiation -> Loader)

database.php:
When?: The moment you call $this->load->database()

email.php:
When?: When you load the email library.

When CodeIgniter needs a core class (like Router), it checks application/core/. If it finds App_Router.php, it loads that instead of sticking with the base class.

The Chain:
Standard: CI_Router (Base)
Your Logic: class App_Router extends MX_Router
MX Logic: class MX_Router extends CI_Router
Result: App_Router -> MX_Router -> CI_Router

1. Before CI_Controller (The Framework Layer)
   index.php starts.
   constants.php read.
   Hooks Class loads & reads hooks.php (for things like pre_system, fire those hooks).
   Config Class loads & reads config.php.
   Router Class loads & reads routes.php.
   At this point, the Controller class is not even instantiated.

2. The Jump (Instantiation)
   CodeIgniter determines which Controller to use (e.g., Properties).
   It calls new Properties().
   This triggers CI_Controller::\_\_construct().

3. Inside CI_Controller (The Application Layer)
   It creates the "Super Object" $this (The CI Instance). Anything after this in the controller chain(helper, library, hook function) can access using $CI = &get_instance();
   The Loader class is initialized.
   The Autoloader runs and reads autoload.php.
   Libraries, Helpers, and Models are loaded.
   This is why autoload.php can use get_instance()

Why get_instance works in precontroller hook?

System Boot:
index.php
-> Hooks -> Config.
pre_system Hooks run
Instantiation: new AdminController().
The "Super Object" is created in memory.
CRITICAL MOMENT: CodeIgniter pauses right before the constructor logic fully runs to fire pre_controller_constructor.
InitHook.php(precontroller hook) Runs:
Because Step 3 already created the object, get_instance() successfully grabs it!

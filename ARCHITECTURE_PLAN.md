# VETFASS Official Corporate Website — Architecture Plan

> **Project:** VETFASS Official Corporate Website  
> **Stack:** Laravel 13 · Blade · Tailwind CSS · MySQL · Breeze Authentication  
> **Generated:** 2026-06-16  

---

## 1. Database Schema

### 1.1 `users` (Existing — Extended)

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | bigint (PK) | auto-increment | — |
| name | varchar(255) | NOT NULL | — |
| email | varchar(255) | UNIQUE, NOT NULL | — |
| email_verified_at | timestamp | NULLABLE | — |
| password | varchar(255) | NOT NULL | hashed |
| role | enum('admin','editor') | DEFAULT 'admin' | Role-based access |
| avatar | varchar(255) | NULLABLE | Profile image path |
| remember_token | varchar(100) | NULLABLE | — |
| created_at | timestamp | — | — |
| updated_at | timestamp | — | — |

### 1.2 `categories`

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | bigint (PK) | auto-increment | — |
| name | varchar(255) | NOT NULL | Category display name |
| slug | varchar(255) | UNIQUE, NOT NULL | URL-friendly identifier |
| description | text | NULLABLE | Short description |
| image | varchar(255) | NULLABLE | Category image path |
| sort_order | integer | DEFAULT 0 | Display ordering |
| is_active | boolean | DEFAULT true | Visibility toggle |
| meta_title | varchar(255) | NULLABLE | SEO meta title |
| meta_description | text | NULLABLE | SEO meta description |
| created_at | timestamp | — | — |
| updated_at | timestamp | — | — |

### 1.3 `products`

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | bigint (PK) | auto-increment | — |
| name | varchar(255) | NOT NULL | Product name |
| slug | varchar(255) | UNIQUE, NOT NULL | URL-friendly identifier |
| category_id | bigint (FK) | NOT NULL | References categories.id |
| short_description | varchar(500) | NULLABLE | Brief summary |
| description | longText | NULLABLE | Full HTML description |
| composition | text | NULLABLE | Ingredients / composition |
| benefits | text | NULLABLE | Product benefits |
| dosage | text | NULLABLE | Dosage instructions |
| packing | varchar(255) | NULLABLE | Packing info (e.g., "100ml bottle") |
| mrp | decimal(10,2) | NULLABLE | Maximum Retail Price |
| status | enum('active','inactive','draft') | DEFAULT 'draft' | Publish status |
| meta_title | varchar(255) | NULLABLE | SEO meta title |
| meta_description | text | NULLABLE | SEO meta description |
| sort_order | integer | DEFAULT 0 | Display ordering |
| created_at | timestamp | — | — |
| updated_at | timestamp | — | — |

**Index:** `idx_products_category_id` on `category_id`  
**Index:** `idx_products_status` on `status`

### 1.4 `product_images`

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | bigint (PK) | auto-increment | — |
| product_id | bigint (FK) | NOT NULL | References products.id (CASCADE DELETE) |
| image_path | varchar(255) | NOT NULL | Storage path |
| alt_text | varchar(255) | NULLABLE | Accessibility / SEO |
| is_primary | boolean | DEFAULT false | Primary product image |
| sort_order | integer | DEFAULT 0 | Display ordering |
| created_at | timestamp | — | — |
| updated_at | timestamp | — | — |

**Index:** `idx_product_images_product_id` on `product_id`

### 1.5 `galleries`

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | bigint (PK) | auto-increment | — |
| title | varchar(255) | NOT NULL | Gallery item title |
| slug | varchar(255) | UNIQUE, NOT NULL | URL-friendly identifier |
| description | text | NULLABLE | Description |
| image_path | varchar(255) | NOT NULL | Storage path |
| thumbnail_path | varchar(255) | NULLABLE | Thumbnail for grid view |
| category | varchar(100) | NULLABLE | Gallery grouping (e.g., "Factory", "Products") |
| is_active | boolean | DEFAULT true | Visibility toggle |
| sort_order | integer | DEFAULT 0 | Display ordering |
| created_at | timestamp | — | — |
| updated_at | timestamp | — | — |

### 1.6 `downloads`

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | bigint (PK) | auto-increment | — |
| title | varchar(255) | NOT NULL | Download title |
| slug | varchar(255) | UNIQUE, NOT NULL | URL-friendly identifier |
| description | text | NULLABLE | Description |
| file_path | varchar(255) | NOT NULL | Storage path |
| file_type | varchar(50) | NOT NULL | e.g., pdf, doc, xls |
| file_size | bigint | NULLABLE | Size in bytes |
| category | varchar(100) | NULLABLE | Grouping (e.g., "Brochures", "Certificates") |
| download_count | integer | DEFAULT 0 | Track popularity |
| is_active | boolean | DEFAULT true | Visibility toggle |
| sort_order | integer | DEFAULT 0 | Display ordering |
| created_at | timestamp | — | — |
| updated_at | timestamp | — | — |

### 1.7 `dealer_registrations`

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | bigint (PK) | auto-increment | — |
| name | varchar(255) | NOT NULL | Dealer / company name |
| email | varchar(255) | NOT NULL | Contact email |
| phone | varchar(20) | NOT NULL | Contact phone |
| company_name | varchar(255) | NULLABLE | Company / business name |
| address | text | NULLABLE | Full address |
| city | varchar(100) | NULLABLE | City |
| state | varchar(100) | NULLABLE | State / province |
| pincode | varchar(10) | NULLABLE | Postal / ZIP code |
| country | varchar(100) | DEFAULT 'India' | Country |
| gst_number | varchar(20) | NULLABLE | GST / tax ID |
| message | text | NULLABLE | Additional message |
| status | enum('pending','approved','rejected') | DEFAULT 'pending' | Review status |
| admin_notes | text | NULLABLE | Internal admin notes |
| created_at | timestamp | — | — |
| updated_at | timestamp | — | — |

### 1.8 `contact_inquiries`

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | bigint (PK) | auto-increment | — |
| name | varchar(255) | NOT NULL | Sender name |
| email | varchar(255) | NOT NULL | Sender email |
| phone | varchar(20) | NULLABLE | Sender phone |
| subject | varchar(255) | NOT NULL | Inquiry subject |
| message | text | NOT NULL | Inquiry body |
| status | enum('new','read','replied','archived') | DEFAULT 'new' | Processing status |
| admin_notes | text | NULLABLE | Internal notes |
| created_at | timestamp | — | — |
| updated_at | timestamp | — | — |

### 1.9 `website_settings`

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | bigint (PK) | auto-increment | — |
| key | varchar(255) | UNIQUE, NOT NULL | Setting key (e.g., "site_name") |
| value | text | NULLABLE | Setting value |
| type | enum('text','textarea','image','boolean','json') | DEFAULT 'text' | Value type |
| group | varchar(100) | DEFAULT 'general' | Grouping (e.g., "general", "seo", "social") |
| created_at | timestamp | — | — |
| updated_at | timestamp | — | — |

---

## 2. ER Diagram Description

### 2.1 Visual ER Diagram

```
┌─────────────────────┐         ┌─────────────────────────┐
│       users         │         │      categories          │
│─────────────────────│         │─────────────────────────│
│ id            (PK)  │         │ id                 (PK) │
│ name               │         │ name                    │
│ email              │         │ slug              (UQ)  │
│ email_verified_at  │         │ description             │
│ password           │         │ image                   │
│ role               │         │ sort_order              │
│ avatar             │         │ is_active               │
│ remember_token     │         │ meta_title              │
│ created_at         │         │ meta_description        │
│ updated_at         │         │ created_at              │
└─────────────────────┘         │ updated_at              │
                                └────────────┬────────────┘
  [Admin manages all CMS content]            │
                                             │ 1
                                             │
                                             │ N
                                ┌────────────┴────────────┐
                                │       products           │
                                │─────────────────────────│
                                │ id                 (PK) │
                                │ name                    │
                                │ slug              (UQ)  │
                                │ category_id       (FK)  │──→ categories.id
                                │ short_description       │
                                │ description             │
                                │ composition             │
                                │ benefits                │
                                │ dosage                  │
                                │ packing                 │
                                │ mrp                     │
                                │ status                  │
                                │ meta_title              │
                                │ meta_description        │
                                │ sort_order              │
                                │ created_at              │
                                │ updated_at              │
                                └────────────┬────────────┘
                                             │ 1
                                             │
                                             │ N
                                ┌────────────┴────────────┐
                                │    product_images        │
                                │─────────────────────────│
                                │ id                 (PK) │
                                │ product_id         (FK) │──→ products.id
                                │ image_path               │
                                │ alt_text                 │
                                │ is_primary               │
                                │ sort_order               │
                                │ created_at               │
                                │ updated_at               │
                                └─────────────────────────┘

┌─────────────────────┐   ┌─────────────────────┐   ┌──────────────────────────┐
│     galleries       │   │     downloads       │   │   dealer_registrations   │
│─────────────────────│   │─────────────────────│   │──────────────────────────│
│ id             (PK) │   │ id             (PK) │   │ id                  (PK) │
│ title               │   │ title               │   │ name                     │
│ slug          (UQ)  │   │ slug          (UQ)  │   │ email                    │
│ description         │   │ description         │   │ phone                    │
│ image_path          │   │ file_path           │   │ company_name             │
│ thumbnail_path      │   │ file_type           │   │ address                  │
│ category            │   │ file_size           │   │ city                     │
│ is_active           │   │ category            │   │ state                    │
│ sort_order          │   │ download_count      │   │ pincode                  │
│ created_at          │   │ is_active           │   │ country                  │
│ updated_at          │   │ sort_order          │   │ gst_number               │
└─────────────────────┘   │ created_at          │   │ message                  │
                          │ updated_at          │   │ status                   │
                          └─────────────────────┘   │ admin_notes              │
                                                    │ created_at               │
┌─────────────────────┐                             │ updated_at               │
│ contact_inquiries   │                             └──────────────────────────┘
│─────────────────────│
│ id             (PK) │   ┌─────────────────────┐
│ name                │   │  website_settings    │
│ email               │   │─────────────────────│
│ phone               │   │ id             (PK) │
│ subject             │   │ key            (UQ) │
│ message             │   │ value               │
│ status              │   │ type                │
│ admin_notes         │   │ group               │
│ created_at          │   │ created_at          │
│ updated_at          │   │ updated_at          │
└─────────────────────┘   └─────────────────────┘
```

### 2.2 Relationships Summary

| Parent | Child | Type | FK Column | On Delete |
|---|---|---|---|---|
| categories | products | One-to-Many | products.category_id | Restrict |
| products | product_images | One-to-Many | product_images.product_id | Cascade |

### 2.3 Key Design Decisions

- **No polymorphic relationships** — keeps queries simple and performant for a corporate site.
- **`website_settings` uses key-value pattern** — flexible for adding new settings without schema migrations.
- **`dealer_registrations` and `contact_inquiries` are standalone** — no FK to `users` since they originate from public-facing forms.
- **Soft deletes** are NOT included in the initial schema but can be added via the `SoftDeletes` trait when needed.
- **`product_images` is a separate table** (not JSON column) to support multiple images with ordering and a primary flag.
- **Enum status fields** enforce data integrity at the database level.

---

## 3. Route Structure

### 3.1 Public Website Routes

| Method | URI | Controller@Method | Route Name | Description |
|---|---|---|---|---|
| GET | `/` | HomeController@index | `home` | Homepage |
| GET | `/about` | AboutController@index | `about` | About Us page |
| GET | `/products` | ProductController@index | `products.index` | Product listing (grouped by category) |
| GET | `/products/{product:slug}` | ProductController@show | `products.show` | Product detail page |
| GET | `/dealer-network` | DealerController@index | `dealer.index` | Dealer network page + form |
| POST | `/dealer-network` | DealerController@store | `dealer.store` | Submit dealer registration |
| GET | `/gallery` | GalleryController@index | `gallery.index` | Gallery grid page |
| GET | `/downloads` | DownloadController@index | `downloads.index` | Downloads listing |
| GET | `/downloads/{download:slug}/file` | DownloadController@download | `downloads.file` | File download + counter increment |
| GET | `/contact` | ContactController@index | `contact.index` | Contact page + form |
| POST | `/contact` | ContactController@store | `contact.store` | Submit contact inquiry |

### 3.2 Admin CMS Routes (Prefix: `/admin`)

| Method | URI | Controller@Method | Route Name | Description |
|---|---|---|---|---|
| GET | `/admin/dashboard` | AdminDashboardController@index | `admin.dashboard` | Admin dashboard |
| **Categories** | | | | |
| GET | `/admin/categories` | AdminCategoryController@index | `admin.categories.index` | List categories |
| GET | `/admin/categories/create` | AdminCategoryController@create | `admin.categories.create` | Create form |
| POST | `/admin/categories` | AdminCategoryController@store | `admin.categories.store` | Store category |
| GET | `/admin/categories/{category}` | AdminCategoryController@show | `admin.categories.show` | View category |
| GET | `/admin/categories/{category}/edit` | AdminCategoryController@edit | `admin.categories.edit` | Edit form |
| PUT/PATCH | `/admin/categories/{category}` | AdminCategoryController@update | `admin.categories.update` | Update category |
| DELETE | `/admin/categories/{category}` | AdminCategoryController@destroy | `admin.categories.destroy` | Delete category |
| **Products** | | | | |
| GET | `/admin/products` | AdminProductController@index | `admin.products.index` | List products |
| GET | `/admin/products/create` | AdminProductController@create | `admin.products.create` | Create form |
| POST | `/admin/products` | AdminProductController@store | `admin.products.store` | Store product |
| GET | `/admin/products/{product}` | AdminProductController@show | `admin.products.show` | View product |
| GET | `/admin/products/{product}/edit` | AdminProductController@edit | `admin.products.edit` | Edit form |
| PUT/PATCH | `/admin/products/{product}` | AdminProductController@update | `admin.products.update` | Update product |
| DELETE | `/admin/products/{product}` | AdminProductController@destroy | `admin.products.destroy` | Delete product |
| **Product Images** (Nested under Products) | | | | |
| GET | `/admin/products/{product}/images/create` | AdminProductImageController@create | `admin.products.images.create` | Add image form |
| POST | `/admin/products/{product}/images` | AdminProductImageController@store | `admin.products.images.store` | Store image |
| GET | `/admin/products/{product}/images/{image}/edit` | AdminProductImageController@edit | `admin.products.images.edit` | Edit image |
| PUT/PATCH | `/admin/products/{product}/images/{image}` | AdminProductImageController@update | `admin.products.images.update` | Update image |
| DELETE | `/admin/products/{product}/images/{image}` | AdminProductImageController@destroy | `admin.products.images.destroy` | Delete image |
| **Downloads** | | | | |
| GET | `/admin/downloads` | AdminDownloadController@index | `admin.downloads.index` | List downloads |
| GET | `/admin/downloads/create` | AdminDownloadController@create | `admin.downloads.create` | Create form |
| POST | `/admin/downloads` | AdminDownloadController@store | `admin.downloads.store` | Store download |
| GET | `/admin/downloads/{download}` | AdminDownloadController@show | `admin.downloads.show` | View download |
| GET | `/admin/downloads/{download}/edit` | AdminDownloadController@edit | `admin.downloads.edit` | Edit form |
| PUT/PATCH | `/admin/downloads/{download}` | AdminDownloadController@update | `admin.downloads.update` | Update download |
| DELETE | `/admin/downloads/{download}` | AdminDownloadController@destroy | `admin.downloads.destroy` | Delete download |
| **Gallery** | | | | |
| GET | `/admin/gallery` | AdminGalleryController@index | `admin.gallery.index` | List gallery items |
| GET | `/admin/gallery/create` | AdminGalleryController@create | `admin.gallery.create` | Create form |
| POST | `/admin/gallery` | AdminGalleryController@store | `admin.gallery.store` | Store gallery item |
| GET | `/admin/gallery/{gallery}` | AdminGalleryController@show | `admin.gallery.show` | View gallery item |
| GET | `/admin/gallery/{gallery}/edit` | AdminGalleryController@edit | `admin.gallery.edit` | Edit form |
| PUT/PATCH | `/admin/gallery/{gallery}` | AdminGalleryController@update | `admin.gallery.update` | Update gallery item |
| DELETE | `/admin/gallery/{gallery}` | AdminGalleryController@destroy | `admin.gallery.destroy` | Delete gallery item |
| **Dealer Registrations** | | | | |
| GET | `/admin/dealers` | AdminDealerController@index | `admin.dealers.index` | List registrations |
| GET | `/admin/dealers/{dealer}` | AdminDealerController@show | `admin.dealers.show` | View registration |
| PUT/PATCH | `/admin/dealers/{dealer}` | AdminDealerController@update | `admin.dealers.update` | Update status |
| **Contact Inquiries** | | | | |
| GET | `/admin/inquiries` | AdminInquiryController@index | `admin.inquiries.index` | List inquiries |
| GET | `/admin/inquiries/{inquiry}` | AdminInquiryController@show | `admin.inquiries.show` | View inquiry |
| PUT/PATCH | `/admin/inquiries/{inquiry}` | AdminInquiryController@update | `admin.inquiries.update` | Update status |
| **Website Settings** | | | | |
| GET | `/admin/settings` | AdminSettingController@index | `admin.settings.index` | Settings page |
| PUT | `/admin/settings` | AdminSettingController@update | `admin.settings.update` | Update settings |
| **Admin Profile** | | | | |
| GET | `/admin/profile` | AdminProfileController@edit | `admin.profile.edit` | Edit profile |
| PUT | `/admin/profile` | AdminProfileController@update | `admin.profile.update` | Update profile |

### 3.3 Authentication Routes (Breeze — unchanged)

Handled by `routes/auth.php` — login, register, password reset, email verification, logout.

### 3.4 Route Middleware Stack

| Group | Middleware | Description |
|---|---|---|
| Public Website | `web` | Standard web middleware (session, CSRF, etc.) |
| Admin CMS | `web`, `auth`, `admin` | Requires authenticated admin user |
| Auth Pages | `web`, `guest` | Only accessible to guests |

---

## 4. Folder Structure

### 4.1 Complete Project Structure

```
vetfass-erp/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Controller.php                    # Base controller
│   │   │   │
│   │   │   ├── Admin/                            # ── Admin CMS Controllers ──
│   │   │   │   ├── AdminDashboardController.php
│   │   │   │   ├── AdminCategoryController.php
│   │   │   │   ├── AdminProductController.php
│   │   │   │   ├── AdminProductImageController.php
│   │   │   │   ├── AdminDownloadController.php
│   │   │   │   ├── AdminGalleryController.php
│   │   │   │   ├── AdminDealerController.php
│   │   │   │   ├── AdminInquiryController.php
│   │   │   │   ├── AdminSettingController.php
│   │   │   │   └── AdminProfileController.php
│   │   │   │
│   │   │   ├── Auth/                             # ── Breeze Auth Controllers ──
│   │   │   │   ├── AuthenticatedSessionController.php
│   │   │   │   ├── ConfirmablePasswordController.php
│   │   │   │   ├── EmailVerificationNotificationController.php
│   │   │   │   ├── EmailVerificationPromptController.php
│   │   │   │   ├── NewPasswordController.php
│   │   │   │   ├── PasswordController.php
│   │   │   │   ├── PasswordResetLinkController.php
│   │   │   │   ├── RegisteredUserController.php
│   │   │   │   └── VerifyEmailController.php
│   │   │   │
│   │   │   └── Frontend/                         # ── Public Website Controllers ──
│   │   │       ├── HomeController.php
│   │   │       ├── AboutController.php
│   │   │       ├── ProductController.php
│   │   │       ├── DealerController.php
│   │   │       ├── GalleryController.php
│   │   │       ├── DownloadController.php
│   │   │       └── ContactController.php
│   │   │
│   │   ├── Middleware/
│   │   │   ├── AdminMiddleware.php                # Redirects non-admin users
│   │   │   └── RedirectIfAuthenticated.php        # (existing Breeze)
│   │   │
│   │   └── Requests/                             # ── Form Request Validation ──
│   │       ├── Admin/
│   │       │   ├── CategoryRequest.php            # Create + Update validation
│   │       │   ├── ProductRequest.php             # Create + Update validation
│   │       │   ├── ProductImageRequest.php
│   │       │   ├── DownloadRequest.php
│   │       │   ├── GalleryRequest.php
│   │       │   ├── SettingRequest.php
│   │       │   └── ProfileRequest.php
│   │       │
│   │       └── Frontend/
│   │           ├── DealerRegistrationRequest.php
│   │           └── ContactInquiryRequest.php
│   │
│   ├── Models/
│   │   ├── User.php                              # Extended with role, avatar
│   │   ├── Category.php
│   │   ├── Product.php
│   │   ├── ProductImage.php
│   │   ├── Gallery.php
│   │   ├── Download.php
│   │   ├── DealerRegistration.php
│   │   ├── ContactInquiry.php
│   │   └── WebsiteSetting.php
│   │
│   ├── Services/                                 # ── Service Layer ──
│   │   ├── CategoryService.php
│   │   ├── ProductService.php
│   │   ├── ProductImageService.php
│   │   ├── DownloadService.php
│   │   ├── GalleryService.php
│   │   ├── DealerService.php
│   │   ├── InquiryService.php
│   │   ├── SettingService.php
│   │   └── FileUploadService.php                 # Shared file upload logic
│   │
│   ├── Repositories/                             # ── Repository Pattern ──
│   │   ├── Contracts/                            # ── Interfaces ──
│   │   │   ├── CategoryRepositoryInterface.php
│   │   │   ├── ProductRepositoryInterface.php
│   │   │   ├── ProductImageRepositoryInterface.php
│   │   │   ├── DownloadRepositoryInterface.php
│   │   │   ├── GalleryRepositoryInterface.php
│   │   │   ├── DealerRegistrationRepositoryInterface.php
│   │   │   ├── ContactInquiryRepositoryInterface.php
│   │   │   └── WebsiteSettingRepositoryInterface.php
│   │   │
│   │   └── Eloquent/                             # ── Eloquent Implementations ──
│   │       ├── CategoryRepository.php
│   │       ├── ProductRepository.php
│   │       ├── ProductImageRepository.php
│   │       ├── DownloadRepository.php
│   │       ├── GalleryRepository.php
│   │       ├── DealerRegistrationRepository.php
│   │       ├── ContactInquiryRepository.php
│   │       └── WebsiteSettingRepository.php
│   │
│   ├── Providers/
│   │   ├── AppServiceProvider.php                # Bind repository interfaces
│   │   ├── AuthServiceProvider.php
│   │   └── RouteServiceProvider.php
│   │
│   └── View/
│       └── Components/                           # ── Blade Components ──
│           ├── Alert.php
│           ├── Breadcrumb.php
│           ├── Pagination.php
│           └── StatusBadge.php
│
├── bootstrap/
│   ├── app.php
│   ├── providers.php
│   └── cache/
│
├── config/                                       # (Existing Laravel configs)
│
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php      # (existing — modify for role, avatar)
│   │   ├── 0001_01_01_000001_create_cache_table.php      # (existing)
│   │   ├── 0001_01_01_000002_create_jobs_table.php       # (existing)
│   │   ├── 2026_06_16_000001_create_categories_table.php
│   │   ├── 2026_06_16_000002_create_products_table.php
│   │   ├── 2026_06_16_000003_create_product_images_table.php
│   │   ├── 2026_06_16_000004_create_galleries_table.php
│   │   ├── 2026_06_16_000005_create_downloads_table.php
│   │   ├── 2026_06_16_000006_create_dealer_registrations_table.php
│   │   ├── 2026_06_16_000007_create_contact_inquiries_table.php
│   │   └── 2026_06_16_000008_create_website_settings_table.php
│   │
│   ├── seeders/
│   │   ├── DatabaseSeeder.php
│   │   ├── UserSeeder.php                        # Default admin user
│   │   ├── CategorySeeder.php                    # Sample categories
│   │   └── WebsiteSettingSeeder.php              # Default settings
│   │
│   └── factories/
│       └── UserFactory.php                       # (existing)
│
├── public/
│   ├── css/
│   ├── js/
│   ├── images/
│   │   ├── logo/
│   │   └── uploads/                              # User-uploaded files (gitignored)
│   │       ├── products/
│   │       ├── categories/
│   │       ├── gallery/
│   │       ├── downloads/
│   │       └── avatars/
│   └── favicon.ico
│
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   ├── app.blade.php                     # Main layout (Breeze)
│   │   │   ├── guest.blade.php                   # Guest layout (Breeze)
│   │   │   ├── website.blade.php                 # Public website master layout
│   │   │   └── admin.blade.php                   # Admin CMS master layout
│   │   │
│   │   ├── components/                           # ── Reusable Blade Components ──
│   │   │   ├── alert.blade.php
│   │   │   ├── breadcrumb.blade.php
│   │   │   ├── card.blade.php
│   │   │   ├── empty-state.blade.php
│   │   │   ├── pagination.blade.php
│   │   │   ├── status-badge.blade.php
│   │   │   ├── modal.blade.php
│   │   │   ├── file-upload.blade.php
│   │   │   ├── search-input.blade.php
│   │   │   ├── data-table.blade.php
│   │   │   └── forms/
│   │   │       ├── input.blade.php
│   │   │       ├── textarea.blade.php
│   │   │       ├── select.blade.php
│   │   │       └── rich-textarea.blade.php
│   │   │
│   │   ├── website/                              # ── Public Website Pages ──
│   │   │   ├── home.blade.php
│   │   │   ├── about.blade.php
│   │   │   ├── products/
│   │   │   │   ├── index.blade.php
│   │   │   │   └── show.blade.php
│   │   │   ├── dealer/
│   │   │   │   └── index.blade.php
│   │   │   ├── gallery/
│   │   │   │   └── index.blade.php
│   │   │   ├── downloads/
│   │   │   │   └── index.blade.php
│   │   │   └── contact/
│   │   │       └── index.blade.php
│   │   │
│   │   ├── admin/                                # ── Admin CMS Pages ──
│   │   │   ├── dashboard.blade.php
│   │   │   ├── categories/
│   │   │   │   ├── index.blade.php
│   │   │   │   ├── create.blade.php
│   │   │   │   ├── edit.blade.php
│   │   │   │   └── show.blade.php
│   │   │   ├── products/
│   │   │   │   ├── index.blade.php
│   │   │   │   ├── create.blade.php
│   │   │   │   ├── edit.blade.php
│   │   │   │   └── show.blade.php
│   │   │   ├── downloads/
│   │   │   │   ├── index.blade.php
│   │   │   │   ├── create.blade.php
│   │   │   │   ├── edit.blade.php
│   │   │   │   └── show.blade.php
│   │   │   ├── gallery/
│   │   │   │   ├── index.blade.php
│   │   │   │   ├── create.blade.php
│   │   │   │   ├── edit.blade.php
│   │   │   │   └── show.blade.php
│   │   │   ├── dealers/
│   │   │   │   ├── index.blade.php
│   │   │   │   └── show.blade.php
│   │   │   ├── inquiries/
│   │   │   │   ├── index.blade.php
│   │   │   │   └── show.blade.php
│   │   │   ├── settings/
│   │   │   │   └── index.blade.php
│   │   │   └── profile/
│   │   │       └── edit.blade.php
│   │   │
│   │   └── auth/                                 # ── Breeze Auth Views ──
│   │       ├── login.blade.php
│   │       ├── register.blade.php
│   │       ├── forgot-password.blade.php
│   │       ├── reset-password.blade.php
│   │       ├── verify-email.blade.php
│   │       └── confirm-password.blade.php
│   │
│   ├── css/
│   │   └── app.css                               # Tailwind directives
│   │
│   └── js/
│       └── app.js                                # Alpine.js / JS entry
│
├── routes/
│   ├── web.php                                   # Public + Admin routes
│   ├── auth.php                                  # Breeze auth routes
│   └── console.php                               # Artisan console commands
│
├── storage/
│   └── app/
│       └── public/
│           └── uploads/                          # Uploaded files (symlinked)
│               ├── products/
│               ├── categories/
│               ├── gallery/
│               ├── downloads/
│               └── avatars/
│
├── tailwind.config.js
├── vite.config.js
├── composer.json
├── package.json
├── .env.example
├── phpunit.xml
└── ARCHITECTURE_PLAN.md                          # ← This document
```

### 4.2 Architecture Layers Diagram

```
┌─────────────────────────────────────────────────────────────────┐
│                        REQUEST FLOW                             │
│                                                                 │
│  Browser ──→ Route ──→ Middleware ──→ Controller ──→ Service     │
│                                                                 │
│                                                    Service      │
│                                                      │          │
│                                                      ▼          │
│                                                  Repository     │
│                                                      │          │
│                                                      ▼          │
│                                                   Eloquent      │
│                                                      │          │
│                                                      ▼          │
│                                                   MySQL DB      │
│                                                                 │
│  Controller ──→ Form Request (validation)                       │
│  Controller ──→ View + Blade Components (response)              │
└─────────────────────────────────────────────────────────────────┘
```

### 4.3 Directory Responsibilities

| Directory | Purpose |
|---|---|
| `Http/Controllers/Admin/` | Admin CMS controllers — handle admin CRUD operations |
| `Http/Controllers/Frontend/` | Public website controllers — serve public pages |
| `Http/Controllers/Auth/` | Breeze authentication controllers |
| `Http/Middleware/` | Custom middleware (admin role check, etc.) |
| `Http/Requests/Admin/` | Form request validation for admin modules |
| `Http/Requests/Frontend/` | Form request validation for public forms |
| `Models/` | Eloquent models with relationships, scopes, accessors |
| `Services/` | Business logic layer — orchestrates repositories |
| `Repositories/Contracts/` | Interfaces defining repository contracts |
| `Repositories/Eloquent/` | Eloquent implementations of repository interfaces |
| `Providers/` | Service container bindings (interfaces → implementations) |
| `View/Components/` | Blade component classes |
| `resources/views/website/` | Public-facing Blade templates |
| `resources/views/admin/` | Admin CMS Blade templates |
| `resources/views/components/` | Reusable Blade component templates |
| `resources/views/layouts/` | Master layout templates |
| `database/migrations/` | Database schema migrations |
| `database/seeders/` | Seed data for development/production |

---

## 5. Development Roadmap

### Phase 1: Foundation & Setup (Days 1–3)

| # | Task | Details | Est. |
|---|---|---|---|
| 1.1 | **Extend Users Migration** | Add `role` (enum) and `avatar` columns to the existing users migration | 0.5h |
| 1.2 | **Create All Migrations** | Generate migrations for `categories`, `products`, `product_images`, `galleries`, `downloads`, `dealer_registrations`, `contact_inquiries`, `website_settings` | 2h |
| 1.3 | **Run Migrations & Verify** | `php artisan migrate` — verify all tables created correctly | 0.5h |
| 1.4 | **Create Eloquent Models** | All 8 models with `$fillable`, `$casts`, `$dates` properties | 2h |
| 1.5 | **Define Model Relationships** | `Category hasMany Product`, `Product hasMany ProductImage`, etc. | 1.5h |
| 1.6 | **Define Scopes** | `scopeActive()`, `scopeByCategory()`, `scopeOrdered()`, etc. | 1h |
| 1.7 | **Create Seeders** | `UserSeeder` (default admin), `CategorySeeder`, `WebsiteSettingSeeder` | 1h |
| 1.8 | **Run Seeders & Verify** | `php artisan db:seed` — verify data | 0.5h |

**Deliverable:** Database fully migrated and seeded with sample data.

---

### Phase 2: Architecture Layer (Days 4–6)

| # | Task | Details | Est. |
|---|---|---|---|
| 2.1 | **Create Repository Interfaces** | Define contracts for all 8 repositories in `Repositories/Contracts/` | 2h |
| 2.2 | **Implement Eloquent Repositories** | Implement all interfaces in `Repositories/Eloquent/` | 4h |
| 2.3 | **Register Repository Bindings** | Bind interfaces to implementations in `AppServiceProvider` | 0.5h |
| 2.4 | **Create Service Layer** | All 8 service classes + `FileUploadService` in `Services/` | 4h |
| 2.5 | **Create AdminMiddleware** | Role-based access check (`admin` role required) | 0.5h |
| 2.6 | **Register Middleware** | Register `admin` middleware alias in `bootstrap/app.php` | 0.5h |

**Deliverable:** Clean architecture layers wired and ready for controllers.

---

### Phase 3: Admin CMS — Core Modules (Days 7–14)

| # | Task | Details | Est. |
|---|---|---|---|
| 3.1 | **Admin Layout** | Create `layouts/admin.blade.php` — sidebar nav, header, footer | 3h |
| 3.2 | **Admin Dashboard** | Stats cards (total products, categories, inquiries, dealers) | 2h |
| 3.3 | **Category CRUD** | Controller + FormRequest + Views (index, create, edit, show) | 3h |
| 3.4 | **Product CRUD** | Controller + FormRequest + Views — includes category dropdown, status | 4h |
| 3.5 | **Product Images CRUD** | Nested resource — multiple image upload, primary flag, ordering | 3h |
| 3.6 | **Downloads CRUD** | Controller + FormRequest + Views — file upload, file type detection | 3h |
| 3.7 | **Gallery CRUD** | Controller + FormRequest + Views — image + thumbnail upload | 3h |
| 3.8 | **Dealer Registrations** | Read-only list + show + status update (approve/reject) | 2h |
| 3.9 | **Contact Inquiries** | Read-only list + show + status update (new/read/replied/archived) | 2h |
| 3.10 | **Website Settings** | Key-value settings page — grouped form (general, SEO, social) | 2h |
| 3.11 | **Admin Profile** | Edit name, email, password, avatar | 1.5h |
| 3.12 | **File Upload Service** | Shared service for image/file uploads with validation & storage | 2h |

**Deliverable:** Fully functional admin CMS with all 9 modules.

---

### Phase 4: Public Website (Days 15–19)

| # | Task | Details | Est. |
|---|---|---|---|
| 4.1 | **Website Layout** | Create `layouts/website.blade.php` — header, nav, footer, responsive | 4h |
| 4.2 | **Homepage** | Hero section, featured products, about teaser, CTA sections | 4h |
| 4.3 | **About Us Page** | Company info, mission/vision, team section | 2h |
| 4.4 | **Products Index** | Category-filtered product grid with search | 2h |
| 4.5 | **Product Detail** | Full product info with image gallery, composition, benefits, dosage | 3h |
| 4.6 | **Dealer Network Page** | Registration form + info about dealer program | 2h |
| 4.7 | **Gallery Page** | Masonry / grid gallery with category filter, lightbox | 3h |
| 4.8 | **Downloads Page** | File listing with category filter, download buttons + counter | 2h |
| 4.9 | **Contact Us Page** | Contact form + company info + map embed | 2h |

**Deliverable:** All 8 public-facing pages complete and responsive.

---

### Phase 5: Authentication & Authorization (Days 20–21)

| # | Task | Details | Est. |
|---|---|---|---|
| 5.1 | **Configure Breeze Routes** | Redirect admin login to `/admin/dashboard` on success | 0.5h |
| 5.2 | **Admin Authorization** | Verify `AdminMiddleware` protects all admin routes | 1h |
| 5.3 | **Role-Based Views** | Conditionally show/hide UI elements based on user role | 1h |
| 5.4 | **Password Policies** | Enforce strong passwords, account lockout after failed attempts | 1h |
| 5.5 | **Email Verification** | Ensure email verification flow works for admin users | 0.5h |

**Deliverable:** Secure authentication and authorization system.

---

### Phase 6: SEO & Performance (Days 22–23)

| # | Task | Details | Est. |
|---|---|---|---|
| 6.1 | **Meta Tags** | Dynamic `<title>`, `<meta description>`, Open Graph tags per page | 2h |
| 6.2 | **Sitemap Generation** | Auto-generate `sitemap.xml` from products, categories, pages | 1.5h |
| 6.3 | **Image Optimization** | Compress uploads, generate thumbnails, implement lazy loading | 2h |
| 6.4 | **Route Model Caching** | Use route-model binding with `slug` for SEO-friendly URLs | 1h |
| 6.5 | **Query Optimization** | Eager loading (`with()`), database indexing, pagination | 1.5h |

**Deliverable:** SEO-optimized and performant website.

---

### Phase 7: Testing & QA (Days 24–26)

| # | Task | Details | Est. |
|---|---|---|---|
| 7.1 | **Unit Tests** | Repository and Service layer unit tests | 4h |
| 7.2 | **Feature Tests** | Controller tests for all CRUD operations | 4h |
| 7.3 | **Form Validation Tests** | Verify all FormRequest validations work correctly | 2h |
| 7.4 | **Browser Testing** | Manual cross-browser testing (Chrome, Firefox, Safari, Edge) | 2h |
| 7.5 | **Responsive Testing** | Mobile, tablet, desktop responsive verification | 2h |
| 7.6 | **Bug Fixes** | Address all issues found during testing | 4h |

**Deliverable:** Thoroughly tested, bug-free application.

---

### Phase 8: Deployment & Launch (Days 27–28)

| # | Task | Details | Est. |
|---|---|---|---|
| 8.1 | **Environment Configuration** | `.env` setup for production (DB, mail, storage, etc.) | 1h |
| 8.2 | **Asset Build** | `npm run build` — compile and minify CSS/JS | 0.5h |
| 8.3 | **Storage Link** | `php artisan storage:link` — symlink public storage | 0.5h |
| 8.4 | **Cache Optimization** | `php artisan config:cache`, `route:cache`, `view:cache` | 0.5h |
| 8.5 | **Database Migration** | Run production migrations and seeders | 0.5h |
| 8.6 | **Server Setup** | Configure web server (Apache/Nginx), PHP-FPM, SSL | 2h |
| 8.7 | **Final Smoke Test** | End-to-end verification on production server | 1h |

**Deliverable:** Production-deployed, fully operational website.

---

## Appendix A: Key Architectural Patterns

### A.1 Repository Pattern Flow

```
Controller → Service → Repository Interface → Eloquent Repository → Model → Database
```

**Why:** Decouples business logic from data access. Makes testing easier (mock repositories). Allows switching ORM implementations without affecting service/controller code.

### A.2 Service Layer Responsibilities

| Service | Responsibility |
|---|---|
| `CategoryService` | CRUD orchestration, slug generation, reordering |
| `ProductService` | CRUD orchestration, status management, category assignment |
| `ProductImageService` | Image upload, reorder, set primary, delete |
| `DownloadService` | File upload, download counting, type detection |
| `GalleryService` | Image upload, thumbnail generation, category filtering |
| `DealerService` | Registration processing, status updates |
| `InquiryService` | Inquiry processing, status workflow |
| `SettingService` | Grouped settings CRUD, cache management |
| `FileUploadService` | Shared file upload, validation, path generation, deletion |

### A.3 Eloquent Relationships Code Reference

```php
// Category
class Category extends Model {
    public function products(): HasMany { ... }
}

// Product
class Product extends Model {
    public function category(): BelongsTo { ... }
    public function images(): HasMany { ... }
}

// ProductImage
class ProductImage extends Model {
    public function product(): BelongsTo { ... }
}
```

### A.4 Form Request Pattern

```php
// Single FormRequest handles both create & update
class ProductRequest extends FormRequest {
    public function rules(): array {
        $productId = $this->route('product')?->id;
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:products,slug,' . $productId],
            'category_id' => ['required', 'exists:categories,id'],
            // ... other rules
        ];
    }
}
```

### A.5 Standard Controller Method Flow

```
1. Receive request
2. Authorize (via FormRequest)
3. Validate input (via FormRequest)
4. Delegate to Service
5. Service calls Repository
6. Return response (view/redirect/JSON)
```

---

## Appendix B: Default Website Settings

| Key | Default Value | Group | Type |
|---|---|---|---|
| site_name | VETFASS | general | text |
| site_tagline | Veterinary Pharmaceutical Excellence | general | text |
| site_logo | (path) | general | image |
| site_favicon | (path) | general | image |
| site_email | info@vetfass.com | general | text |
| site_phone | +91-XXXXXXXXXX | general | text |
| site_address | (full address) | general | textarea |
| meta_title | VETFASS - Official Website | seo | text |
| meta_description | VETFASS veterinary pharmaceutical products... | seo | textarea |
| meta_keywords | veterinary, pharmaceutical, animal health | seo | textarea |
| facebook_url | (URL) | social | text |
| instagram_url | (URL) | social | text |
| twitter_url | (URL) | social | text |
| linkedin_url | (URL) | social | text |
| youtube_url | (URL) | social | text |
| footer_text | © 2026 VETFASS. All rights reserved. | general | text |
| google_maps_embed | (iframe src) | general | textarea |

---

## Appendix C: Seed Data Examples

### Categories

| Name | Slug | Description |
|---|---|---|
| Veterinary Feed Supplements | veterinary-feed-supplements | Premium feed supplements for livestock |
| Animal Health Products | animal-health-products | Healthcare products for animals |
| Pet Care Products | pet-care-products | Products for pet health and wellness |
| Veterinary Equipment | veterinary-equipment | Professional veterinary equipment |

### Admin User

| Field | Value |
|---|---|
| Name | Admin |
| Email | admin@vetfass.com |
| Password | password (hashed) |
| Role | admin |

---

*End of Architecture Plan*
# Public Folder Structure & Linking Map

## Current Status ✓

### Symbolic Links (Already Configured)
| Link | Target | Purpose |
|------|--------|---------|
| `public/storage` → | `storage/app/public` | User-uploaded files (rooms, etc.) |

**Link Type:** Windows Junction  
**Status:** ✅ Properly linked and functional

---

## Public Folder Contents

### 📁 Directories

#### User-Facing Assets
- **`asset/`** - User assets folder (CSS, JS, images, etc.)
- **`css/`** - Stylesheet files
- **`js/`** - JavaScript files
- **`img/`** - Image assets
- **`lib/`** - Library files
- **`scss/`** - SCSS source files
- **`docs/`** - Documentation files

#### Admin-Only (DO NOT MODIFY)
- **`assets/`** - ⚠️ **ADMIN ASSETS ONLY** - Used by admin dashboard, do NOT link for user access

#### Dependencies
- **`vendor/`** - Third-party vendor files
- **`storage/` (SYMLINK)** - User-generated/uploaded files

---

### 📄 Root Files

| File | Purpose |
|------|---------|
| `index.php` | Laravel application entry point |
| `.htaccess` | Apache configuration (URL rewriting) |
| `robots.txt` | Search engine crawling rules |
| `favicon.ico` | Browser tab icon |

---

## Linking Summary

✅ **Storage Link:** Already configured correctly
- Public can access: `/storage/rooms/`, `/storage/uploads/`, etc.
- Mapped to: `storage/app/public/`

✅ **Static Assets:** Directly accessible in public folder
- No linking needed for `asset/`, `css/`, `js/`, `img/`, etc.

⚠️ **Admin Assets:** Separate from user assets
- `assets/` folder isolated for admin dashboard only
- User requests should use `asset/` folder instead

---

## Access URLs

- User assets: `https://yourdomain.com/asset/...`
- Storage files: `https://yourdomain.com/storage/...`
- Admin assets: `https://yourdomain.com/assets/...` (admin only)

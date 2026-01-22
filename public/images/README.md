# TenantBox Image Assets Organization

## 📁 Folder Structure

```
public/
├── images/
│   ├── seo/
│   │   ├── og-image.jpg          (1200x630px) - Social sharing
│   │   └── screenshot.jpg        (1200x800px) - App screenshot
│   └── logo.png                  (512x512px)  - Main logo
│
├── favicon.ico                   (Multi-size)
├── apple-touch-icon.png          (180x180px)
├── favicon-32x32.png             (32x32px)
└── favicon-16x16.png             (16x16px)
```

---

## 🎨 Required Images

### 1. SEO Images (`public/images/seo/`)

#### og-image.jpg
- **Size:** 1200x630 pixels
- **Format:** JPG (optimized, <200KB)
- **Purpose:** Facebook, LinkedIn, WhatsApp sharing
- **Content:**
  - TenantBox logo
  - Tagline: "Modern Rental Property Management"
  - 2-3 key features with icons
  - Brand color: #2563eb

#### screenshot.jpg
- **Size:** 1200x800 pixels (or larger)
- **Format:** JPG
- **Purpose:** App preview in search results
- **Content:** Dashboard screenshot or app interface

---

### 2. Logo (`public/images/`)

#### logo.png
- **Size:** 512x512 pixels
- **Format:** PNG with transparency
- **Purpose:** JSON-LD structured data, general use
- **Content:** TenantBox logo on transparent background

---

### 3. Favicons (`public/`)

#### favicon.ico
- **Sizes:** 16x16, 32x32, 48x48 (multi-size)
- **Format:** ICO
- **Purpose:** Browser tab icon

#### apple-touch-icon.png
- **Size:** 180x180 pixels
- **Format:** PNG
- **Purpose:** iOS home screen icon

#### favicon-32x32.png
- **Size:** 32x32 pixels
- **Format:** PNG
- **Purpose:** Modern browsers

#### favicon-16x16.png
- **Size:** 16x16 pixels
- **Format:** PNG
- **Purpose:** Browser tab (small)

---

## 🛠️ How to Create

### Option 1: Use Canva (Recommended)
1. Go to canva.com
2. Create custom size: 1200x630px
3. Design with TenantBox branding
4. Export as JPG
5. Save to appropriate folder

### Option 2: Use Figma
1. Create new frame: 1200x630px
2. Design your image
3. Export as JPG/PNG
4. Save to folder

### Option 3: Use Favicon Generator
For favicons, use: https://realfavicongenerator.net/
1. Upload your logo (512x512px)
2. Customize settings
3. Download package
4. Extract to `public/` folder

---

## 📝 Design Guidelines

### OG Image Design
```
┌─────────────────────────────────────┐
│  [TenantBox Logo]                   │
│                                     │
│  Modern Rental Property Management │
│                                     │
│  ✓ Tenant Management                │
│  ✓ Payment Tracking                 │
│  ✓ Automated Reminders              │
│                                     │
│  tenantbox.site                     │
└─────────────────────────────────────┘
```

### Color Scheme
- **Primary:** #2563eb (Blue)
- **Background:** White or light gradient
- **Text:** Dark gray (#1f2937)

---

## ✅ Checklist

- [ ] Create `public/images/seo/` folder
- [ ] Create `public/images/` folder
- [ ] Design og-image.jpg (1200x630px)
- [ ] Create screenshot.jpg
- [ ] Create logo.png (512x512px)
- [ ] Generate favicon package
- [ ] Place all files in correct folders
- [ ] Test social sharing preview
- [ ] Verify all images load correctly

---

## 🔗 Updated References

All image paths have been updated to use organized structure:

**Welcome.vue:**
- OG image: `/images/seo/og-image.jpg`
- Twitter image: `/images/seo/og-image.jpg`

**app.blade.php (JSON-LD):**
- Logo: `/images/logo.png`
- Screenshot: `/images/seo/screenshot.jpg`

**Favicon links:**
- Already pointing to root: `/favicon.ico`, etc.

---

## 🚀 Next Steps

1. Create the folders:
   ```bash
   mkdir public\images
   mkdir public\images\seo
   ```

2. Add your images to the folders

3. Test by viewing page source and checking image URLs

4. Use Facebook Debugger to test OG image:
   https://developers.facebook.com/tools/debug/

---

**Status:** ✅ Paths updated, ready for images

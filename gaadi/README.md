# AuctionPortal

Bank & Insurance vehicle auction portal (Gaadi-style UI) built with **plain PHP + MySQL**. No Laravel / Composer app required.

## Features

- One-click web installer (`install.php`)
- Admin: auctions, inventory (full form + images), live board, Excel/CSV upload, participants (all tabs), masters, post-auction QC / ACR / Normal Quote
- Buyer frontend: auctions, vehicle gallery, bidding, my account / wallet view
- Bid engine with increment rules, bid limits, auto-extend, cron closer + ACR mail

## Requirements

- PHP 8.0+ with PDO MySQL, mbstring, fileinfo
- MySQL 5.7+ / 8.x
- Apache (CyberPanel) or compatible; `mod_rewrite` optional
- For binary `.xls` inventory import: Python 3 + `xlrd` on the server, **or** upload CSV export of the template

## Install on CyberPanel / DigitalOcean

1. Upload this folder to your domain document root (or subdomain), e.g. `/home/user/public_html/gaadi2`
2. Ensure `config/`, `storage/`, `uploads/` are writable by the web user (`chmod 755` dirs, writable)
3. Open `https://your-domain.com/install.php`
4. Enter MySQL host/user/password/database, admin email & password
5. Click **Install AuctionPortal**
6. Login at `/admin/login.php`
7. Buyer site: `/public/index.php` (or site root `/` redirects after install)
8. **Delete or rename `install.php`** after success
9. Add cron (every minute):

```bash
* * * * * php /home/USER/public_html/gaadi2/cron.php >/dev/null 2>&1
```

## Cloudflare

- Bypass cache for `/admin/*`, dynamic PHP (`/public/index.php`), logged-in bidding
- Cache static CSS/JS aggressively
- After Phase 2 (R2): cache vehicle images aggressively via CDN; keep HTML/API no-cache for live bids
- SSL/TLS Flexible or Full as per your CyberPanel cert setup

## Hosting, images & costs (India-oriented)

Bottleneck at scale is almost always **images + database**, not PHP. Prefer Singapore / Bangalore region.

### Phase 1 — Start (first 3–6 months)

- **1× DigitalOcean Droplet** (or Lightsail): **4 vCPU / 8 GB RAM / 160 GB SSD**
- CyberPanel + MySQL on same box (this README flow)
- Cloudflare Free: DNS + SSL + static cache
- Cron every minute for auction close + optional nightly `scripts/backup_db.php`
- Image policy (built-in): WebP/JPEG max edge **~1280px**, thumb **~480px**, max **~30 photos/vehicle**, upload cap **~8 MB**

**Approx monthly (INR):** Droplet ₹3,500–5,500 + backups ₹700–1,200 + domain ≈ **₹4,500–7,000**. Budget **₹6,000–10,000/month** Year 1 with buffer. Fine for ~1–3k vehicles + moderate traffic.

### Phase 2 — Growth (when `uploads/` is 30–50 GB+ or galleries feel slow)

1. Set `storage_driver` to `r2` (or `s3`) in `config/config.php` — see `config/config.sample.php`
2. Fill `storage_endpoint`, `storage_bucket`, keys, and `storage_cdn_url`
3. New uploads go to object storage; DB keeps `file_path` / `thumb_path`
4. Optional: Managed MySQL when DB CPU spikes (**₹2,500–6,000**)

**Typical total:** **₹8,000–15,000 / month**. This is the single biggest “stay smooth” move.

### Phase 3 — Serious scale (not needed yet)

Load-balanced app servers, DB replicas, Redis for live board, async image/Excel workers. Roughly **₹25,000–80,000+/month**.

### Practical checklist

- Enable OPcache, PHP 8.2/8.3; indexes on `vehicles(auction_id,status)`, `vehicle_images(vehicle_id)`, `bids(vehicle_id)` (auto-applied on first boot via `SchemaOptimizeService`)
- List pages use **thumbnails**; detail gallery uses full resized images
- Avoid cheap shared hosting for production bidding
- Daily DB dump (`scripts/backup_db.php`) + weekly VPS snapshot; images on R2 = easier DR

| Stage | Monthly (approx INR) | When |
|---|---|---|
| MVP / soft launch | **5–8k** | Now |
| Growing inventory + CDN images | **8–15k** | Images 50GB+ / more buyers |
| Heavy concurrent auctions | **25k–80k+** | National scale |

**Best value path:** DigitalOcean/Vultr VPS + Cloudflare + later **R2 for photos**. Do not use “unlimited” shared hosting for this product.

## Local MAMP

1. Place project in `htdocs/gaadi2`
2. Start Apache + MySQL
3. Visit `http://localhost:8888/gaadi2/install.php` (port as per MAMP)
4. DB user often `root` / `root`

## Branding

Brand is **Gaadi Experts** (logo: `assets/img/logo-gaadi-experts.png`, domain [gaadiexperts.com](https://gaadiexperts.com/)).

Change via:
- `settings` table (`site_name`, `support_phone`)
- CSS variables in `assets/css/admin.css` and `front.css` (`--brand` / `--brand-orange`)
- Logo file path via `brand_logo_url()` in `app/helpers.php`

## Default roles

Created at install: `super_admin`. Additional staff users can be inserted into `users` table (`admin`, `qc`, `kam`, `bd`, `tl`, `staff`).

Seed also creates:
- Demo auction + live Mercedes sample vehicle (`MH12MR9072`)
- Demo buyer: mobile `9000000000` / email `demo.buyer@auctionportal.local` / password `Demo@123`

## Inventory Excel

Use the CarDekho-style template sheet `my work` (binary `.xls` supported natively — no Python/CSV needed).

**Auction flow:** Setup Auction → Next (ADD INVENTORY) → Upload Excel → important-columns preview table stays visible → Upload images per **Image Identifier**.

## Security notes

- CSRF tokens on POST forms
- Passwords hashed with `password_hash`
- Uploads directory blocks PHP execution via `.htaccess`
- No payment gateway (manual wallet credit/debit in admin, as planned)

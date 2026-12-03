# StitchEd Marketplace

StitchEd is a Laravel 12 + Inertia/Vue + Filament multi-vendor embroidery marketplace. Vendors submit embroidery designs and KYC details for admin review; buyers purchase approved files; Razorpay settles payments; commission is split into a vendor wallet ledger; and vendors request manually processed withdrawals.

## Stack

- Laravel 12, SQLite/MySQL compatible migrations
- Inertia.js + Vue 3 + Vite
- Filament 5 admin panel
- Spatie Laravel Permission roles and permissions
- Razorpay Checkout, signature verification and webhook settlement
- Private storage for embroidery and KYC files
- Individual design-file approval/rejection with vendor notifications and historical buyer downloads

## Local setup

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
npm run build
php artisan serve --host=127.0.0.1 --port=8091
```

Open [http://127.0.0.1:8091](http://127.0.0.1:8091). Run `php artisan storage:link` when using public cover uploads in a fresh environment.

## Demo accounts

All seeded demo accounts use password `password`:

| Role | Email | Entry point |
| --- | --- | --- |
| Admin | `admin@stitched.local` | `/admin` |
| Vendor | `studio@stitched.local` | `/login` then dashboard |
| Vendor | `atelier@stitched.local` | `/login` then dashboard |
| Buyer | `buyer@stitched.local` | `/login` then dashboard |

Change or remove these credentials before deploying publicly.

## Payments and settings

For local demonstration, checkout runs in guarded demo mode when Razorpay keys are absent. To enable live Razorpay:

1. Add `RAZORPAY_KEY`, `RAZORPAY_SECRET`, and `RAZORPAY_WEBHOOK_SECRET` to `.env`, or create `razorpay_key`, `razorpay_secret`, and `razorpay_webhook_secret` records under Filament → Platform Settings.
2. Configure Razorpay webhook URL as `/razorpay/webhook` and use the same webhook secret.
3. Configure mail and SMTP values under Platform Settings (`mail_mailer`, `mail_from_address`, `mail_from_name`, `mail_smtp_host`, `mail_smtp_port`, `mail_smtp_username`, `mail_smtp_password`, `mail_smtp_encryption`).
4. Set commissions under Commission Settings. Percentage and flat INR rules are supported, including category-specific rules.

Never commit live gateway or SMTP secrets.

## Main flows

- Buyer: browse/search/filter approved designs → open detail → checkout → Razorpay/demo capture → paid library → private downloads.
- Vendor: register → submit studio/KYC/bank details → upload DST/PES/JEF/other supported files → admin review → wallet credits after capture → request withdrawal.
- Admin: review vendors, KYC, designs and individual machine files; manage categories/users/settings/commissions/roles; inspect orders, payment transactions, webhook event history and wallet ledger; approve/reject withdrawals with controlled wallet reversal.

## Verification

```powershell
php artisan route:list
php artisan config:clear
php artisan test
php artisan config:cache
npm run build
```

The feature suite covers payment settlement idempotency, admin commissions, private downloads, rejected withdrawal refunds, versioned vendor files, individual file approval, review notifications, dynamic permissions, mail settings, and Razorpay webhook history. PHPUnit uses isolated in-memory SQLite and does not mutate the local seeded demo database.







# Nova Play

Responsive PHP 8.3 / Apache promotional website for Nova Play, deployed on Railway.

## Production infrastructure
- GitHub source: `raymartm805-boop/nova-play-website`
- Railway project: `Nova Play`
- Production app service: `nova-play-website`
- Database: Railway-managed PostgreSQL 18
- App health endpoint: `/health.php`
- Railway service URL: `https://nova-play-website-production.up.railway.app`
- Intended custom domain: `https://novagaming.ph`

## Features
- Responsive public landing page with mobile navigation.
- PostgreSQL-backed game catalogue and promotions.
- Search and category filters for public game listings.
- Accessible game-information dialogs.
- Administrator setup, login and logout.
- Admin content management for games and promotions.
- CSRF protection, session regeneration, password hashing and login throttling.
- Basic security headers, private library-path blocking, health endpoint and search metadata.
- Privacy and Terms starter notices that explicitly list operator completion requirements.

## First administrator setup
1. Open `/admin/setup.php` on the deployed website.
2. Create the first administrator using an email address and a unique password of at least 12 characters.
3. Setup closes automatically once the first administrator account is created.
4. Use `/admin/login.php` for subsequent sign-ins.
5. Keep the password private. There is no public visitor registration.

## Database
The app reads `DATABASE_URL` from Railway. Railway PostgreSQL schema is initialized automatically by `lib/bootstrap.php` on the first request. The initial catalogue and promotions are sample content; replace them in the admin dashboard with content you are authorized to publish.

## Scope and launch requirements
This is a promotional/content-only website. It does not implement player registration, wagering, deposits, withdrawals, payment processing, or real-money gaming. Do not add those functions without written regulatory classification and required authorizations.

Before commercial launch:
- Set the DNS records Railway displays for `novagaming.ph` at the domain registrar and wait for Railway ownership verification and TLS issuance.
- Confirm the registered operator identity, business address, contact details and applicable Philippine regulatory classification.
- Complete Privacy and Terms with the actual operator, contact, retention and dispute information, reviewed by qualified Philippine counsel.
- Replace illustrative catalogue entries with accurate, authorized provider/content information.
- Test all public and admin routes on the final custom domain and verify HTTPS.

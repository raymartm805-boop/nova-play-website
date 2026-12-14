# Nova Play

Responsive PHP 8.3 / Apache entertainment catalogue and member portal, deployed on Railway.

## Production infrastructure
- GitHub source: `raymartm805-boop/nova-play-website`
- Railway project: `Nova Play`
- Production app service: `nova-play-website`
- Database: Railway-managed PostgreSQL
- Health endpoint: `/health.php`
- Railway service URL: `https://nova-play-website-production.up.railway.app`
- Intended custom domain: `https://novagaming.ph`

## Implemented features
- Responsive public landing page and mobile navigation.
- PostgreSQL-backed public game catalogue and promotions.
- Game catalogue search, category filters and accessible information dialogs.
- First-admin setup, admin login/logout and content management.
- CSRF protection, session ID regeneration, password hashing and login throttling.
- Member registration and login using hashed passwords.
- Member profile, sign-out, and account creation date.
- One daily check-in per member, using Philippines local calendar date.
- Free non-cash points ledger and points activity history.
- Basic security headers, health endpoint, privacy and terms starter notices.

## Member portal
- Open `/member.php` to register or sign in.
- Passwords must be at least 12 characters.
- Daily check-in awards 10 promotional points once per Philippines calendar day.
- Points are non-cash, non-transferable and cannot be deposited, withdrawn, wagered or redeemed for cash.
- Financial transaction history is not available because no payment provider is connected.

## First administrator setup
1. Open `/admin/setup.php` on the deployed website.
2. Create the first administrator using an email address and a unique password of at least 12 characters.
3. Setup closes automatically once the account is created.
4. Use `/admin/login.php` for subsequent sign-ins.
5. Keep the password private.

## Database
The app reads `DATABASE_URL` from Railway. Database tables are initialized automatically by `lib/bootstrap.php`. The initial game catalogue and promotions are illustrative; replace them with accurate content you are authorized to publish.

## Not yet integrated / launch blockers
- No authorized Playtime or other game-provider API, provider credentials, game launch URLs, or playable game sessions.
- No GCash, Maya, QRPH, bank, deposit, withdrawal, or payment processing.
- No cash wallet, wagering, cash prizes, or financial transaction ledger.
- No email verification or password-reset email service.
- No verified operator details, final legal/privacy terms, or regulatory approval confirmation.
- The custom domain must pass Railway DNS ownership verification and TLS issuance before it is ready for public use.

Do not add real-money gaming, wagering, deposits or withdrawals without the written provider agreements, legal classification and authorizations required for the actual operator and jurisdiction. Do not publish sample game entries as real provider games.

## Commercial launch checklist
- Complete domain DNS records shown by Railway and confirm TLS is valid.
- Confirm operator identity, business address and support contact.
- Have qualified Philippine counsel review privacy, terms, consumer protection and regulatory classification.
- Obtain written provider authorization and integration documentation for any real games.
- Obtain approved payment-provider onboarding before enabling any money movement.
- Test registration, login, daily check-in, account logout, admin access and all public routes on the final domain.

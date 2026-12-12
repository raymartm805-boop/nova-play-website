# Nova Play

Responsive PHP promotional website for Nova Play, deployed as a public content/marketing site.

## Runtime and deployment
- PHP 8.3 with Apache; Dockerfile included.
- Railway service listens on container port 80.
- Health check endpoint: `/health.php`.
- Public service URL: Railway-generated `*.up.railway.app` domain.

## Website features
- Responsive landing page and mobile navigation.
- Searchable/filterable illustrative game catalogue.
- Game information popups.
- Promotional highlights, contact section, privacy notice and terms.
- Basic security headers and hidden-file/index protections.

## Important scope limits
This is a promotional/content website only. The game names and descriptions are illustrative placeholders, not live provider integrations. It does not implement player registration, wagering, deposits, withdrawals, payment processing, or real-money gaming.

There is currently no administrator dashboard or persistent content editor. Do not advertise those features as available. Add an admin system only after provisioning persistent storage and configuring strong credentials, CSRF protection, login rate limiting, audit logging and backups.

Before public launch, verify the operator/affiliate classification and required authorizations with PAGCOR and qualified Philippine counsel. Do not add real-money functionality without the required approvals.

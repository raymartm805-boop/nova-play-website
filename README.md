# Nova Play

Responsive PHP 8.3 / Apache promotional website for Nova Play.

## Current deployment
- GitHub source: `raymartm805-boop/nova-play-website`
- Railway project: `Nova Play`
- Production service listens on container port 80.
- Health endpoint: `/health.php`.

## Included
- Responsive landing page and mobile navigation.
- Search and category filtering for the illustrative catalogue.
- Accessible game information dialogs, keyboard Escape handling and reduced-motion support.
- Promotional highlights, About, Contact, Privacy and Terms pages.
- Basic security headers, hidden-file protections and health endpoint.
- Open Graph metadata and mobile theme color.

## Important limitations — not yet production launch ready
- Catalogue entries are illustrative placeholders, not live games or provider integrations.
- There is no administrator dashboard, user database, persistent content editor, contact form backend, or payment/wagering functionality.
- The Privacy and Terms pages are starter templates. They require the actual operator's legal identity, contact information, data retention details, processors, privacy rights and dispute process before launch.
- Custom domain `novagaming.ph` is attached in Railway, but DNS ownership verification and SSL issuance are pending.
- A successful Railway build/deploy does not by itself prove every public route has passed external browser testing.

## Compliance and security
This deployment is promotional/content-only. It does not implement player registration, wagering, deposits, withdrawals, payment processing, or real-money gaming. Do not add these functions without written regulatory classification and required authorizations. Confirm the operator/affiliate classification with PAGCOR and qualified Philippine counsel before commercial launch.

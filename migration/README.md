# WordPress migration preparation — NAMUNA BETHEL JYOTI CHURCH

This branch is a staging area for preparing a WordPress migration. The live `main` branch and current GitHub Pages site are intentionally unchanged.

## Source repository reviewed

- `index.html` — bilingual church website and song library
- `styles.css` — existing visual styling
- `app.js` — language toggle, song search, favorites/playlist, Romanization, auto-scroll and chord transposition
- `config.js` — placeholders for official YouTube, prayer, giving and calendar URLs
- `church-logo.png` — church identity asset
- PWA manifest and service worker files

## Content inventory

The current HTML contains 228 song entries:
- 27 Praise Songs
- 28 Worship Songs
- 144 Hymns
- 29 Chorus entries

Other sections include Home, livestream, sermon feature, events, prayer requests, announcements, pastor/leadership, giving, Bible reading and contact/social links.

## Migration approach

1. Keep GitHub Pages online as the source/backup until WordPress is complete.
2. Set up WordPress on a temporary host URL first; do not change DNS yet.
3. Create a church-approved WordPress theme and content structure.
4. Import only content the church owns or has permission to republish. Preserve each song's title, lyrics, scale, rhythm/time signature and chord notation where supplied.
5. Rebuild and test bilingual navigation, song search, playlists, Romanization, chord tools, sermons, events and forms.
6. Test mobile layouts, accessibility, backups, security and team editor roles.
7. Only after approval, connect the .org domain and Microsoft 365 email DNS records.

## Important safety checks

- No domain, hosting or paid add-on has been purchased.
- Domain availability has not yet been verified at a registrar checkout.
- No production DNS records have been changed.
- No changes have been made to the `main` branch.
- Verify church authorization/rights for all song lyrics, recordings, photos and Bible translations before republishing.
- Keep prayer-request submissions private and limit access to the authorized prayer team.
- Do not activate online giving until leadership verifies the provider and destination URL.

## Budget target

Target: USD $100/year for domain + hosting + essential free tools. Compare renewal pricing, not only introductory offers. Email is planned separately through the church's approved Microsoft nonprofit subscription.

## Next requirements

- Confirm the exact official YouTube channel and sermon playlist URLs.
- Confirm approved pastor/leadership bios and contact details.
- Confirm event calendar source.
- Confirm verified prayer request and giving destinations.
- Confirm the church's rights/permission to republish each song and any media.
- Choose hosting only after reviewing full first-term and renewal charges.

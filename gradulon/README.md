# Gradulon WordPress Theme

Export of the Gradulon site as an installable WordPress theme.

## Install

1. Zip is already packaged as `Gradulon-WordPress-Theme.zip` next to this folder (or zip the `gradulon` folder yourself).
2. In WordPress: **Appearance → Themes → Add New → Upload Theme**.
3. Upload the zip and **Activate**.
4. **Settings → Reading**: set “Your homepage displays” to **A static page**, create a page titled “Home”, and set it as the homepage (or use the theme’s front-page template automatically).
5. Create pages and assign templates:

| Page slug     | Template            |
|---------------|---------------------|
| `programmes`  | Programmes          |
| `news`        | Insights / News     |
| `contact`     | Contact             |
| `about`       | About               |
| `network`     | Network             |
| `events`      | Events              |
| `resources`   | Resources           |
| `privacy`     | Privacy             |
| `terms`       | Terms               |
| `refund-policy` | Refund Policy     |
| `cookie-policy` | Cookie Policy     |

## What’s included

- Homepage matching the React site (hero, programmes, FAQs, insights with images)
- Header / footer navigation
- Contact + newsletter forms (saved as private custom post types in WP admin)
- Theme CSS and insight images under `assets/`

## Notes

- This is a **theme export** of the marketing site, not a line-by-line React→PHP conversion of PocketBase admin/chat.
- Insight images live in `assets/images/insights/`.
- Forms appear under **Enquiries** and **Newsletter sign-ups** in the WP admin menu.

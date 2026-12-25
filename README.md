# Case Study Library

A WordPress plugin for agencies that want one project archive and a different selection of work on each service page. Publish a project once and assign it to the relevant services.

## Example

For a store rebuild, add a case study titled **Reworking the mobile checkout**. Write the problem and outcome in the excerpt, add a featured image and assign the service **WooCommerce**. Use this shortcode on the e-commerce landing page.

```text
[tud_studies service="woocommerce" limit="3"]
```

Use `[tud_studies]` on the homepage for the six latest projects across all services. The grid inherits the theme's colors and type. Each card links to the full case study.

## Setup

1. Download the repository using **Code → Download ZIP**.
2. In a staging site with PHP 7.4 or later, open **Plugins → Add New → Upload Plugin**, upload the ZIP and activate.
3. Under **Case Studies → Services**, create your service terms. Publish a study and paste the example into a Shortcode block or an Elementor Shortcode widget.

With pretty permalinks the archive uses `/case-studies/`. Check for existing pages with that slug before activation. Deactivation preserves the content.

## Shortcode behavior

| Attribute | Default | Behavior |
| --- | --- | --- |
| service | All services | Filter by term slug, including child terms |
| limit | 6 | Integer constrained to 1–12 |

Results exclude drafts and password-protected entries. No matches produce no markup. The plugin uses explicit post objects to leave the surrounding loop alone. The query skips pagination counts. A small scoped stylesheet loads on the front end so widgets can render outside the main content.

## Verification

Run `php tests/shortcode.php` to check query construction and rendering with lightweight WordPress stand-ins. These checks do not boot WordPress.

On staging, publish two studies in different services, add one draft, and compare the filtered shortcode with the unfiltered grid. Verify keyboard focus, archive links, mobile wrapping and the page title after the grid. Deactivate and reactivate to confirm the studies remain available.

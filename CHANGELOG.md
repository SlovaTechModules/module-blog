# Changelog

## 1.2.1 — 2026-12-26

- The image resizer no longer hides PHP warnings with the `@` operator, so the code passes Adobe's Code Sniffer. A damaged picture still shows the original image, as before. Nothing changes in how the blog works or looks.
- Same features as 1.2.0, which is no longer on Packagist: update to 1.2.1.

## 1.2.0 — 2026-12-26

- **Luma.** The blog now works on Luma and themes based on it as well as on Hyvä, from the same package: lists, posts, categories, the Latest Posts widget and previews. Related products use the theme's own product cards, with swatches, Add to Cart, wish list and compare. Hyvä is no longer a Composer requirement. On Hyvä nothing changes in how the blog looks.
- **Magento 2.4.9 and PHP 8.5** are supported, next to 2.4.8 and PHP 8.3 – 8.4.
- **Store views.** Posts, categories and authors can be shown in all store views or only in the ones you choose. The same URL key can be used once per store view, so a German and an English post can both live at `/blog/yoga`. Everything that exists stays in all store views. With a single store view the field is not shown.
- **Old URLs redirect.** When the URL key of a published post, category or author changes, or one of the URL prefixes, the old address answers with a permanent redirect (301) straight to the new one, however often it changes. Until now it stopped working. A new store view gets its blog URLs as soon as it is created.
- **Authors.** A new **Content → Blog → Authors** page: name, role, photo, bio and profiles elsewhere. A post with an author names them next to the date and in a box under the text (setting *Author Box under Posts*), and links to the author's page with all their posts. The author is also in the post's structured data, the author page has its own `ProfilePage` data, and author pages are in the sitemap. Posts without an author look as before.
- **Tags.** Type them in the post form, with suggestions from the tags you already use. They appear as small links under the post, each to a page with all its posts; a post without tags looks as before. **Content → Blog → Tags** renames and deletes them, and gives each a meta title and description. A tag page with fewer than three posts is `noindex` and stays out of the sitemap. Address: `/blog/tag/…` (setting *Tag URL Prefix*).
- **Bidirectional links: posts on the product page.** The products listed in a post were shown under it; now the post is shown on their pages too. Under a product, the newest posts that have it among their related products (settings under *Product Page*: on or off, number of posts, headings). A single post is one wide card with the picture next to the text, two posts take half the width each, so there are no empty columns; the Latest Posts widget does the same. When a product has more posts than the number you set, a button opens the rest in place, as a compact list; on phones the cards sit in one row, swiped sideways. A switch on each post, *Show on the Product Page*, leaves out a post that only mentions the product.
- **Large or small cards** for the posts on product pages and in the Latest Posts widget (setting *Card Size outside the Blog*). Large, the default, has the picture above the text; small has it next to the text and takes about a third of the height.
- **A heading for one related product and one for several.** The products under a post appear under "Product mentioned in this post" or "Products mentioned in this post", by how many are shown, instead of "Featured in this post"; both can be changed in the settings. A heading you had set stays, for one product too, until you fill in the new one.
- **RSS feed** with the 20 newest posts, at `/blog/rss` (setting *Enable RSS Feed*). Blog pages link to it in their head.
- **Scheduled posts appear on time.** A post with a future publish date now shows up in the lists within five minutes of that date (by cron). Until now a cached list could hide it until the page cache expired.
- **Prices under a post stay current.** A post page is refreshed in the page cache when one of its products changes, so a new price or stock status shows at once.
- **Meta title and meta description for categories.**
- A post's breadcrumbs appear once in its structured data on Hyvä (the theme added a second `BreadcrumbList`).
- Dates are shown in the store's time zone.
- A video without an HD thumbnail shows its standard one instead of an empty frame.
- A URL key that is already taken gives a clear message when you save.
- The **Active** and **Show Featured Image as Hero** switches of a new post, and **Active** of a new category, now show *Yes*. They showed *No* although the post was saved as active.
- When a save fails, the post form keeps the related SKUs that were typed.
- A post whose first category is inactive uses its next active one for the breadcrumbs, title band and previous/next links.
- The related products table no longer has a foreign key to the catalog, which Adobe Commerce does not allow; a deleted product is removed from its posts by the module.
- The scripts no longer need Alpine: one small script serves Hyvä and Luma.

## 1.1.3 — 2026-12-03

- Admin posts grid: the **Published** column shows, sorts and filters by the date the storefront uses, the publish date or, when none was set, the date the post was created. Until now posts without a publish date had an empty cell and the column's sort arrow did nothing for them.

## 1.1.2 — 2026-11-14

- **A replaced image now shows up.** An image replaced by a file with the same name (directly on the server, by a deployment or an import) kept showing the old picture: resized copies were made once and never compared with their original again, and clearing Magento's caches did not touch them. A copy older than its original is now made again on the next visit.
- **New URL when the picture changes.** The URL of a resized copy now ends in `?v=` followed by the original's modification time, so browsers and CDNs that cached the old picture fetch the new one. After updating, every resized image gets this suffix once: flush the full page cache (and Varnish) so cached pages use the new URLs.
- Resized copies are written to a temporary file and renamed into place, so a visitor never receives a half-written image while a copy is being made again.
- README: *Images and speed* and *I replaced an image but the old one still shows* describe the new behavior and the remaining cases (a cached page, a file copied with its old date kept); one *Support and license* section.

## 1.1.1 — 2026-11-08

- Related products under a post now load every attribute marked *Used in Product Listing*, as category pages do. Product-card badges and labels that read such attributes (a gift or pre-order flag, for example) could be missing on the post page, and a special price scheduled for later could show early.

## 1.1.0 — 2026-11-08

- Card images now **fill** their frame (16:9, square on phones), cropped from the top so heads stay in, instead of being shown whole with empty space around them. Wide and narrow pictures now look the same size, and every card has the same margin above and beside its picture. Applies to the blog lists and the Latest Posts widget.
- New setting **Card Images** (*Stores → Configuration → Slova → Blog → Display*): *Fill the frame* (default) or *Show the whole image*, the 1.0 behavior, for book covers or product photos that must not be cropped.

## 1.0.1 — 2026-11-08

- The note under **Show Featured Image as Hero** in the post editor now says that the banner is left out, even when switched on, if the same picture is the intro image or appears in the content. Until now the rule was only in the documentation, so a missing banner could look like a bug.
- README: a Troubleshooting section; installation and Quick start come first; the URL prefix warning is also in the Settings table; links to Magento, Hyvä and related Slova modules.

## 1.0.0

First public release, free under the MIT License.

- Posts and categories managed under **Content → Blog**: title, URL key, short description, WYSIWYG content, featured image, optional square thumbnail for phones, optional intro section (text and image side by side) instead of the hero, related products by SKU, publish date (a future date schedules the post), meta title, description, robots and Open Graph image.
- Editor buttons as in WordPress: **Preview** (unsaved changes in a new tab through a private one-hour link; a draft is saved first, a live post never), **Save Draft** (saves inactive, stays in the editor) and **View Post** (opens the live page).
- Widget **Slova Blog: Latest Posts** for the home page or any CMS page or block: the newest posts (all or from one category) as cards, with heading, number of posts, short description and "View all posts" link options.
- The image uploaders show the size of images saved earlier ("1080x460, 56 KB" instead of "NaN undefined").
- Uploading an image whose name is already used in `pub/media/slova/blog` keeps both files (the new one is renamed) instead of overwriting the other post's image. Related products keep their order when the post is saved again.
- Blog home, category pages and posts on Hyvä: card grid (one column on phones, two on tablets, three on desktop), pager on larger screens and infinite scroll on phones, categories with post counts (a list in the sidebar, a dropdown on smaller screens), previous/next links within the category, related products slider with Hyvä's product cards.
- URLs from your own prefix, per store view (`/blog`, `/news/blog`…), with a category prefix. Saving the settings rebuilds the URL rewrites; `bin/magento slova:blog:url-rewrites` does the same from the command line. Internal routes redirect (301) to the public URLs.
- SEO: canonical links, Article and BreadcrumbList structured data, Open Graph and Twitter Card tags, posts, categories and the blog home in the XML sitemap.
- Each image is shown once per post page: the hero is left out when its picture is also the intro image or is in the content, the intro image when it is in the content (same file, or the same photo under another name). Content images are always kept.
- Post content goes through the CMS filter, so images inserted from the editor's media gallery (`{{media url="…"}}`) work.
- Images resized for each screen and served as WebP with a JPEG fallback, including images inside the content, with width and height so nothing shifts while they load. `[youtube:VIDEO_ID]` shows a light thumbnail instead of a player.
- Styles in `<head>` for zero layout shift; colors from the Hyvä theme, an optional accent color, and CSS custom properties for anything else. No Tailwind rebuild. Works with Alpine's CSP build.
- Settings: blog title, URL prefixes, blog home meta data, posts per page, title band, accent color, sidebar CMS block, related products heading, image resizing.
- Translations: English, Romanian.
- `module:uninstall --remove-data` drops the blog tables and deletes its URL rewrites and settings.

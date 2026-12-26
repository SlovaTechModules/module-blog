# Slova Blog — a free, shoppable blog for Magento 2, on Hyvä and Luma

A shoppable blog for Magento 2 stores, on Hyvä and on Luma. Bidirectional links tie your posts to your products: the products appear under the post, ready to add to the cart, and the post appears on the pages of those products. You save and preview a post in one click, sign it with its author and tag it; WebP images, SEO and zero layout shift come without extra work. Free, MIT-licensed, no account and no external service.

It started as the blog of [caruselbooks.ro](https://caruselbooks.ro), a children's book publisher, and was made generic for any store.

![The blog home on a stock Hyvä store](docs/images/list-desktop.jpg)

<sub>Screenshots: stock Hyvä theme with Magento's sample data, unless they say Luma. Your theme's colors and fonts apply automatically.</sub>

The same blog on Luma:

![The blog home on a stock Luma store](docs/images/list-luma.jpg)

## Contents

- [Requirements](#requirements) · [Installation](#installation) · [Quick start](#quick-start)
- [What makes it different](#what-makes-it-different)
- [Writing a post, step by step](#writing-a-post-step-by-step)
- [Preview, Save Draft and View Post](#preview-save-draft-and-view-post)
- [Categories](#categories) · [Tags](#tags) · [Authors](#authors) · [Store views](#store-views)
- [What visitors see](#what-visitors-see)
- [The blog on your home page](#the-blog-on-your-home-page) · [Posts on the product page](#posts-on-the-product-page) · [RSS feed](#rss-feed)
- [Settings](#settings)
- [URLs](#urls) · [SEO](#seo) · [Images and speed](#images-and-speed)
- [Customizing](#customizing) · [For developers](#for-developers) · [Troubleshooting](#troubleshooting)
- [Upgrading and uninstalling](#upgrading-and-uninstalling) · [More from Slova](#more-from-slova) · [Support and license](#support-and-license)

## Requirements

| | |
|---|---|
| [Magento Open Source](https://business.adobe.com/products/magento/open-source.html) | 2.4.8 – 2.4.9 (tested on 2.4.8-p5 and 2.4.9) |
| Adobe Commerce | 2.4.8 – 2.4.9, on-premises and cloud (our tests run on Magento Open Source) |
| Theme | Luma or a theme based on it, or [Hyvä](https://www.hyva.io/) 1.4 or newer (tested on 1.5.3) |
| PHP | 8.3 – 8.5, with the GD (WebP support) and intl extensions |

One package serves both kinds of theme: the module sees which one a store view uses.

## Installation

```bash
composer require slova/module-blog
bin/magento module:enable Slova_Blog
bin/magento setup:upgrade
bin/magento setup:di:compile          # production mode only
bin/magento cache:flush
```

## Quick start

1. **Create a category** under *Content → Blog → Categories* (for example "News").
2. **Write a post** under *Content → Blog → Posts → New Post*: a title, a short description, some content and a featured image. Press *Preview* to see it, then *Save*.
3. **Open `/blog`** on your store: the post is there.
4. **Link the blog** from your menu or footer, and [add the latest posts to your home page](#the-blog-on-your-home-page).
5. **Review the settings** under *Content → Blog → Settings*: blog title, URL, colors.

## What makes it different

**Shoppable, in both directions**
- **Bidirectional links between posts and products.** List SKUs in a post, and the products appear under it with your theme's own product cards (price, Add to Cart, wish list), as a slider on Hyvä and as a product grid on Luma. The same link works the other way: the page of each of those products shows the post, so a visitor who hesitates finds your guide or review right there. You set it once, in the post.
- **Room for one post or for twenty.** A single post about a product is one wide card, two share the row, and a product with many shows the newest as cards and the rest one click away.
- **Your choice, post by post.** A switch keeps a post off the product pages when it only names a product in passing.
- **The blog on your home page** with a standard Magento widget: the newest posts, all or from one category.

**Save & preview, as in WordPress**
- **Preview with unsaved changes.** Press *Preview* and the post opens in a new tab exactly as it is in the editor. Magento Open Source has no preview, not even for its own CMS pages.
- **Drafts save themselves.** On a draft, *Preview* saves it first, so nothing is lost if you close the tab. *Save Draft* keeps a post off the site while you work on it.
- **Previewing never touches a live post.** Visitors keep seeing the saved version until you press Save.
- **View Post** jumps to the public page, and every post can be **scheduled** with a future publish date.

**Authors**
- **Real people behind the posts.** Name, role, photo and bio, next to the date and in a box under the text, and a page for each author with all their posts.
- **Known to search engines.** The author, with their profiles elsewhere, is in the post's structured data.

**Tags**
- **Typed in the post form,** with suggestions from the ones you already use, so the same word is not written in three ways.
- **A page for each tag,** without thin pages: one with fewer than three posts is kept out of search results.

**Every post looks finished, whatever pictures you have**
- **The featured image does two jobs.** It is the post's card in the lists and, if you want, a wide banner (hero) at the top of the post.
- **An intro section replaces the hero** when your picture is not wide: a book cover, a product shot or a portrait sits next to a short text at its natural size, instead of being squeezed into a banner.
- **A separate square image for phones**, when the wide one does not read well on a small card.
- **Each image is shown once per page.** If the featured image is also in the text, the banner is left out automatically.

**Fast and clean, with no extra work**
- **Zero layout shift.** Measured CLS: 0 on the list and on posts, on desktop and on a phone-sized screen.
- **WebP images sized for every screen**, including the pictures you insert inside the text.
- **Videos without YouTube's player.** `[youtube:VIDEO_ID]` shows the video's thumbnail; the player, its scripts and its cookies are not loaded in your page.
- **Light on both themes.** One small script of its own: no jQuery widgets on Luma, no Tailwind rebuild on Hyvä, and it respects Magento's Content Security Policy. It follows your theme's colors.

**And what you expect from any blog**
- **SEO built in.** Your own URLs per store view (`/blog`, `/news`, `/journal`…), 301 redirects when an address changes, `Article` and `BreadcrumbList` structured data, canonical links, Open Graph and Twitter Card tags, and the posts in Magento's XML sitemap.
- **Several languages.** Posts, categories and authors can be limited to the store views you choose.
- **RSS feed** for feed readers and newsletter tools.
- **English and Romanian** included.

**What it does not do:** comments, Page Builder and GraphQL.

## Writing a post, step by step

*Content → Blog → Posts → New Post.* The form follows the order you write in: words first, then pictures, then where the post goes.

### 1. Title, URL key and short description

![Title, URL key and short description](docs/images/admin-title.png)

| Field | What it does on the storefront |
|---|---|
| **Title** | The post's heading (the only `<h1>` of the page), the card title, the browser tab and the last breadcrumb. |
| **URL Key** | The last part of the address: `/blog/how-to-pack-a-day-bag`. Leave it empty and it is made from the title, with accents turned into plain letters (`Știri și noutăți` → `stiri-si-noutati`). |
| **Short Description** | The two lines under the title on the card, and the meta description when you leave the SEO one empty. Plain text. |

### 2. Content

![The content editor](docs/images/admin-content.png)

The content is a standard Magento WYSIWYG editor (Page Builder is turned off on purpose: posts stay light and portable). You can:

- format text, headings, lists, links and quotes;
- **insert images** from the media gallery or upload them. They are resized and served as WebP automatically (see [Images and speed](#images-and-speed));
- **add a YouTube video** by typing its ID in square brackets, on a line of its own:

  ```text
  [youtube:aqz-KE-bpKQ]
  ```

  The ID is the part after `v=` in the video's address (`https://www.youtube.com/watch?v=aqz-KE-bpKQ`).

**Why a shortcode and not YouTube's embed code?** A normal YouTube embed loads the player, its scripts and its cookies on every visit, before anyone clicks. That costs speed and, in the EU, needs cookie consent. The shortcode shows the video's thumbnail (a picture from YouTube's image server) with a play button; the player, its scripts and its cookies are not loaded, and a click opens the video on YouTube. A pasted YouTube or Vimeo `<iframe>` still works, and is lazy-loaded.

On the storefront:

![Content with an image and a video](docs/images/post-content.jpg)

### 3. Featured image, mobile thumbnail and the hero switch

![Featured image, mobile thumbnail and hero switch](docs/images/admin-images.png)

| Field | Where it appears |
|---|---|
| **Featured Image** | ① The post's **card** in the blog lists and in the home page widget. ② The **hero**: a wide banner (21:9) at the top of the post, unless switched off below. ③ The **share image** on Facebook, WhatsApp, LinkedIn… when no Open Graph image is set. |
| **Featured Image Alt Text** | Describes the image for screen readers and search engines. |
| **Mobile Thumbnail** (optional) | Replaces the featured image on **cards below 768 px** (phones), where the card is a small square next to the title. Use it when the wide image does not read well that small; a square image works best. |
| **Show Featured Image as Hero** | On: the featured image is also the banner at the top of the post. Off: it stays on the card only. |

**How the card frame is filled.** Card images sit in a 16:9 frame (a square on phones). By default they **fill** it: the image is scaled until the frame is covered and the rest is cropped, keeping the top of the picture, so heads are not cut off; every card then has the same margin on all sides of its picture. A very wide picture loses a lot on the sides in the square phone frame: give such posts a mobile thumbnail. If your card images must never be cropped (book covers, product photos on a transparent background), set **Card Images** to *Show the whole image* in the [settings](#settings).

The hero on the storefront:

![A post with the featured image as hero](docs/images/post-hero.jpg)

**Why can the hero be switched off?** The same picture rarely works both as a card and as a wide banner. A landscape photo is perfect for both; a book cover, a product shot or a portrait makes a good card but a poor 21:9 banner (it shows up small, with empty space on both sides). Switching the hero off keeps the card and lets the post open with the [intro section](#4-intro-section-the-alternative-to-the-hero) or directly with the text.

**Each image once per page.** You do not have to remember the rule: if the featured image is also in the content, or is the intro image, the hero is left out automatically. The same photo uploaded twice under different names counts as the same image.

### 4. Intro section, the alternative to the hero

![The intro section in the admin](docs/images/admin-intro.png)

The intro section shows a short text and a picture side by side, above the content. It exists for posts whose main picture is not wide: the picture keeps its own shape (portrait, square or landscape) and its natural size, and the text gives it context.

| Field | What it does |
|---|---|
| **Intro Text** | Plain text, shown in the left column, aligned to the right (next to the picture). Wrap words in `<strong>…</strong>` for bold and `<em>…</em>` for italic; press Enter for a new line, Enter twice for a new paragraph. Any other HTML is shown as text, so a paste from Word cannot break the layout. |
| **Intro Image** | Shown in the right column at its natural size (up to 480 px high). |
| **Intro Image Alt Text** | For screen readers and search engines. |

With the hero switched off and an intro set, the post opens like this:

![A post that opens with the intro section](docs/images/post-intro.jpg)

On phones the text and the picture stack. Either one can be left empty: text alone or a picture alone spans the full width.

### 5. Categories, tags, author, related products and publishing

![Categories, author, related products, Active and Published At](docs/images/admin-publishing.png)

| Field | What it does on the storefront |
|---|---|
| **Categories** | Where the post is listed. A post can be in several; the **first** one is its main category: it is named in the breadcrumbs and the title band, highlighted in the category list, and used for the *Previous post / Next post* links. |
| **Tags** | Type a tag and press Enter or a comma; the tags you already use are suggested as you type. They appear as links under the text. Without tags, nothing is shown. See [Tags](#tags). |
| **Author** | Named next to the date and in a box under the text. Leave it on *No author* and the post looks as if authors did not exist. See [Authors](#authors). |
| **Related Products (SKUs)** | SKUs separated by commas or spaces, in the order you want them. They appear under the post with your theme's product cards, and the post appears on [their product pages](#posts-on-the-product-page). Unknown SKUs are reported when you save; only enabled products visible in the catalog are shown. |
| **Show on the Product Page** | On: the pages of those products list the post. Off: the products stay under the post, but their pages do not mention it. For a post that only names a product in passing. |
| **Store View** | Only on stores with more than one store view. Where the post is shown. See [Store views](#store-views). |
| **Active** | Off: the post is a draft, not visible anywhere. |
| **Published At** | Empty: the post shows its creation date. A date in the future **schedules** the post: it stays hidden until then. |

Under every post, the links to the previous and next post of the same category, then the products:

![Previous and next post](docs/images/post-nav.jpg)

![Related products under a post](docs/images/post-related.jpg)

### 6. SEO

![SEO fields](docs/images/admin-seo.png)

| Field | Default when empty |
|---|---|
| **Meta Title** | The post title. |
| **Meta Description** | The short description. |
| **Meta Robots** | `INDEX, FOLLOW`. Choose `NOINDEX` for posts you do not want in search results. |
| **Open Graph Image** | The featured image. Shown when the post is shared on social networks; 1200×630 works best. |

## Preview, Save Draft and View Post

The buttons at the top of the editor:

![Buttons on a new post](docs/images/admin-buttons-new.png)
![Buttons on a live post](docs/images/admin-buttons-live.png)

| Button | When it appears | What it does |
|---|---|---|
| **Preview** | always | Opens the post in a new tab **exactly as it is in the editor**, unsaved changes included. |
| **Save Draft** | new and inactive posts | Saves the post as inactive and keeps the editor open. |
| **View Post** | live posts (active, publish date reached) | Opens the public page in a new tab. |
| **Save** / **Save and Continue Edit** | always | Save with the *Active* switch as set in the form. |

What *Preview* does depends on the post:

- **A draft** (a new post, or one that is not active) is **saved first**, still inactive, then shown. Your work is never lost, and the next *Save* updates the same post.
- **A live post** is **never saved** by *Preview*. You see your changes; visitors keep seeing the saved version until you press *Save*.

The preview page carries a notice so nobody mistakes it for the public page:

![A preview](docs/images/preview.jpg)

The preview link is private and stops working after one hour. It is not indexed by search engines and never stored in the page cache.

## Categories

*Content → Blog → Categories.*

![A blog category](docs/images/admin-category.png)

| Field | What it does |
|---|---|
| **Name** | Shown in the category list, on post cards, in breadcrumbs and in the title band. |
| **URL Key** | `/blog/category/news`. Made from the name when left empty. |
| **Active** | Off: the category page returns "not found" and the category is hidden from the lists (its posts stay visible elsewhere). |
| **Sort Order** | Order in the category list, lowest first. |
| **Store View** | Only on stores with more than one store view. Where the category is shown. |
| **Meta Title**, **Meta Description** | For search engines. The title defaults to the name. |

## Tags

Tags are optional. A category says where a post belongs; a tag says what it is about, across categories: "running", "gift ideas", "winter".

You create them where you need them, **in the post form**: type a tag and press Enter or a comma. The tags already in use are suggested as you type, so the same word does not end up written in three ways. "Running", "running" and "RUNNING" are one tag, and so are "Știri" and "stiri".

Under the post they are small links. A post without tags shows nothing, and no list of tags is added to your blog.

![Tags under a post](docs/images/post-tags.jpg)

Each opens a page with all the posts that have the tag, at `/blog/tag/hiking`:

![A tag page](docs/images/tag-page.jpg)

*Content → Blog → Tags* lists all of them, with the number of posts each has:

![The tags in the admin](docs/images/admin-tags.png)

Open a tag to change it:

| Field | What it does |
|---|---|
| **Name** | As shown under the posts and as the heading of the tag page. A new name changes it on all posts. |
| **URL Key** | `/blog/tag/running`. Made from the name when left empty. When you change it, the old address redirects. |
| **Meta Title**, **Meta Description** | For search engines. The title defaults to the name. |

Deleting a tag takes it off its posts; the posts stay.

**Tags and search engines.** A page with one or two posts says nothing a visitor would search for, and dozens of such pages can weigh a site down. Tag pages with fewer than three posts are therefore `noindex` and not in the sitemap; from the third post on they are indexed like any other page.

## Authors

*Content → Blog → Authors.*

![An author in the admin](docs/images/admin-author.png)

| Field | What it does |
|---|---|
| **Name** | Next to the date of their posts, in the author box and as the heading of the author page. |
| **Role** | Under the name: *Running coach*, *Editor*… |
| **URL Key** | `/blog/author/anna-keller`. Made from the name when left empty. |
| **Photo** | Shown in a circle. A square picture of at least 256×256 works best. |
| **Bio** | A few sentences. `<strong>…</strong>` and `<em>…</em>` work as in the intro section. |
| **Profiles Elsewhere** | Web addresses of the same person on other sites, one per line (LinkedIn, Wikipedia…). They are not shown on the page: they go into the structured data as `sameAs`, so search engines know who the author is. |
| **Active** | Off: the author page returns "not found" and posts no longer name the author. |

Choose the author in the post editor. The post then shows the name next to the date and, under the text, a box (it can be switched off in the [settings](#settings)):

![The author box under a post](docs/images/author-box.jpg)

The name links to the author's page, with all their posts:

![An author page](docs/images/author-page.jpg)

Deleting an author keeps the posts, without an author.

## Store views

On a store with more than one store view, posts, categories and authors have a **Store View** field: *All Store Views*, or only the ones you choose. Lists, category counts, the widget, product pages, the RSS feed and the sitemap show each store view its own posts.

**A blog in several languages.** Write each translation as a post of its own and choose its store view. Two posts may use the same URL key as long as no store view shows both, so the English and the German post can both live at `/blog/yoga` of their own store view.

Everything written before version 1.2.0 is shown in all store views. A new store view gets the blog's addresses as soon as you create it.

Tags have no such field: a tag page shows each store view the posts it can see, and returns "not found" where there are none.

## What visitors see

**The blog home and category pages** show the posts as cards, newest first: three columns on desktop, two on tablets, one on phones. Larger screens get a pager; on phones the next posts load as the visitor scrolls.

The categories, with the number of posts in each, sit in the sidebar on desktop. Below 1280 px they become a dropdown above the posts:

| Phone | Categories open |
|---|---|
| ![The blog on a phone](docs/images/list-mobile.jpg) | ![The category dropdown on a phone](docs/images/list-mobile-categories.jpg) |

Note the first card on the phone: it uses the post's **mobile thumbnail** (square), while the desktop list uses the wide featured image.

**A post page** shows, from top to bottom:

1. the title band with the category name (can be switched off);
2. the title, the category labels, the author and the date;
3. the intro section or the hero (or neither);
4. the content;
5. the tags, when the post has any;
6. the author box, when the post has an author;
7. the previous / next links within the category;
8. the related products.

The sidebar shows the categories and, if you choose one in the settings, a CMS block (a promotion, a newsletter form…).

## The blog on your home page

The module adds a standard Magento widget, **Slova Blog: Latest Posts**: the newest posts as cards, with a "View all posts" link.

![The Latest Posts widget on the home page](docs/images/home-widget.jpg)

### Option A: Content → Widgets (recommended)

1. Go to **Content → Elements → Widgets → Add Widget**.
2. **Type:** *Slova Blog: Latest Posts*. **Design Theme:** your theme. Press *Continue*.
3. **Storefront Properties:** a title for your own reference (for example "Home – latest posts"), the store views, and under *Layout Updates* → *Add Layout Update*: **Display on** *Specified Page* → *CMS Home Page*, **Container** *Main Content Area*.
4. **Widget Options:** fill them in (see the table below).

   ![Widget options](docs/images/admin-widget.png)

5. *Save*, then flush the cache (*System → Cache Management*).

### Option B: inside a CMS page or block

Open the page (for example *Content → Pages → Home Page*), place the cursor where the posts should appear and use *Insert Widget* in the editor, or paste:

```text
{{widget type="Slova\Blog\Block\Widget\LatestPosts" title="From the blog" posts_count="3" show_excerpt="1" show_link="1"}}
```

The same works in any CMS block, so you can put the latest posts on any page that shows that block.

### Widget options

| Option | Values | Effect |
|---|---|---|
| **Heading** | text | Shown above the cards. Empty: no heading. |
| **Number of Posts** | 1–12, default 3 | How many cards. Three on a row on desktop, two on tablets, one on phones. One or two posts fill the row. |
| **Category** | All categories, or one | Only the newest posts of that category. The link then goes to the category page. |
| **Show Short Description** | Yes / No | The two-line description under each title. |
| **Show "View All Posts" Link** | Yes / No | A link to the blog (or to the category) next to the heading. |

The widget's cards use the featured image and take your accent color. The [settings](#settings) make them large or small (*Card Size outside the Blog*). The page cache is refreshed when a post is saved.

## Posts on the product page

The links between posts and products are bidirectional: the products you list in a post appear under it, and the post appears on their pages. A product page shows the newest posts that have the product among their related products:

![The posts about a product, on its page](docs/images/product-posts.jpg)

There is nothing to fill in on the product: add its SKU to a post and the post appears. A product no post mentions shows nothing. The [settings](#settings) switch the section off, set the number of posts (3 by default) and change its heading.

**A product with one or two posts**, the usual case, has no empty columns. A single post is one wide card, with the picture next to the text, a larger title and a *Read the post* link; two posts take half the width each. The heading follows: "Post about this product" or "Posts about this product".

![A single post about a product](docs/images/product-posts-one.jpg)

![Two posts about a product](docs/images/product-posts-two.jpg)

**A product with many posts** shows the newest three as cards and a button, *See all 12 posts*. It opens the others in place, as a compact list with a small picture and the title, without leaving the product. On phones the cards sit in one row, swiped sideways, so the section stays one card tall however many posts there are.

![All the posts about a product, opened in place](docs/images/product-posts-open.jpg)

**Large or small cards.** Large cards have the picture above the text. Small ones have it next to the text and take about a third of the height, so the product stays the subject of the page; on phones they sit one under the other. Choose in the [settings](#settings), under *Card Size outside the Blog*; the choice also applies to the Latest Posts widget.

![Small cards on a product page](docs/images/product-posts-small.jpg)

**A post that only mentions the product** can stay off its page: turn off *Show on the Product Page* in the post. The product remains under the post.

## RSS feed

The 20 newest posts are at `/blog/rss`, with their short description, date, author and categories. Feed readers find the address by themselves on every blog page; newsletter tools that send new posts automatically ask for it. It can be switched off in the [settings](#settings).

## Settings

*Content → Blog → Settings* (the same page as *Stores → Configuration → Slova → Blog*). Every setting can differ per store view.

![Blog settings](docs/images/admin-settings.png)

| Setting | Default | Effect on the storefront |
|---|---|---|
| **Blog Title** | "Blog", translated | The title band on the blog home, the browser tab, the breadcrumbs. |
| **URL Prefix** | `blog` | The blog's address: `/blog`, posts at `/blog/post-url-key`. Several levels are allowed (`news/blog`). When you change it, the old addresses redirect to the new ones. See [URLs](#urls). |
| **Category URL Prefix** | `category` | Category pages at `/blog/category/category-url-key`. |
| **Author URL Prefix** | `author` | Author pages at `/blog/author/author-url-key`. |
| **Tag URL Prefix** | `tag` | Tag pages at `/blog/tag/tag-url-key`. |
| **Meta Title** | the blog title | Browser tab and search results for the blog home. |
| **Meta Description** | empty | Search result snippet for the blog home. |
| **Posts per Page** | 12 | Cards per page on the blog home and category pages. |
| **Show Title Band** | Yes | The full-width colored band under the header. With No, the page shows its own heading instead. |
| **Accent Color** | your theme's primary color | A hex color such as `#0f766e` for the title band, links, category labels, card borders and the widget. |
| **Card Images** | Fill the frame | *Fill the frame*: card pictures cover their 16:9 frame (square on phones), cropped from the top down. *Show the whole image*: nothing is cropped; pictures of another shape leave empty space. Applies to the blog lists and the widget. |
| **Card Size outside the Blog** | Large | The cards of the posts on product pages and in the Latest Posts widget. *Large*: the picture above the text. *Small*: the picture next to the text, about a third of the height. The blog's own pages keep their cards. |
| **Sidebar CMS Block** | None | A CMS block under the categories in the sidebar (desktop). |
| **Heading for One Related Product** | "Product mentioned in this post", translated | The heading above the product under a post. A bookshop might write "The book in this story". |
| **Heading for Several Related Products** | "Products mentioned in this post", translated | The same when the post shows two products or more: "The books in this story". Used for one product too when only this heading is filled in. |
| **Author Box under Posts** | Yes | Photo, role and bio under the posts that have an author. With No, the name next to the date stays. |
| **Show Posts about the Product** | Yes | The section with posts on product pages. |
| **Number of Posts** | 3 | How many posts a product page shows as cards, 1–12. When there are more, a button opens the rest as a list. |
| **Heading for One Post** | "Post about this product", translated | The heading of that section when the product has a single post. |
| **Heading for Several Posts** | "Posts about this product", translated | The same for two posts or more. Used for one post too when only this heading is filled in. |
| **Resize and Convert to WebP** | Yes | Turn off to serve the uploaded files unchanged. |
| **Enable RSS Feed** | Yes | The feed at `/blog/rss`. |

## URLs

| Page | Address (default settings) |
|---|---|
| Blog home | `/blog` |
| Category | `/blog/category/{category URL key}` |
| Post | `/blog/{post URL key}` |
| Author | `/blog/author/{author URL key}` |
| Tag | `/blog/tag/{tag URL key}` |
| RSS feed | `/blog/rss` |

The addresses are URL rewrites built from the prefixes, written for every store view that shows the post, category or author; tags have theirs in all of them.

**When an address changes, the old one redirects.** A new URL key on a published post, category, author or tag, or a new prefix in the settings, leaves a permanent redirect (301) from the old address straight to the current one, however often it changes. You find these redirects under *Marketing → SEO & Search → URL Rewrites*. Two exceptions: a draft leaves none, because nobody has its address yet; and when a new post takes an address that only redirected until then, the new post wins.

After changing a prefix with `bin/magento config:set`, or after importing posts straight into the database, rebuild the addresses:

```bash
bin/magento slova:blog:url-rewrites
```

The internal routes (`/blog/post/view/id/7`, or `/blog` when your prefix is something else) redirect to the public addresses with a 301, so each page has one address.

## SEO

- **Canonical link** on every blog page (with `?p=` on later list pages).
- **Structured data (JSON-LD):** `Article` (headline, dates, image, description, publisher, language) and `BreadcrumbList` on every post, with the `author` (a `Person` with name, role, photo, page and profiles) when the post has one and its tags as `keywords`; `ProfilePage` on author pages.
- **Open Graph and Twitter Card** tags: title, description, image, publish and update times.
- **XML sitemap:** the blog home, posts, categories, authors and the tags with at least three posts are added to Magento's own sitemap (*Marketing → SEO & Search → Site Map*).
- **One `<h1>` per page**; meta title, description and robots per post.
- **Previews** are `noindex` and carry no canonical link or structured data.

## Images and speed

- Every post image (featured, mobile thumbnail, intro and the images inside the content) is **resized** for the space it fills, at normal and double density, and served as **WebP** with a **JPEG** fallback. Images are never enlarged; SVG files are served as they are.
- Every image gets its **width and height**, and the layout styles are in `<head>`, so nothing moves while the page loads (CLS 0).
- Only the first picture of the page (the first card, the hero or the intro image) loads eagerly with high priority; everything else is lazy-loaded.
- Copies are made on the first visit and kept in `pub/media/slova_blog_resized`. A copy older than its original is made again, so an image replaced under the same name shows up by itself; its URL carries the original's modification time (`?v=…`), so browsers and CDNs fetch the new picture too.
- An uploaded image never overwrites another file with the same name: the new one gets a free name.

## Customizing

### Colors and spacing

The styles use custom properties on `.slova-blog-page` (the `<body>` class of every blog page) and `.slova-blog-widget` (the widget). Override them in your theme, for example in `web/tailwind/tailwind-source.css` on Hyvä or `web/css/source/_extend.less` on Luma:

```css
.slova-blog-page,
.slova-blog-widget {
    --slova-blog-accent: #0f766e;            /* links, labels, borders; default: --color-primary */
    --slova-blog-fg: #111827;                /* text; default: --color-fg */
    --slova-blog-muted: #6b7280;             /* secondary text; default: --color-fg-secondary */
    --slova-blog-card-border: #d0e5e5;
}
.slova-blog-page {
    --slova-blog-surface: #fff;              /* cards and panels */
    --slova-blog-line: #e5e7eb;              /* separators */
    --slova-blog-radius: .75rem;
    --slova-blog-card-border-hover: #0f766e;
    --slova-blog-band-bg: linear-gradient(90deg, #ecfeff, #0e7490, #ecfeff);
    --slova-blog-band-fg: #fff;
}
```

### Layout

Every blog page uses the layout handle `slova_blog_default`; the list pages add `slova_blog_post_list`, posts `slova_blog_post_view`, author pages `slova_blog_author_view`, tag pages `slova_blog_tag_view`, previews `slova_blog_post_preview`. To add your own block to the sidebar, add it to `sidebar.additional` in your theme's `Slova_Blog/layout/slova_blog_default.xml`:

```xml
<page xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
      xsi:noNamespaceSchemaLocation="urn:magento:framework:View/Layout/etc/page_configuration.xsd">
    <body>
        <referenceContainer name="sidebar.additional">
            <block class="Magento\Framework\View\Element\Template"
                   name="my.blog.sidebar.promo"
                   template="Magento_Theme::my-blog-promo.phtml"
                   after="slova.blog.sidebar.cms"/>
        </referenceContainer>
    </body>
</page>
```

Templates can be overridden in your theme under `Slova_Blog/templates/` as usual. Keep the styles of the first screen in `<head>` (see `head/*.phtml`), or the page will shift while it loads.

## For developers

- **Latest posts in your own template:** use the widget block `Slova\Blog\Block\Widget\LatestPosts` with `posts_count`, `category_id`, `title`, `show_excerpt`, `show_link`. Or use `Slova\Blog\Block\PostList` with `page_size` and a template of your own. Its helpers (`getPosts()`, `getPostUrl()`, `getFeaturedImagePath()`, `processImage()`, `getCategoriesForPost()`, `getFormattedDate()`) do the rest; page title and breadcrumbs are only touched when the `apply_page_meta` argument is true.
- **URLs:** `Slova\Blog\Model\Url` builds the public addresses; `bin/magento slova:blog:url-rewrites` rebuilds them.
- **Store views:** `addStoreFilter($storeId)` on the post, category and author collections; `isVisibleInStore($storeId)` on the models. A post saved from code without `store_ids` keeps the store views it has; a new one is shown in all of them.
- **Tags:** `getTags()` on a post; `addTagFilter($tagId)` on the post collection. From code, set `tag_names` (an array of names) on a post before saving: unknown tags are created. A post saved without it keeps its tags.
- **Images:** `Slova\Blog\ViewModel\Image::picture()` renders a WebP `<picture>` with width and height for any media path.
- **Content Security Policy:** the module allows `i.ytimg.com` (video thumbnails) and YouTube / Vimeo frames. Images from other domains inside your posts need to be allowed by your store's CSP, as anywhere else in Magento.

## Troubleshooting

### The preview link stopped working

Preview links are private and expire after one hour. Press **Preview** again in the post editor for a fresh link.

### Did Preview save my post?

It depends on the post:

- **A draft** (new or inactive) is saved first, still inactive, then shown. It stays off the site either way.
- **A live post** is never saved by Preview. Visitors keep seeing the saved version until you press **Save**.

### My changes don't show on the storefront

Check that you pressed **Save**: Preview alone never changes a live post. A post whose publish date is in the future stays hidden until that date. After changing a widget, flush the cache: `bin/magento cache:flush`.

### The Latest Posts widget is empty or out of date

1. Flush the cache after any change to the widget.
2. Check its **Storefront Properties**: the store views, and the layout update that places it (for the home page: *Specified Page* → *CMS Home Page*, container *Main Content Area*). See [The blog on your home page](#the-blog-on-your-home-page).
3. Check the **Category** option: with a category selected, only its posts are shown.
4. Only live posts are listed: active, with the publish date reached.

### Blog URLs return 404 after changing the URL prefix

Saving a new prefix in the settings rebuilds the blog's addresses and redirects the old ones. If you changed the prefix with `bin/magento config:set`, rebuild them yourself; the old addresses redirect then too:

```bash
bin/magento slova:blog:url-rewrites
```

### "These SKUs were not found and have been ignored"

The post was saved, but the related products only show SKUs that exist in your catalog. The message lists the ones it could not find: correct or remove them and save again.

### The featured image is missing at the top of a post

Check **Show Featured Image as Hero** in the post editor: switched off, the featured image stays on the card only. Switched on, the banner is still left out when the same picture is the intro image or appears in the content, because each picture is shown once per page. To get the banner back, remove the picture from the content or choose another intro image. The featured image is still used on the post's card in the lists.

### I replaced an image but the old one still shows

Since 1.1.2 nothing needs deleting: a resized copy older than its original is made again on the next visit, under a new URL (`?v=…`), even when the file was replaced under the same name directly on the server. Two things can still show the old picture:

- **The page itself is cached.** Pages store the image URLs; flush the full page cache (or Varnish) so they get the new ones.
- **The original's date was kept when copying it.** Tools that preserve the modification time (`cp -p`, `rsync -t`, some FTP clients) can leave the new file looking older than its copies. Touch the file (`touch pub/media/slova/blog/<file>`), or delete `pub/media/slova_blog_resized`.

On 1.1.1 and earlier, delete `pub/media/slova_blog_resized`; the copies are rebuilt on the next visit.

### My video doesn't appear

Write `[youtube:VIDEO_ID]`, where `VIDEO_ID` is the part after `v=` in the YouTube address. The post shows a thumbnail that links to the video on YouTube; the player is not loaded in your page, which is intended.

### A post is missing in one store view

Check its **Store View** field in the editor: it is shown only in the store views chosen there. Its categories have the same field, and a category hidden in a store view hides only itself, not its posts.

### "A post with this URL key already exists"

Two posts may share a URL key only when no store view shows both. Change the URL key, or the store views of one of them.

### The product page shows no posts

The section appears only for products that are in the **Related Products (SKUs)** of a live post. If the product is there, check *Show on the Product Page* in the post and *Show Posts about the Product* in the settings, then flush the cache.

### A tag page is not in Google

Tag pages are `noindex` until the tag has three posts. See [Tags](#tags).

### Comments, Page Builder or GraphQL

Not included in this version. See [What makes it different](#what-makes-it-different) for what the module does and does not do.

### An installation command fails

Check the [requirements](#requirements) first, in particular the PHP **GD** and **intl** extensions. `setup:di:compile` is needed only in production mode. If a command still fails, run it again with `-vvv` and open an issue on GitHub with the output.

## Upgrading and uninstalling

```bash
composer update slova/module-blog
bin/magento setup:upgrade
bin/magento cache:flush
```

```bash
bin/magento module:uninstall Slova_Blog --remove-data
```

Uninstalling with `--remove-data` drops the blog tables and deletes the blog's URL rewrites, redirects and settings. Remove the widget instances you created first. Uploaded images stay in `pub/media/slova/blog` and the resized copies in `pub/media/slova_blog_resized`; delete those folders yourself if you no longer need them.

## More from Slova

Other modules for Magento 2, built and run on a real store:

- [Cookie Consent](https://slova.tech/modules/cookie-consent/): a free GDPR cookie banner with Google Consent Mode v2.
- [Discovery](https://slova.tech/modules/discovery/): search-as-you-type for Hyvä and ElasticSuite.
- [Bestsellers](https://slova.tech/modules/bestsellers/): bestseller lists built from paid orders.
- [All modules](https://slova.tech/modules/)

## Support and license

Bugs and questions: open an issue on [GitHub](https://github.com/SlovaTechModules/module-blog/issues), or write to [contact@slova.tech](mailto:contact@slova.tech). Installation and setup by us, if you prefer: [slova.tech/modules/blog](https://slova.tech/modules/blog/).

MIT — see [LICENSE](LICENSE). © 2026 Carusel Multimedia SRL, trading as Slova.

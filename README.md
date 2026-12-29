![alt XOOPS CMS](https://xoops.org/images/logoXoops4GithubRepository.png)

![alt XOOPS CMS](https://xoops.org/images/logoXoopsPhp8.png)

# wgArticle – Article Management Module for XOOPS
![module image](./assets/images/wgarticle.png)

**wgArticle** is an article management module for the XOOPS CMS. It allows administrators to create, organize and publish articles with optional categories, images and flexible display options.

The module provides several ways to present articles and categories on your website, including lists, latest entries, random entries and spotlight blocks.

## Features

### Article Management
- Create, edit, clone and delete articles.
- Assign articles to categories (optional).
- Define a title and an SEO-friendly URL slug.
- Use the XOOPS editor to create and format article content.
- Add an image to each article.
- Define the position of the image within the article.
- Set the publication status.
- Define a publication period with start and end dates.
- Control the display order using a weight value.
- Store creation and modification dates and submitter information.

### Category Management
- Create, edit and delete categories.
- Define a category name and SEO-friendly slug.
- Add a category description.
- Assign an image to a category.
- Configure image positioning and display order.
- Manage categories independently or use them to organize articles.

Categories can be disabled in the module preferences if you prefer to manage articles without a category structure.

### Flexible Article and Category Display

wgArticle provides several block types for displaying content:

**Category blocks**
- Last categories
- New categories
- Random categories
- Category spotlight

**Article blocks**
- Article lists
- New articles
- Random articles
- Article spotlight

The blocks can be configured individually and placed in the desired positions of your XOOPS website.

### Publication Control

Articles support different publication states, including:
- Offline
- Online
- Submitted
- Approved

The optional publication period allows you to define when an article should be displayed. You can enable or disable this feature in the module preferences.

### Images
- Upload images for categories and articles.
- Configure permitted image MIME types.
- Define maximum upload size.
- Configure maximum image width and height.
- Choose the image position:
    - Before the article body
    - On the left side of the body
    - On the right side of the body
    - After the article body

### Additional Features
- SEO-friendly slugs for categories and articles.
- Integrated XOOPS search support.
- Breadcrumb navigation.
- Article printing.
- PDF output (requires the TCPDF library).
- Configurable frontend and administration pagination.
- Group-based permissions.
- Configurable article sorting.
- Optional category display on the module index page.
- Multilingual language files.

## Requirements

| Component | Minimum Version |
|---|-----------------|
| XOOPS | 2.7.3           |
| PHP | 8.4             |
| ModuleAdmin | 1.2             |
| MySQL / MySQLi | 5.7.8           |

Please ensure that your server meets these requirements before installing the module.

## Installation

1. Download the latest release from the GitHub repository.
2. Extract the archive.
3. Upload the `wgarticle` directory to the `modules` directory of your XOOPS installation.
4. Log in to the XOOPS administration area.
5. Open **Modules**.
6. Install wgArticle using the module installation function.
7. Open the wgArticle administration area and configure the module preferences.

The installation process creates the required database tables automatically.

## Getting Started

After installation, the following steps are recommended:

1. Open the module administration area.
2. Configure the general module preferences.
3. Decide whether you want to use categories.
4. Create your categories, if enabled.
5. Create your first articles.
6. Set the publication status and, if enabled, the publication period.
7. Configure the article and category blocks.
8. Set the appropriate permissions for user groups.

## Module Preferences

The module provides several configuration options, including:

- General preferences
- Text editor selection
- Maximum text length for shortened content
- Image upload size and MIME types
- Maximum image dimensions
- Frontend and administration pagination
- Breadcrumb navigation
- Category usage
- Default article sorting
- Publication period handling
- Category display on the index page
- Module title display on the index page

The available settings may vary depending on the installed module version.

## Permissions

wgArticle supports permissions for controlling access to module content.

Administrators should review the group permissions after installation to ensure that users can only access the content and functions intended for them.

## Database

The module uses the following database tables:

- `wgarticle_category` – stores category information.
- `wgarticle_article` – stores article information and content.

## Support and Development

- **GitHub repository:** https://github.com/XoopsModules/wgarticle
- **XOOPS website:** https://xoops.org
- **Author:** Goffy – Wedega Webdesign Gabor
- **Website:** https://xoops.wedega.com
- **Email:** webmaster@wedega.com

Please report bugs and feature requests through the GitHub issue tracker.

Contributions, suggestions and translations are welcome.

## License

wgArticle is released under the **GNU General Public License (GPL) version 2.0 or later**.

## Credits

Developed by **Goffy – Wedega Webdesign Gabor**, with credits to the XOOPS Development Team.

---

**wgArticle – Flexible article management for your XOOPS website.**
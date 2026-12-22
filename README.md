\# Miritech Tools



A custom WordPress plugin for managing and displaying

a dynamic business services catalog.



Developed by Miritech Industries as a practical

WordPress development and portfolio project.



\## Version



1.1.0



\## Features



\- Custom Post Types for business services.

\- Custom taxonomies for service classification.

\- Custom metadata for service technologies.

\- Custom administrative Meta Boxes.

\- Custom columns in the WordPress admin dashboard.

\- Dynamic service catalog using WP\_Query.

\- Responsive service cards.

\- Interactive filtering using vanilla JavaScript.

\- Elementor integration through shortcodes.

\- Configurable contact button.

\- REST API with permission-based access.

\- Plugin activation and deactivation hooks.

\- Modular PHP architecture.



\## Technologies



\- PHP

\- WordPress Plugin API

\- MySQL

\- HTML5

\- CSS3

\- JavaScript

\- REST API

\- WP-CLI



\## Installation



1\. Copy the miritech-tools directory into wp-content/plugins/.

2\. Activate Miritech Tools from the WordPress Plugins menu.

3\. Create services from the Services administration menu.

4\. Create and assign service categories.

5\. Enter the technologies associated with each service.

6\. Insert the services shortcode into a WordPress page.



\## Shortcodes



Display the dynamic services catalog:



\[miritech\_services]



Display the default contact button:



\[miritech\_contact]



Display a contact button with a custom label:



\[miritech\_contact label="Request a quote"]



Shortcodes can be used in the WordPress block editor

or through the Elementor Shortcode widget.



\## REST API



Endpoint:



/wp-json/miritech/v1/contact



Supported methods:



\- GET: Retrieve public contact button configuration.

\- POST: Update the default contact button label.



POST requests require authentication and the

manage\_options capability.



Example response:



```json

{

&#x20;   "label": "Request a quote",

&#x20;   "url": "https://example.com/contact/"

}

```



\## Project Structure



```text

miritech-tools/

├── miritech-tools.php

├── assets/

│   ├── miritech-tools.css

│   └── miritech-tools.js

└── includes/

&#x20;   ├── admin.php

&#x20;   ├── metadata.php

&#x20;   ├── post-types.php

&#x20;   ├── rest-api.php

&#x20;   ├── settings.php

&#x20;   ├── shortcodes.php

&#x20;   └── taxonomies.php

```



\## Development and Testing



Developed using Local for WordPress.



Test environment:



\- PHP 8.3.37

\- MySQL 8.4.0

\- WP-CLI 2.12.0

\- Elementor 4.4.3



Manual tests performed:



\- PHP syntax validation.

\- Plugin activation and deactivation.

\- Service creation and deletion.

\- Metadata management.

\- Administrative columns.

\- Taxonomy management.

\- Dynamic category filtering.

\- REST API authentication and permissions.

\- Data persistence.



\## Data Retention



Plugin deactivation preserves existing services,

metadata, categories and configuration.



\## Project Status



Portfolio and educational project.

Production readiness and broader compatibility

have not been independently assessed.



\## Author



Jaime Adasme



Miritech Industries



Software Development \& Business Solutions



\## License



GPL-2.0-or-later.



Copyright (c) 2026 Jaime Adasme.



See the LICENSE file for details.


# Sidocode Availability Indicators for WooCommerce

Display beautiful colored bullet points next to WooCommerce stock messages. Customize messages based on stock levels with green, yellow, and red indicators to improve customer experience and create urgency.

## 🚀 Key Features

- **Colored Bullet Points**: Green 🟢, Yellow 🟡, Red 🔴, and Black ⚫ indicators for at-a-glance status.
- **Customizable Messages**: Set unique messages for high, medium, and low stock levels.
- **Simple Mode**: A one-click override to show "In stock, ready to ship" for all in-stock products.
- **Dynamic Quantity**: Use the `{quantity}` placeholder to show real-time stock numbers.
- **Urgency Messaging**: Special settings for single-item warnings.
- **Developer Ready**: Includes Composer and NPM configurations for linting, formatting, and building.

---

## 🛠 Installation

1. Upload the `sidocode-availability-indicators-for-woocommerce` directory to your `/wp-content/plugins/` folder.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Access settings via **Settings → Sidocode Availability Indicators**.

---

## ⚙️ How to Use

### Basic Configuration
Navigate to the settings page to toggle **Enable Custom Stock Messages**. 

- **Simple Mode**: When checked, all in-stock products show a green dot with a generic "In stock" message.
- **Advanced Mode**: Uncheck Simple Mode to customize thresholds for:
    - **High Stock (Green)**: Minimum quantity and message.
    - **Medium Stock (Yellow)**: Alert quantity and message (supports `{quantity}`).
    - **Low Stock (Red)**: Maximum quantity and message (supports `{quantity}`).
    - **Single Item**: Specific message for when only 1 item remains.

### Use Placeholders
In your messages, use `{quantity}` to dynamically insert the current stock level.
*Example: "Only {quantity} left in our warehouse!"*

---

## 👨‍💻 Development

The plugin is equipped with modern development tools to ensure code quality and standard compliance.

### PHP Development (Composer)
Ensure you have [Composer](https://getcomposer.org/) installed.

```bash
# Install dependencies
composer install

# Run PHP linting (PHPCS)
composer run lint

# Automatically fix PHP coding standards (PHPCBF)
composer run format

# Generate translation files (.pot)
composer run make-pot
```

### JS/CSS Development (NPM)
Ensure you have [Node.js and NPM](https://nodejs.org/) installed.

```bash
# Install dependencies
npm install

# Run JS and CSS linting
npm run lint

# Automatically format JS and CSS files
npm run format

# Package the plugin into a ZIP file
npm run zip
```

---

## 📋 Requirements

- **WordPress**: 5.0+
- **WooCommerce**: 6.0+
- **PHP**: 7.2+

---

## 📄 License

This project is licensed under the GPL-2.0-or-later License.

---

## 🙌 Credits

Developed with ❤️ by Abidemi Kusimo.

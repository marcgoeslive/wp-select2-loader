# Select2 Loader (Local)

**Version:** 1.0  
**Author:** Forge12 Interactive GmbH

## Description

The **Select2 Loader (Local)** plugin for WordPress loads the Select2 library (CSS and JS) locally from the plugin directory. Select2 is a powerful jQuery plugin that provides features such as responsive dropdowns with search functionality.

This plugin ensures that the required resources are not loaded remotely but directly from the plugin directory, improving loading speed and avoiding issues with third-party servers.

---

## How It Works

The plugin:
1. Registers the **CSS** and **JS** files of the Select2 library locally from the `assets` folder of the plugin.
2. Automatically loads these resources in the WordPress environment (frontend), so they can be used without manual integration.

---

## Installation

1. Upload the plugin files to your WordPress plugin folder (`wp-content/plugins`).
2. Install the plugin via WordPress Plugin Manager.

---

## Notes

- **Bootstrap Dependencies**: If your theme already uses another version of Select2 or jQuery, this might cause conflicts.
- **Versioning**: The Select2 version in this plugin is `4.1.0`. Ensure that the CSS and JS files match this version.
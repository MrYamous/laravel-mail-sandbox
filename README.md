# Laravel Mail Sandbox

A Laravel package to capture and inspect outgoing emails in your application. Perfect for testing and debugging email sending without actually sending them.

This package is inspired by tools like [Mailhog](https://github.com/mailhog/MailHog), [Mailcatcher](https://github.com/dockage/mailcatcher) or [Mailbase](https://github.com/tkeer/mailbase) package for Laravel.

---

## Features

- ✉️ **Store outgoing mails**: Store outgoing mails and save them in the database
- 🧾 **View mail history**: Browse a paginated list of sent mails
- 🔍 **Inspect individual mails**: View full content of each email via a simple JSON endpoint
- ⚡ **Lightweight and local**: No real emails are sent; everything stays inside your database

## License

This bundle is released under the MIT License. See the [LICENSE](LICENSE.md) file for details.

## Support

If you encounter any issues or have questions, please [open an issue](https://github.com/mryamous/laravel-mail-sandbox/issues) on GitHub.
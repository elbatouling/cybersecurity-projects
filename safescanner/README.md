<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## Google Safe Browsing Integration

This application includes integration with Google Safe Browsing v4 API to check URLs for malware, phishing, and other security threats.

### Setup Instructions

1. **Get Google Safe Browsing API Key:**
   - Go to [Google Cloud Console](https://console.cloud.google.com/)
   - Create a new project or select an existing one
   - Enable the "Safe Browsing API" from the API Library
   - Create credentials (API Key) for the Safe Browsing API
   - Copy your API key

2. **Configure Environment Variables:**
   Add the following to your `.env` file:
   ```env
   SAFE_BROWSING_API_KEY=your_api_key_here
   SAFE_BROWSING_CLIENT_ID=your_app_name
   SAFE_BROWSING_CLIENT_VERSION=1.0.0
   ```

3. **Test the Integration:**
   Use the test URL provided by Google to verify your setup:
   ```
   http://testsafebrowsing.appspot.com/apiv4/ANY_PLATFORM/MALWARE/URL/
   ```
   This URL should return a threat match when scanned.

### API Endpoints

- `POST /api/scan-url` - Scan a single URL
  - Body: `{"url": "https://example.com"}`
  - Response: `{"success": true, "safe": true/false, "matches": [...], "cached": false}`

- `POST /api/scan-urls` - Scan multiple URLs (up to 10)
  - Body: `{"urls": ["https://example.com", "https://google.com"]}`
  - Response: `{"success": true, "results": {...}}`

### Features

- **Caching:** Results are cached for 1 hour to reduce API calls
- **Rate Limiting:** API endpoints are limited to 20 requests per minute
- **Error Handling:** Graceful handling of API errors and network issues
- **Validation:** Input validation for URLs
- **Security:** API key is never exposed to clients

### Demo Interface

Visit `/scan` to see a demo interface for testing the URL scanner.

### Running Tests

```bash
php artisan test --filter=UrlScanTest
```

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

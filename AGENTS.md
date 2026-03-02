# AGENTS.md

## Cursor Cloud specific instructions

### Tech Stack
- **Web app**: Core PHP 8.3 (no framework), served via PHP built-in server in dev
- **Mobile app**: Flutter 3.41+ / Dart 3.11+
- **Testing**: PHPUnit 12.x, PHPStan level 6, PHP CS Fixer (PSR-12)
- **Package manager**: Composer

### Running the PHP dev server
```bash
php -S 0.0.0.0:8080 -t public
```
The web app is accessible at `http://localhost:8080`. The entry point is `public/index.php`.

### Lint / Static Analysis
```bash
vendor/bin/phpstan analyse            # Static analysis (level 6)
vendor/bin/php-cs-fixer fix --dry-run --diff  # Code style check (PSR-12)
```

### Tests
```bash
vendor/bin/phpunit                    # Run all tests
```

### Flutter (mobile app)
Flutter SDK is installed at `/opt/flutter`. Only web/CLI targets are available in the cloud environment (no Android SDK). For Flutter-specific work:
```bash
flutter analyze
flutter test
```
Note: `flutter doctor` will show Android toolchain errors — this is expected in the cloud VM.

### Caveats
- PHP's built-in dev server is single-threaded; concurrent requests will queue.
- The `vendor/` directory is not committed; always run `composer install` after pulling.
- Flutter path is in `~/.bashrc`; new shells pick it up automatically.

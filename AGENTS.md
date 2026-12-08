# sdk-sportypay-php

PHP client for the SPORTYpay API. Composer package `sportypay/php-sdk`. PHP `^8.2` with the `curl` and `json` extensions. No development dependencies, test suite, or CI config are committed.

## Source

PSR-4 `Sportypay\SDK\` maps to `src/`.

- `src/Client/Client.php` — client class `Sportypay\SDK\Client\Client`. Every request sends `User-Agent: sportypay-php-sdk/<version>`, the version Composer installed.
- `src/Resources/` — entities, shops, customers, orders, users, statistics, shop stats, payments, invitations
- `src/Contracts/` — enums shared with the API (payment methods, instalments, order status, PSP, discounts)
- `src/Exceptions/` — `ApiException`, `AuthenticationException`, `ValidationException`, `NotFoundException`

Endpoint notes live in `docs/` (`orders.md`, `shops.md`, `payments.md`, `sales-attests.md`, and the other resource files). api-sportypay serves them as its API documentation. Order amounts in `docs/orders.md` are integer cents.

## Publishing

`.github/workflows/github-mirror.yml` pushes this folder to `github.com/sportyneo-hq/sportypay-php-sdk` (`master`) when `main` changes. The monorepo's release tags are not pushed there: the SDK has no versions yet, and a date tag would rank above any future semantic version in Composer. List changes under "Unreleased" in `CHANGELOG.md`.

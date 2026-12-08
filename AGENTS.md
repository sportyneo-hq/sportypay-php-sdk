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

`.github/workflows/github-mirror.yml` pushes this folder to `github.com/sportyneo-hq/sportypay-php-sdk` (`master`) when `main` changes. The SDK has its own semantic versions, independent of the monorepo's release tags:

1. Under a new heading in `CHANGELOG.md`, list the changes since the last version. A breaking change bumps the major version.
2. Once that change is on `main`, tag the `main` commit `sdk-sportypay-php/vX.Y.Z` and push the tag. The workflow pushes it to the SDK repository as `vX.Y.Z`.

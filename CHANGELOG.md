# Changelog

All notable changes to `sportypay/php-sdk`.

## Unreleased

The SDK is now `sportypay/php-sdk`, from `github.com/sportyneo-hq/sportypay-php-sdk`. It replaces `sportyneo/php-sdk` from `github.com/sportyneo/sportyneo-php-client`, which receives no more updates.

### Breaking changes

- The Composer package is now `sportypay/php-sdk` instead of `sportyneo/php-sdk`.
- The PHP namespace is now `Sportypay\SDK` instead of `Sportyneo\SDK`. For example, `Sportyneo\SDK\Client\Client` is now `Sportypay\SDK\Client\Client`.
- The package now declares that it needs the `curl` and `json` PHP extensions.

### Changes

- Requests send `User-Agent: sportypay-php-sdk/<version> PHP/<php version>`.
- The SDK is published under the MIT license (`LICENSE`), as the README already stated.
- The default `baseUrl` of `Client` is now `https://api.sportypay.eu`. The former `https://api.sportyneo.com` keeps working during the migration; pass it explicitly as `baseUrl` to keep using it.

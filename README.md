# MageMatch CRM Integration for Magento 2

Magento 2 module for CRM contact synchronization, CRM request formatting, and access-token backed CRM API actions.

**Composer Package:** `magematch/magento2-crm-integration`  
**Magento Module:** `Rameera_CrmIntegration`

## Features

- Builds CRM contact payloads for external sync requests
- Creates, searches, and updates contacts through CRM service actions
- Uses shared integration HTTP client and access-token services
- Provides configurable CRM endpoint and payload settings in admin

## Requirements

| Dependency | Version |
|---|---|
| PHP | `^8.1 || ^8.2 || ^8.3 || ^8.4` |
| `magento/framework` | `^103.0` |
| `magematch/magento2-integration` | `^1.0` |

## Installation

```bash
composer require magematch/magento2-crm-integration
bin/magento module:enable Rameera_CrmIntegration
bin/magento setup:upgrade
bin/magento cache:flush
```

## Compatibility Notes

- This package is published under the `magematch` Composer vendor and GitHub organization.
- The Magento module name remains `Rameera_CrmIntegration` for backward compatibility.
- The shared base dependency is the Composer package `magematch/magento2-integration`, which provides the Magento module `Rameera_Integration`.

## License

MIT — see [LICENSE](LICENSE).

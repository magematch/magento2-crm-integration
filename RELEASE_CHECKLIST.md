# Release Checklist — magematch/magento2-crm-integration

## Pre-release
- [ ] `composer validate --no-check-lock --strict` passes
- [ ] All PHP files pass `php -l`
- [ ] All XML files are well-formed
- [ ] Shared dependency `magematch/magento2-integration` is available and installable
- [ ] `registration.php`, `composer.json`, and `etc/module.xml` use `Rameera_CrmIntegration`
- [ ] All PHP classes autoload under `Rameera\\CrmIntegration\\`
- [ ] CRM contact create, update, and search actions are wired correctly

## Release
- [ ] Tag release: `git tag v1.0.0 && git push --tags`
- [ ] Publish package on Packagist

## Post-release
- [ ] Run `bin/magento setup:upgrade`
- [ ] Flush Magento cache
- [ ] Verify admin CRM configuration values are readable
- [ ] Verify contact sync requests authenticate successfully

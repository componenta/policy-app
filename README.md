# Policy application integration

This package is deprecated. Register `Componenta\Policy\ConfigProvider` from
`componenta/policy` directly and remove `componenta/policy-app` from your dependencies.

Policy resolution uses native attributes in every environment. Each resolution
creates attribute policies and invokes configured factories again. Explicitly
registered policy objects retain their application-defined lifetime.

Disk compilation has been removed. Remove `compiled_policies`,
`compiled_policies_file` and `compiled_policies_strict` from your policy settings;
old artifacts are unused. No policy builder is registered by `app:build`.

The empty legacy `Componenta\Policy\App\ConfigProvider` remains available so an
existing generated provider list can be regenerated during migration.

The supported combinations are Config 3 with Policy 3 and Config 4 with Policy 4.
Policy 4 requires PHP 8.5.13 or later and uses the configured enforcer to handle
missing policies. Applications that depend on Policy 3 behavior can declare
`componenta/policy:^3.0` directly.

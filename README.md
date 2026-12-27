# Zendy Usario

User management, authentication and RBAC for Yii2, with Bootstrap 5 views. Fork of 
[2amigos/yii2-usuario](https://github.com/2amigos/yii2-usuario), maintained by iZend.

Requires PHP 8.3, Yii 2.0.55 and an application that uses Bootstrap 5.

- [Install](#install)
- [Upgrade from dektrium](#upgrade-from-dektrium)
- [Upgrade from 2amigos/yii2-usuario](#upgrade-from-2amigosyii2-usuario)
- [Documentation](#documentation)

## Install

### 1. Composer

Add the repository to the `composer.json` of your application:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/izend-code/zendy-usario.git"}
]
```

```bash
composer require izend-code/zendy-usario:^2.0
```

### 2. Configuration

Web **and** console (`common/config/main.php` in the advanced template):

```php
'modules' => [
    'user' => [
        'class' => Da\User\Module::class,
        'administratorPermissionName' => 'admin',
        'mailParams' => ['fromEmail' => 'no-reply@example.com'],
    ],
],
'components' => [
    'authManager' => ['class' => yii\rbac\DbManager::class],
],
'params' => ['bsVersion' => '5.x'],
```

Remove the default `user` component with its own `identityClass` from the web configuration, and enable pretty URLs:

```php
'urlManager' => ['enablePrettyUrl' => true, 'showScriptName' => false],
```

To send e-mails the application needs a `mailer` component, ie `yiisoft/yii2-symfonymailer`.

Console only:

```php
'controllerMap' => [
    'migrate' => [
        'class' => yii\console\controllers\MigrateController::class,
        'migrationPath' => ['@app/migrations', '@yii/rbac/migrations'],
        'migrationNamespaces' => [
            'Da\User\Migration',
            'Da\User\Migration\Seed', // optional: creates the first administrator
        ],
    ],
],
```

Advanced template: delete `console/migrations/m130524_201442_init.php` first, it also creates a `user` table.

### 3. Create the tables and the administrator

```bash
./yii migrate
```

This creates the user and RBAC tables, the role `admin` and one administrator. The password is random and **shown only 
once** in the output. The role and the administrator are not created if there are users already.

Set these environment variables before you run the command to choose the values yourself:

| Variable | Default |
|---|---|
| `USER_ADMIN_USERNAME` | `admin` |
| `USER_ADMIN_EMAIL` | `admin@example.com` |
| `USER_ADMIN_PASSWORD` | random |

Log in at `/user/login` and manage the users at `/user/admin`. Set a new password from the console with 
`./yii user/password <email|username> <password>`.

## Upgrade from dektrium

For applications that use `dektrium/yii2-user` and `dektrium/yii2-rbac`. Users, passwords, roles and permissions are kept. 
**Back up the database first.**

### 1. Composer

First make sure that the last dektrium migration, `m160929_103127_add_last_login_at_to_user_table`, is applied. Then add the 
repository, see [Install](#install), and replace the packages in one go:

```bash
composer remove dektrium/yii2-user dektrium/yii2-rbac --no-update
composer require izend-code/zendy-usario:^2.0 --with-all-dependencies
```

This also removes `yiisoft/yii2-swiftmailer` and `yiisoft/yii2-bootstrap` if only dektrium required them. Install 
`yiisoft/yii2-symfonymailer` if your application uses the first one.

### 2. Configuration

Configure the module as in [Install](#install), **without** `Da\User\Migration\Seed`. Remove the `rbac` module and the 
dektrium migration paths. Rename the options of the `user` module:

| dektrium | zendy-usario |
|---|---|
| `admins` | `administrators` |
| `adminPermission` | `administratorPermissionName` |
| `modelMap` | `classMap` (`Account` is now `SocialNetworkAccount`) |
| `mailer` (`sender`, `welcomeSubject`, ...) | `mailParams` (`fromEmail`, `welcomeMailSubject`, ...) |
| `enableConfirmation` | `enableEmailConfirmation` |
| `enableUnconfirmedLogin` | `allowUnconfirmedEmailLogin` |
| `enableGeneratingPassword` | `generatePasswords` |
| `enablePasswordRecovery` | `allowPasswordRecovery` |
| `enableAccountDelete` | `allowAccountDelete` |
| `enableImpersonateUser` | `enableSwitchIdentities` |
| `rememberFor` | `rememberLoginLifespan` |
| `confirmWithin` / `recoverWithin` | `tokenConfirmationLifespan` / `tokenRecoveryLifespan` |
| `cost` | `blowfishCost` |
| `urlPrefix` / `urlRules` | `prefix` / `routes` |

### 3. Code

| dektrium | zendy-usario |
|---|---|
| `dektrium\user\models\User` | `Da\User\Model\User` |
| `dektrium\user\models\Profile` | `Da\User\Model\Profile` |
| `dektrium\user\controllers\*` | `Da\User\Controller\*` |
| `dektrium\user\filters\AccessRule` | `Da\User\Filter\AccessRuleFilter` |
| Event constants in the controllers | `Da\User\Event\*` |
| `BackendFilter`, `FrontendFilter` | Removed, deny access with `controllerMap` |
| Route `/user/admin/switch` | `/user/admin/switch-identity` |
| Routes `/rbac/*` | `/user/role`, `/user/permission`, `/user/rule` |
| Translation categories `user` and `rbac` | `usuario` |

Find what is left with `git grep -n dektrium`. Views that override dektrium views must be rewritten for Bootstrap 5.

### 4. Database

The dektrium tables are reused. Mark the first five migrations as applied and run the rest:

```bash
./yii migrate/mark "Da\User\Migration\m000000_000005_add_last_login_at"
./yii migrate
```

> **Warning**: do not skip `migrate/mark`. Without it, `migrate` tries to create the existing `user` table and fails.

## Upgrade from 2amigos/yii2-usuario

Replace the package in `composer.json` with `"izend-code/zendy-usario": "^2.0"`, add the repository, see [Install](#install), 
and run:

```bash
composer update 2amigos/yii2-usuario izend-code/zendy-usario --with-all-dependencies
./yii migrate
```

> **Warning**: do not run `composer update` with the old name in `composer.json`. Composer can then install the original 
> package from Packagist, without an error.

The namespace, configuration and tables are the same. Differences:

- The `params` need `'bsVersion' => '5.x'`.
- The Bootstrap 3 views are removed. Remove `viewPath` if it points to them.
- `security/login` has a new design and `admin/index` shows fewer columns.
- Two factor authentication by SMS is removed. Remove the key `sms` from `twoFactorAuthenticationValidators`. Users with 
  `auth_tf_type = 'sms'` **cannot log in anymore**. Switch them to email before the update:

```sql
UPDATE user SET auth_tf_type = 'email' WHERE auth_tf_enabled = 1 AND auth_tf_type = 'sms';
```

Add the table prefix of your application to `user`.

## Documentation

See the [documentation of the original](https://github.com/2amigos/yii2-usuario/tree/master/docs) for all options, events 
and guides. Different in this fork:

- `loginImage` (module option): image next to the login form, ie `@web/images/logo.svg`.
- Override views with a `pathMap` on `@Da/User/resources/views/bootstrap5`.
- Two factor authentication requires `composer require 2amigos/2fa-library:^3.0 -W`.
- There is no SMS support and there are no Bootstrap 3 views.

Run the tests with `composer install` and `composer test`. See the [changelog](CHANGELOG.md).

## License

BSD-3-Clause, see [LICENSE](LICENSE.md). Created by [2amigOS! Consulting Group](https://2amigos.us) and contributors, 
inspired by [dektrium](https://github.com/dektrium).

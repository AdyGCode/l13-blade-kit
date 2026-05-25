
create project

```shell
laravel new PROJECT_NAME --use=adygcode/l13-blade-kit
```


cd PROJECT_NAME

```shell
composer require laravel/fortify
composer install
pnpm add axios alpinejs
pnpm install
```

```shell
php artisan vendor:publish
```

```shell

php artisan migrate
```

Enabled fortify features:
- Features::registration()
- Features::resetPasswords()
- Features::emailVerification()
- Features::updateProfileInformation()
- Features::updatePasswords()
- Features::twoFactorAuthentication()

MustVerifyEmail applied to User model

Install Scotty

```shell
composer global require spatie/scotty -W
```

> Scotty is a tool that runs tasks on your remote servers over SSH. You write your tasks in a Scotty.sh file, and Scotty takes care of connecting to your servers, running each script, and showing you exactly what's happening. If you're already using Laravel Envoy, Scotty can read your existing files out of the box, so you can use it as a drop-in replacement.
> 
> https://spatie.be/docs/scotty/v1/introduction

Configure deployment as needed.


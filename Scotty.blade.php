@servers(['local' => '127.0.0.1', 'remote' => 'l13-blade-kit.staff-ag.screencraft.net.au'])

@option('branch=main')


# @task on:remote
checkUptime() {
    uptime
    df -h /
}

@task('deploy', ['on' => 'remote'])
    cd /home/forge/myapp
    git pull origin {{ $branch }}
    php artisan migrate --force
@endtask

# @task on:remote
    pullCode() {
    cd /var/www/my-app
    git pull origin main
}

# @task on:remote
clearCache() {
    cd /var/www/my-app
    php artisan cache:clear
    php artisan config:clear
    php artisan view:clear
}

<?php

namespace App\Console\Commands;

use App\Jobs\CleanupOldUsers;
use Illuminate\Console\Command;

class CleanupOldUsersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cleanup:old-users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Удаляет пользователей старше N минут (настраивается в .env)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Запуск очистки старых пользователей...');

        $minutesOld = config('cleanup.users_older_than_minutes', 60);
        $this->info("Будут удалены пользователи старше {$minutesOld} минут");

        CleanupOldUsers::dispatch();

        $this->info('Job добавлен в очередь!');

        return Command::SUCCESS;
    }
}

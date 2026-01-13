<?php

namespace App\Jobs;

use App\Repositories\UserRepository;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class CleanupOldUsers implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $userRepository = app(UserRepository::class);

        $minutesOld = config('cleanup.users_older_than_minutes', 60);

        $timestamp = now()->subMinutes($minutesOld)->timestamp;

        $deleted = $userRepository->deleteOlderThan($timestamp);

        Log::info("CleanupOldUsers: Удалено {$deleted} пользователей старше {$minutesOld} минут");
    }
}

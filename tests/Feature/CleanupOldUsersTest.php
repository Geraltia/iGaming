<?php

namespace Tests\Feature;

use App\Jobs\CleanupOldUsers;
use App\Repositories\UserRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Redis;
use Tests\TestCase;

class CleanupOldUsersTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Redis::flushdb();
    }

    public function test_cleanup_deletes_old_users(): void
    {
        Config::set('cleanup.users_older_than_minutes', 30);
        $userRepo = app(UserRepository::class);

        $oldTimestamp = now()->subMinutes(40)->timestamp;
        Redis::set('user:next_id', 1);
        Redis::hmset('user:1', [
            'id' => 1,
            'nickname' => 'old_user',
            'created_at' => now()->subMinutes(40)->toIso8601String(),
        ]);
        Redis::zadd('users:all', $oldTimestamp, 1);
        Redis::set('nickname:old_user', 1);

        $newTimestamp = now()->subMinutes(10)->timestamp;
        Redis::set('user:next_id', 2);
        Redis::hmset('user:2', [
            'id' => 2,
            'nickname' => 'new_user',
            'created_at' => now()->subMinutes(10)->toIso8601String(),
        ]);
        Redis::zadd('users:all', $newTimestamp, 2);
        Redis::set('nickname:new_user', 2);

        $job = new CleanupOldUsers();
        $job->handle();

        $this->assertFalse($userRepo->nicknameExists('old_user'));
        $this->assertNull($userRepo->findById(1));

        $this->assertTrue($userRepo->nicknameExists('new_user'));
        $this->assertNotNull($userRepo->findById(2));
    }

    public function test_cleanup_does_not_delete_recent_users(): void
    {
        Config::set('cleanup.users_older_than_minutes', 60);
        $userRepo = app(UserRepository::class);

        $userRepo->create(['nickname' => 'recent_user']);

        $job = new CleanupOldUsers();
        $job->handle();

        $this->assertTrue($userRepo->nicknameExists('recent_user'));
    }
}

<?php

namespace Tests\Feature;

use App\Repositories\UserRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Redis;
use Tests\TestCase;

class UsersListTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Redis::flushdb();
    }

    public function test_users_list_page_displays_all_users(): void
    {
        $userRepo = app(UserRepository::class);

        $userRepo->create(['nickname' => 'user_one']);
        $userRepo->create(['nickname' => 'user_two']);
        $userRepo->create(['nickname' => 'user_three']);

        $response = $this->get('/users');

        $response->assertStatus(200)
            ->assertSee('user_one')
            ->assertSee('user_two')
            ->assertSee('user_three')
            ->assertSee('Всего пользователей:')
            ->assertSee('3');
    }

    public function test_users_list_page_shows_empty_state_when_no_users(): void
    {
        $response = $this->get('/users');

        $response->assertStatus(200)
            ->assertSee('Пользователей пока нет')
            ->assertSee('Зарегистрируйте первого пользователя через API');
    }
}

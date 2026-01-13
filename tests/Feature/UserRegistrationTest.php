<?php

namespace Tests\Feature;

use App\Repositories\UserRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UserRegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Redis::flushdb();
    }

    /**
     * Test successful registration with nickname only
     */
    public function test_user_can_register_with_nickname_only(): void
    {
        $response = $this->postJson('/api/register', [
            'nickname' => 'test_user',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Пользователь успешно зарегистрирован',
            ])
            ->assertJsonPath('data.nickname', 'test_user')
            ->assertJsonPath('data.avatar', null);

        $userRepo = app(UserRepository::class);
        $this->assertTrue($userRepo->nicknameExists('test_user'));
    }

    /**
     * Test successful registration with nickname and avatar
     */
    public function test_user_can_register_with_avatar(): void
    {
        Storage::fake('public');

        $avatar = UploadedFile::fake()->create('avatar.jpg', 100, 'image/jpeg');

        $response = $this->post('/api/register', [
            'nickname' => 'test_user_with_avatar',
            'avatar' => $avatar,
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Пользователь успешно зарегистрирован',
            ])
            ->assertJsonPath('data.nickname', 'test_user_with_avatar')
            ->assertJsonPath('data.avatar', fn ($avatar) => $avatar !== null);

        Storage::disk('public')->assertExists('avatars/' . $avatar->hashName());
    }

    /**
     * Test nickname uniqueness validation
     */
    public function test_nickname_must_be_unique(): void
    {
        $userRepo = app(UserRepository::class);
        $userRepo->create(['nickname' => 'existing_user']);

        $response = $this->postJson('/api/register', [
            'nickname' => 'existing_user',
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
                'message' => 'Ошибка валидации',
                'errors' => [
                    'nickname' => ['Этот никнейм уже занят'],
                ],
            ]);
    }

    /**
     * Test nickname is required
     */
    public function test_nickname_is_required(): void
    {
        $response = $this->postJson('/api/register', []);

        $response->assertStatus(422);
    }
}

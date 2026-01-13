<?php

namespace App\Repositories;

use Illuminate\Support\Facades\Redis;

class UserRepository
{
    private const PREFIX = 'user:';
    private const ALL_USERS_KEY = 'users:all';
    private const NICKNAME_INDEX = 'nickname:';

    /**
     * Создать пользователя
     */
    public function create(array $data): array
    {
        $id = Redis::incr('user:next_id');

        $user = [
            'id' => $id,
            'nickname' => $data['nickname'],
            'avatar' => $data['avatar'] ?? null,
            'created_at' => now()->toIso8601String(),
            'updated_at' => now()->toIso8601String(),
        ];

        Redis::hmset(self::PREFIX . $id, $user);

        Redis::zadd(self::ALL_USERS_KEY, now()->timestamp, $id);

        Redis::set(self::NICKNAME_INDEX . $data['nickname'], $id);

        return $user;
    }

    /**
     * Получить пользователя по ID
     */
    public function findById(int $id): ?array
    {
        $user = Redis::hgetall(self::PREFIX . $id);

        return ! empty($user) ? $user : null;
    }

    /**
     * Получить пользователя по nickname
     */
    public function findByNickname(string $nickname): ?array
    {
        $id = Redis::get(self::NICKNAME_INDEX . $nickname);

        if (! $id) {
            return null;
        }

        return $this->findById((int)$id);
    }

    /**
     * Проверить существует ли nickname
     */
    public function nicknameExists(string $nickname): bool
    {
        return Redis::exists(self::NICKNAME_INDEX . $nickname) > 0;
    }

    /**
     * Получить всех пользователей (отсортированных по дате создания, новые первые)
     */
    public function getAll(): array
    {
        $userIds = Redis::zrevrange(self::ALL_USERS_KEY, 0, -1);

        $users = [];
        foreach ($userIds as $id) {
            $user = $this->findById((int)$id);
            if ($user) {
                $users[] = $user;
            }
        }

        return $users;
    }

    /**
     * Удалить пользователей старше определенного времени
     */
    public function deleteOlderThan(int $timestamp): int
    {
        $oldUserIds = Redis::zrangebyscore(self::ALL_USERS_KEY, 0, $timestamp);

        $deleted = 0;
        foreach ($oldUserIds as $id) {
            $user = $this->findById((int)$id);
            if ($user) {
                Redis::del(self::NICKNAME_INDEX . $user['nickname']);

                Redis::del(self::PREFIX . $id);

                Redis::zrem(self::ALL_USERS_KEY, $id);

                $deleted++;
            }
        }

        return $deleted;
    }

    /**
     * Получить общее количество пользователей
     */
    public function count(): int
    {
        return Redis::zcard(self::ALL_USERS_KEY);
    }
}

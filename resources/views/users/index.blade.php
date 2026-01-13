<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Зарегистрированные пользователи</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        h1 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }

        .stats {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            text-align: center;
        }

        .stats p {
            font-size: 18px;
            color: #666;
        }

        .stats strong {
            color: #333;
            font-size: 24px;
        }

        .users-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .user-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .user-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }

        .avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 15px;
            border: 3px solid #f0f0f0;
        }

        .avatar.no-avatar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 40px;
            font-weight: bold;
        }

        .nickname {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .user-id {
            font-size: 14px;
            color: #999;
        }

        .created-at {
            font-size: 12px;
            color: #aaa;
            margin-top: 10px;
        }

        .empty-state {
            background: white;
            padding: 60px 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .empty-state h2 {
            color: #666;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: #999;
        }

        @media (max-width: 768px) {
            .users-grid {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            }

            .avatar {
                width: 80px;
                height: 80px;
            }

            .avatar.no-avatar {
                font-size: 32px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Зарегистрированные пользователи</h1>

        <div class="stats">
            <p>Всего пользователей: <strong>{{ count($users) }}</strong></p>
        </div>

        @if(count($users) > 0)
            <div class="users-grid">
                @foreach($users as $user)
                    <div class="user-card">
                        @if($user['avatar'] ?? null)
                            <img src="{{ asset('storage/' . $user['avatar']) }}" alt="{{ $user['nickname'] }}" class="avatar">
                        @else
                            <div class="avatar no-avatar">
                                {{ strtoupper(substr($user['nickname'], 0, 1)) }}
                            </div>
                        @endif

                        <div class="nickname">{{ $user['nickname'] }}</div>
                        <div class="user-id">ID: {{ $user['id'] }}</div>
                        <div class="created-at">{{ date('d.m.Y H:i', strtotime($user['created_at'])) }}</div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <h2>Пользователей пока нет</h2>
                <p>Зарегистрируйте первого пользователя через API</p>
            </div>
        @endif
    </div>
</body>
</html>


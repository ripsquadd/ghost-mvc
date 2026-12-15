<?php

declare(strict_types=1);

use Controller\Site;
use Model\User;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Src\Application;
use Src\Exceptions\RedirectException;
use Src\Request;
use Src\Settings;
use Ripsquadd\Validator\Validator;

class SiteTest extends TestCase
{
    // Инициализируем окружение приложения перед каждым тестом
    protected function setUp(): void
    {
        parent::setUp();

        $rootDir = dirname(__DIR__);
        require_once $rootDir . '/core/helpers.php';
        Validator::extend('unique', \Validators\UniqueValidator::class);

        $GLOBALS['app'] = new Application(new Settings([
            'app' => include $rootDir . '/config/app.php',
            'db' => include $rootDir . '/config/db.php',
            'path' => include $rootDir . '/config/path.php',
        ]));
    }

    #[DataProvider('additionProvider')]
    public function testSignup(string $httpMethod, array $userData, string $expected): void
    {
        // Если проверяем занятый логин — берем реально существующий из БД
        if ($userData['login'] === 'login_is_busy') {
            $existingUser = User::first();
            $this->assertNotNull($existingUser, 'В таблице users должен быть хотя бы один пользователь для теста');
            $userData['login'] = $existingUser->login;
        }

        // Создаем мок-объект (заглушку) для Request
        $_SERVER['REQUEST_METHOD'] = $httpMethod;

        $request = $this->getMockBuilder(Request::class)
            ->onlyMethods(['all'])
            ->getMock();
        $request->method('all')->willReturn($userData);

        // Сценарий 4: ожидаем успешную регистрацию и редирект на /login
        if (str_starts_with($expected, 'Redirect:')) {
            $expectedUrl = trim(substr($expected, strlen('Redirect:')));

            try {
                (new Site())->signup($request);
                $this->fail('Ожидался редирект, но он не произошел');
            } catch (RedirectException $e) {
                $this->assertEquals($expectedUrl, $e->url);
            }

            // Проверяем, что пользователь действительно появился в БД, и удаляем тестовую запись
            $createdUser = User::where('login', $userData['login'])->first();
            $this->assertNotNull($createdUser);
            $createdUser->delete();
            return;
        }

        // Сценарии 1–3: ожидаем HTML-страницу с формой или текстом ошибки
        $html = (string) (new Site())->signup($request);
        $this->assertStringContainsString($expected, $html);
    }

    public static function additionProvider(): array
    {
        return [
            'GET request shows empty form' => [
                'GET',
                ['name' => '', 'login' => '', 'password' => ''],
                'Регистрация нового пользователя',
            ],
            'POST with empty fields returns validation errors' => [
                'POST',
                ['name' => '', 'login' => '', 'password' => ''],
                'Поле name пусто',
            ],
            'POST with existing login returns unique error' => [
                'POST',
                ['name' => 'Admin', 'login' => 'login_is_busy', 'password' => '12345'],
                'Поле login должно быть уникально',
            ],
            'POST with valid data registers user and redirects' => [
                'POST',
                ['name' => 'TestUser', 'login' => 'test_' . bin2hex(random_bytes(4)), 'password' => '12345'],
                'Redirect: /login',
            ],
        ];
    }
}

<?php

namespace Plugins\Hahasoft\SocialOnly\Listeners;

use App\Contracts\Extension\HookListenerInterface;
use App\Services\PluginSettingsService;

/**
 * 공개 이메일 가입 요청(POST /api/auth/register)에서만 셀프 가입을 닫는다.
 *
 * 코어 필터 `core.auth.self_registration_open(bool $open)` 은 호출자를 넘기지 않으므로
 * 현재 요청 경로로 구분한다. 소셜 가입은 /api/plugins/sirsoft-social_login/signup/* 경로를 쓴다.
 */
class CloseEmailSignupListener implements HookListenerInterface
{
    public const PLUGIN_ID = 'hahasoft-social_only';

    /**
     * @return array<string, array<string, mixed>>
     */
    public static function getSubscribedHooks(): array
    {
        return [
            'core.auth.self_registration_open' => ['method' => 'open', 'type' => 'filter', 'priority' => 30, 'sync' => true],
        ];
    }

    public function handle(...$args): void {}

    /**
     * @param  mixed  $open  앞선 판정
     * @return bool 열려 있으면 true
     */
    public function open(mixed $open = true): bool
    {
        if (! (bool) $open) {
            return false;
        }

        /** @var PluginSettingsService $settings */
        $settings = app(PluginSettingsService::class);
        if (! (bool) $settings->get(self::PLUGIN_ID, 'block_email_signup', true)) {
            return true;
        }

        $request = request();

        if ($request !== null && $request->isMethod('POST') && $request->is('api/auth/register')) {
            return false;
        }

        return true;
    }
}

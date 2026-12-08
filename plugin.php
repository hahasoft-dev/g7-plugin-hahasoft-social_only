<?php

namespace Plugins\Hahasoft\SocialOnly;

use App\Extension\AbstractPlugin;
use Plugins\Hahasoft\SocialOnly\Listeners\CloseEmailSignupListener;

/**
 * 소셜 전용 가입 플러그인.
 *
 * 공개 이메일 가입 API(POST /api/auth/register)에서만 「셀프 가입 열림」 판정을 닫는다.
 * 소셜 로그인 플러그인의 가입 완료 경로는 다른 주소를 쓰므로 영향을 받지 않는다.
 * 설정 「이메일 가입 막기」로 플러그인을 켜 둔 채 동작을 끌 수 있다.
 */
class Plugin extends AbstractPlugin
{
    /**
     * @return array<class-string>
     */
    public function getHookListeners(): array
    {
        return [
            CloseEmailSignupListener::class,
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function getSettingsSchema(): array
    {
        return [
            'block_email_signup' => [
                'type' => 'boolean',
                'default' => true,
                'label' => [
                    'ko' => '이메일 가입 막기',
                    'en' => 'Block email signup',
                ],
                'hint' => [
                    'ko' => '끄면 플러그인을 켜 둔 채로도 이메일 가입이 다시 열립니다.',
                    'en' => 'Turn off to reopen email signup while keeping the plugin active.',
                ],
                'required' => false,
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function getConfigValues(): array
    {
        return [
            'block_email_signup' => true,
        ];
    }
}

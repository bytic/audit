<?php

namespace ByTIC\Audit\Tests\Application\Library\View;

use ByTIC\Audit\Tests\AbstractTestCase;
use Nip\Container\Container;

class AuditListTest extends AbstractTestCase
{
    public function test_list_shows_collapsible_metadata_and_escapes_user_name()
    {
        $html = $this->renderTrail(['field' => 'changed']);

        self::assertStringContainsString('class="table-responsive"', $html);
        self::assertStringContainsString('<details', $html);
        self::assertStringContainsString('changed', $html);
        self::assertStringContainsString('&lt;script&gt;', $html);
        self::assertStringNotContainsString('<script>alert', $html);
    }

    public function test_list_omits_empty_metadata()
    {
        $html = $this->renderTrail([]);

        self::assertStringNotContainsString('<details', $html);
        self::assertStringContainsString('Updated', $html);
    }

    private function renderTrail(array $metadata): string
    {
        $translator = \Mockery::mock();
        $translator->shouldReceive('trans')->andReturnUsing(function ($key) {
            return $key;
        });
        Container::getInstance()->set('translator', $translator);

        $user = \Mockery::mock();
        $user->shouldReceive('getName')->andReturn('<script>alert</script>');
        $event = \Mockery::mock();
        $event->shouldReceive('getFormattedMessage')->andReturn('Updated');
        $date = \Mockery::mock();
        $date->shouldReceive('toDayDateTimeString')->andReturn('Date');
        $meta = \Mockery::mock();
        $meta->shouldReceive('toArray')->andReturn($metadata);
        $trail = \Mockery::mock(\stdClass::class);
        $trail->shouldReceive('getUser')->andReturn($user);
        $trail->shouldReceive('getEvent')->andReturn($event);
        $trail->metadata = $meta;
        $trail->performed_at = $date;
        $trail->created_at = $date;

        $trails = [$trail];
        ob_start();
        include PROJECT_BASE_PATH . '/resources/views/admin/trails/lists/list-model.php';
        return ob_get_clean();
    }
}

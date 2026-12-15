<?php

namespace Appoly\MailWeb\Tests\Unit;

use Appoly\MailWeb\Tests\MailWebTestCase;

class RouteTest extends MailWebTestCase
{
    public function test_a_user_can_see_mail_web(): void
    {
        $this->get('/mailweb')->assertOk();
    }
}

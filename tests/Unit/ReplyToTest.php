<?php

namespace Appoly\MailWeb\Tests\Unit;

use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Address;
use Illuminate\Mail\Events\MessageSending;
use Appoly\MailWeb\Tests\MailWebTestCase;
use Appoly\MailWeb\Http\Models\MailwebEmail;

class ReplyToTest extends MailWebTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('migrate');
    }

    public function test_reply_to_addresses_are_captured_and_displayed(): void
    {
        $message = (new Email)->from('sender@example.com')->to('recipient@example.com')
            ->replyTo(new Address('help@example.com', 'Support'), 'team@example.com');
        event(new MessageSending($message));

        $email = MailwebEmail::sole();
        $expected = [
            ['address' => 'help@example.com', 'name' => 'Support'],
            ['address' => 'team@example.com', 'name' => ''],
        ];

        $this->getJson('/mailweb/emails')->assertJsonPath('data.0.reply_to', $expected);
        $this->getJson("/mailweb/emails/{$email->id}")->assertJsonPath('reply_to', $expected);

        $email->update(['share_enabled' => true]);
        $this->get($email->share_url)->assertOk()
            ->assertSeeInOrder(['Reply-To:', 'Support', 'help@example.com', 'team@example.com']);
    }

    public function test_no_reply_to_is_inferred_from_the_sender(): void
    {
        event(new MessageSending((new Email)->from('sender@example.com')->to('recipient@example.com')));

        $email = MailwebEmail::sole();
        $this->assertSame([], $email->reply_to);
        $email->update(['share_enabled' => true]);
        $this->get($email->share_url)->assertOk()->assertDontSee('Reply-To:');
    }
}

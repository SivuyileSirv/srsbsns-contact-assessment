<?php

declare(strict_types=1);

namespace App\Tests\Functional\Contact;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class ContactFormTest extends WebTestCase
{
  public function testContactPageLoadsSuccessfully(): void
  {
    $client = static::createClient();

    $client->request('GET', '/');

    self::assertResponseIsSuccessful();

    self::assertSelectorTextContains(
      'h1',
      'Let’s Talk Serious Business.',
    );
  }

  public function testContactFormValidationFailsWithEmptyData(): void
  {
    $client = static::createClient();

    $crawler = $client->request('GET', '/');

    $form = $crawler->selectButton(
      'Submit Contact Request'
    )->form();

    $client->submit($form, [
      'contact_form[name]' => '',
      'contact_form[email]' => '',
      'contact_form[phone]' => '',
      'contact_form[message]' => '',
    ]);

    self::assertResponseStatusCodeSame(422);
  }

  public function testContactFormSubmitsSuccessfully(): void
  {
    $client = static::createClient();

    $crawler = $client->request('GET', '/');

    $form = $crawler->selectButton(
      'Submit Contact Request'
    )->form();

    $client->submit($form, [
      'contact_form[name]' => 'Sivuyile Parkies',
      'contact_form[email]' => 'hello@sivuyileparkies.co.za',
      'contact_form[phone]' => '+27844558874',
      'contact_form[message]' => 'Functional testing the contact form.',
    ]);

    self::assertResponseRedirects('/');

    $client->followRedirect();

    self::assertSelectorExists('.alert');
  }
}
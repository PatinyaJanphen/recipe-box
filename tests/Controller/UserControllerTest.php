<?php
namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

class UserControllerTest extends WebTestCase
{
    public function testProfileShowRedirectIfNotAuth(): void
    {
        $client = static::createClient();
        $client->request('GET', '/profile');
        $this->assertTrue(
            $client->getResponse()->isRedirect(),
            'ผู้ใช้ที่ไม่ได้ล็อกอินควรถูก redirect ไปยังหน้าล็อกอิน'
        );
    }
}

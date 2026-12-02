<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Changes the email of an existing user within a real request, so tests can check
 * that the change is still visible to the Doctrine module after a kernel reboot (#252).
 */
final class ChangeUserEmailController extends AbstractController
{
    public function __invoke(Request $request, UserRepository $users, EntityManagerInterface $em): Response
    {
        $user = $users->getByEmail($request->query->getString('from'))
            ?? throw $this->createNotFoundException();

        $user->setEmail($request->query->getString('to'));
        $em->flush();

        return new Response('Changed');
    }
}

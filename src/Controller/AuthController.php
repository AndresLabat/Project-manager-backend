<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Routing\Attribute\Route;

/**
 * AuthController
 * 
 * This controller defines the /api/login route for the security firewall.
 * The login() method is never executed because the firewall intercepts the request
 * and handles authentication automatically using json_login.
 */
class AuthController extends AbstractController
{
    #[Route('/api/login', name: 'api_login', methods: ['POST'])]
    public function login(): void
    {
        // This method is never executed
        // The firewall handles everything automatically
        // We only need to define the route so the firewall recognizes it
    }
}


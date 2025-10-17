<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/home', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('home/index.html.twig', [
            'controller_name' => 'HomeController',
            
        ]);}
         #[Route('/hi/{name}', name: 'app_home_hi')]
    public function hi($name): Response
    {
        return new Response('Hi '.$name);
    }

#[Route('/hello/{name}/{age}', name: 'app_home_hello')]
    public function hello($name, $age): Response
    {
 $products = [
        ['name' => 'PC', 'price' => 1200],
        ['name' => 'Phone', 'price' => 800],
        ['name' => 'Tablet', 'price' => 500],
    ];

        return $this ->render('home/hello.html.twig' ,[
"name"=>$name,
"age"=>$age,
"products" => []

        ]);
    }

    }


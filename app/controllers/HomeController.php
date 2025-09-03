<?php

namespace App\Controllers;

use Core\Controller;
use App\Models\Product;

class HomeController extends Controller
{
    public function index(): void
    {
        $productModel = new Product();
        $featuredProducts = $productModel->getFeaturedProducts(6);
        
        $this->render('home/index', [
            'featuredProducts' => $featuredProducts,
            'pageTitle' => 'Welcome to Our Artisanal Pastry Shop'
        ]);
    }

    public function about(): void
    {
        $this->render('home/about', [
            'pageTitle' => 'About Us'
        ]);
    }

    public function contact(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = $_POST['name'] ?? '';
            $email = $_POST['email'] ?? '';
            $message = $_POST['message'] ?? '';
            
            $errors = $this->validateInput($_POST, [
                'name' => 'required|min:2',
                'email' => 'required|email',
                'message' => 'required|min:10'
            ]);
            
            if (empty($errors)) {
                // Here you would typically send an email or save to database
                $this->setFlash('success', 'Thank you for your message! We will get back to you soon.');
                $this->redirect('/contact');
                return;
            }
            
            $this->render('home/contact', [
                'errors' => $errors,
                'data' => $_POST,
                'pageTitle' => 'Contact Us'
            ]);
            return;
        }
        
        $this->render('home/contact', [
            'pageTitle' => 'Contact Us'
        ]);
    }
} 
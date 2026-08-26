<?php
class HomeController
{
    public function index(): void
    {
        $restaurant = new Restaurant();
        $featured   = $restaurant->getApproved(limit: 6);
        $countries  = $restaurant->getCountries();
        $stats      = $restaurant->getPublicStats();
        require_once 'app/views/home.php';
    }
}

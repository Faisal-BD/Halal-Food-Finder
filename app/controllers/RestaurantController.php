<?php
class RestaurantController
{
    private const UPLOAD_DIR = 'uploads/restaurants/';

    private Restaurant $model;

    public function __construct()
    {
        $this->model = new Restaurant();
    }

    public function index(): void
    {
        $country = trim($_GET['country'] ?? '');
        $city    = trim($_GET['city']    ?? '');
        $search  = trim($_GET['search']  ?? '');
        $cuisine = trim($_GET['cuisine'] ?? '');

        $restaurants = $this->model->getApproved(
            $country ?: null,
            $city    ?: null,
            $search  ?: null,
            $cuisine ?: null
        );
        $countries = $this->model->getCountries();
        $cuisines  = $this->model->getCuisines();

        require_once 'app/views/restaurant/index.php';
    }

    public function details($id): void
    {
        $restaurant = $this->model->getById((int) $id);
        if (!$restaurant || $restaurant['status'] !== 'approved') {
            redirect('restaurant');
        }
        require_once 'app/views/restaurant/details.php';
    }

    public function add(): void
    {
        require_login();

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_verify();

            $name        = trim($_POST['name']        ?? '');
            $address     = trim($_POST['address']     ?? '');
            $city        = trim($_POST['city']        ?? '');
            $country     = trim($_POST['country']     ?? '');
            $cuisine     = trim($_POST['cuisine']     ?? '');
            $phone       = trim($_POST['phone']       ?? '');
            $description = trim($_POST['description'] ?? '');

            if ($name === '' || $address === '' || $city === '' || $country === '') {
                $error = 'Name, address, city and country are required.';
            } else {
                $imageName = save_uploaded_image($_FILES['image'] ?? [], self::UPLOAD_DIR, $uploadError);

                if ($uploadError) {
                    $error = $uploadError;
                } else {
                    $data = compact('name', 'address', 'city', 'country', 'cuisine', 'phone', 'description');
                    $data['image'] = $imageName;

                    if ($this->model->add($data, (int) $_SESSION['user_id'])) {
                        flash('success', 'Restaurant submitted! It will appear after admin approval. JazakAllah Khair!');
                        redirect('restaurant');
                    }
                    $error = 'Could not save the restaurant. Please try again.';
                }
            }
        }

        require_once 'app/views/restaurant/add.php';
    }
}

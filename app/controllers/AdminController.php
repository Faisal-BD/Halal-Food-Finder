<?php
class AdminController
{
    private const UPLOAD_DIR = 'uploads/restaurants/';

    private Restaurant $restaurant;
    private User $user;

    public function __construct()
    {
        if (!is_admin()) {
            flash('error', 'Admin access required. Please log in.');
            redirect('auth/login');
        }
        $this->restaurant = new Restaurant();
        $this->user       = new User();
    }

    public function index(): void
    {
        $counts  = $this->restaurant->getCounts();
        $all     = $this->restaurant->getAll();
        $pending = array_values(array_filter($all, fn($r) => $r['status'] === 'pending'));
        require_once 'app/views/admin/dashboard.php';
    }

    public function restaurants(): void
    {
        $restaurants = $this->restaurant->getAll();
        require_once 'app/views/admin/restaurants.php';
    }

    public function editRestaurant($id): void
    {
        $id         = (int) $id;
        $restaurant = $this->restaurant->getById($id);

        if (!$restaurant) {
            flash('error', 'Restaurant not found.');
            redirect('admin/restaurants');
        }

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
            $status      = in_array($_POST['status'] ?? '', ['pending', 'approved', 'rejected'], true)
                           ? $_POST['status'] : 'pending';

            if ($name === '' || $address === '' || $city === '' || $country === '') {
                $error = 'Name, address, city and country are required.';
            } else {
                $imageName = $restaurant['image'];
                $newImage  = save_uploaded_image($_FILES['image'] ?? [], self::UPLOAD_DIR, $uploadError);

                if ($uploadError) {
                    $error = $uploadError;
                } elseif ($newImage !== '') {
                    // Replace: remove the previous file.
                    if ($imageName && is_file(self::UPLOAD_DIR . $imageName)) {
                        @unlink(self::UPLOAD_DIR . $imageName);
                    }
                    $imageName = $newImage;
                }

                if ($error === '') {
                    $data = compact('name', 'address', 'city', 'country', 'cuisine', 'phone', 'description', 'status');
                    $data['image'] = $imageName;

                    if ($this->restaurant->update($id, $data)) {
                        flash('success', 'Restaurant updated successfully!');
                        redirect('admin/editRestaurant/' . $id);
                    }
                    $error = 'Could not update the restaurant. Please try again.';
                }
            }

            // Reload data so the form reflects the latest saved values on error.
            $restaurant = $this->restaurant->getById($id);
        }

        require_once 'app/views/admin/edit_restaurant.php';
    }

    public function approve($id): void
    {
        $this->guardPost();
        $this->restaurant->updateStatus((int) $id, 'approved');
        flash('success', 'Restaurant approved and now live.');
        redirect('admin/restaurants');
    }

    public function reject($id): void
    {
        $this->guardPost();
        $this->restaurant->updateStatus((int) $id, 'rejected');
        flash('info', 'Restaurant rejected.');
        redirect('admin/restaurants');
    }

    public function deleteRestaurant($id): void
    {
        $this->guardPost();
        $id = (int) $id;
        $r  = $this->restaurant->getById($id);
        if ($r && $r['image'] && is_file(self::UPLOAD_DIR . $r['image'])) {
            @unlink(self::UPLOAD_DIR . $r['image']);
        }
        $this->restaurant->delete($id);
        flash('success', 'Restaurant deleted.');
        redirect('admin/restaurants');
    }

    public function users(): void
    {
        $users = $this->user->getAll();
        require_once 'app/views/admin/users.php';
    }

    public function deleteUser($id): void
    {
        $this->guardPost();
        $id = (int) $id;

        // Clean up their restaurant images before the DB cascade removes the rows.
        foreach ($this->user->restaurantImages($id) as $img) {
            if ($img && is_file(self::UPLOAD_DIR . $img)) {
                @unlink(self::UPLOAD_DIR . $img);
            }
        }
        $this->user->delete($id);
        flash('success', 'User and their listings were removed.');
        redirect('admin/users');
    }

    /** All mutating admin actions must arrive as verified POST requests. */
    private function guardPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('admin/restaurants');
        }
        csrf_verify();
    }
}

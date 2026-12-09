<?php
declare(strict_types=1);

$section = (string) get('section', 'sellers');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = post('form_action');
    if ($action === 'add_seller') {
        Db::insert('sellers', [
            'seller_name' => (string) post('seller_name'),
            'seller_type' => (string) post('seller_type'),
            'contact_person' => (string) post('contact_person'),
            'email' => (string) post('email'),
            'mobile' => (string) post('mobile'),
            'business_type' => (string) post('business_type', 'Insurance'),
        ]);
        flash('success', 'Seller added');
    }
    if ($action === 'add_staff') {
        Db::insert('staff', [
            'name' => (string) post('name'),
            'email' => (string) post('email'),
            'mobile' => (string) post('mobile'),
            'role_label' => (string) post('role_label'),
            'zone' => (string) post('zone'),
        ]);
        flash('success', 'Staff added');
    }
    if ($action === 'add_mmv') {
        Db::insert('mmv', [
            'make' => (string) post('make'),
            'model' => (string) post('model'),
            'variant' => (string) post('variant'),
            'vehicle_type' => (string) post('vehicle_type'),
        ]);
        flash('success', 'MMV added');
    }
    if ($action === 'add_group') {
        Db::insert('buyer_groups', [
            'group_name' => (string) post('group_name'),
            'business' => (string) post('business', 'Insurance'),
            'vehicle_type' => (string) post('vehicle_type'),
            'region' => (string) post('region'),
            'state' => (string) post('state'),
            'city' => (string) post('city'),
            'seller' => (string) post('seller'),
        ]);
        flash('success', 'Group added');
    }
    if ($action === 'add_city') {
        Db::insert('cities', [
            'state_id' => (int) post('state_id'),
            'name' => (string) post('name'),
        ]);
        flash('success', 'City added');
    }
    redirect('index.php?page=masters&section=' . urlencode($section));
}

$sellers = Db::fetchAll('SELECT * FROM sellers ORDER BY id DESC');
$staffRows = Db::fetchAll('SELECT * FROM staff ORDER BY id DESC');
$mmv = Db::fetchAll('SELECT * FROM mmv ORDER BY id DESC LIMIT 200');
$groups = Db::fetchAll('SELECT * FROM buyer_groups ORDER BY id DESC');
$states = Db::fetchAll('SELECT * FROM states ORDER BY name');
$cities = Db::fetchAll('SELECT c.*, s.name AS state_name FROM cities c JOIN states s ON s.id = c.state_id ORDER BY c.id DESC LIMIT 200');

admin_render('masters', [
    'admin' => $admin,
    'page' => 'masters',
    'pageTitle' => 'Masters',
    'section' => $section,
    'sellers' => $sellers,
    'staffRows' => $staffRows,
    'mmv' => $mmv,
    'groups' => $groups,
    'states' => $states,
    'cities' => $cities,
]);

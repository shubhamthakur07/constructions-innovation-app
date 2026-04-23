<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', '\App\Controllers\Home::index');

// Authentication Routes
$routes->group('auth', function ($routes) {
    $routes->get('login', '\App\Controllers\Auth::login');
    $routes->post('attemptLogin', '\App\Controllers\Auth::attemptLogin');
    $routes->get('logout', '\App\Controllers\Auth::logout');
    $routes->get('verify-2fa', '\App\Controllers\Auth::verify2fa');
    $routes->post('process-2fa', '\App\Controllers\Auth::process2fa');
});

// Newsletter Public Routes
$routes->post('newsletter/subscribe', '\App\Controllers\Newsletter::subscribe');
$routes->get('newsletter/verify/(:segment)', '\App\Controllers\Newsletter::verify/$1');
$routes->get('newsletter/track/(:num)/(:num)/(:segment)', '\App\Controllers\Newsletter::track/$1/$2/$3');

// Admin Routes (Protected)
$routes->group('admin', ['filter' => 'admin'], function ($routes) {
    // ... existing routes ...
    $routes->get('dashboard', '\App\Controllers\Admin\Dashboard::index');
    // ...
    // Newsletter Admin Routes
    $routes->get('newsletter', '\App\Controllers\Admin\Newsletter::index');
    $routes->get('newsletter/broadcast', '\App\Controllers\Admin\Newsletter::broadcast');
    $routes->post('newsletter/send', '\App\Controllers\Admin\Newsletter::sendBroadcast');
    $routes->get('newsletter/history', '\App\Controllers\Admin\Newsletter::history');
    $routes->get('newsletter/delete/(:num)', '\App\Controllers\Admin\Newsletter::deleteSubscriber/$1');

    // ... existing routes continues ...

    $routes->get('lang/(:segment)', '\App\Controllers\Admin\Dashboard::setLanguage/$1');

    // Blog Posts
    $routes->get('posts', '\App\Controllers\Admin\Posts::index');
    $routes->get('posts/create', '\App\Controllers\Admin\Posts::create');
    $routes->post('posts/store', '\App\Controllers\Admin\Posts::store');
    $routes->get('posts/edit/(:num)', '\App\Controllers\Admin\Posts::edit/$1');
    $routes->post('posts/update/(:num)', '\App\Controllers\Admin\Posts::update/$1');
    $routes->get('posts/delete/(:num)', '\App\Controllers\Admin\Posts::delete/$1');

    // Projects
    $routes->get('projects', '\App\Controllers\Admin\Projects::index');
    $routes->get('projects/create', '\App\Controllers\Admin\Projects::create');
    $routes->post('projects/store', '\App\Controllers\Admin\Projects::store');
    $routes->get('projects/edit/(:num)', '\App\Controllers\Admin\Projects::edit/$1');
    $routes->post('projects/update/(:num)', '\App\Controllers\Admin\Projects::update/$1');
    $routes->get('projects/delete/(:num)', '\App\Controllers\Admin\Projects::delete/$1');

    // Settings
    $routes->get('settings', '\App\Controllers\Admin\Settings::index');
    $routes->post('settings/update', '\App\Controllers\Admin\Settings::update');
    $routes->post('settings/regenerate-content', '\App\Controllers\Admin\Settings::regenerateContent');
    $routes->post('settings/optimize-images-scan', '\App\Controllers\Admin\Settings::optimizeImagesScan');
    $routes->post('settings/optimize-images-batch', '\App\Controllers\Admin\Settings::optimizeImagesBatch');
    $routes->post('settings/minify-assets-scan', '\App\Controllers\Admin\Settings::minifyAssetsScan');
    $routes->post('settings/minify-assets-batch', '\App\Controllers\Admin\Settings::minifyAssetsBatch');
    $routes->post('settings/minify-assets-toggle', '\App\Controllers\Admin\Settings::minifyAssetsToggle');
    $routes->post('settings/minify-assets-purge', '\App\Controllers\Admin\Settings::minifyAssetsPurge');
    $routes->post('settings/generate-chunks', '\App\Controllers\Admin\Settings::generateChunks');
    $routes->post('settings/purge-chunks', '\App\Controllers\Admin\Settings::purgeChunks');
    $routes->post('settings/clear-cache', '\App\Controllers\Admin\Settings::clearCache');
    $routes->post('settings/html-minify-toggle', '\App\Controllers\Admin\Settings::htmlMinifyToggle');

    // Pages
    $routes->get('pages', '\App\Controllers\Admin\Pages::index');
    $routes->get('pages/create', '\App\Controllers\Admin\Pages::create');
    $routes->post('pages/store', '\App\Controllers\Admin\Pages::store');
    $routes->get('pages/edit/(:num)', '\App\Controllers\Admin\Pages::edit/$1');
    $routes->post('pages/update/(:num)', '\App\Controllers\Admin\Pages::update/$1');
    $routes->get('pages/delete/(:num)', '\App\Controllers\Admin\Pages::delete/$1');

    // Admins
    $routes->get('admins', '\App\Controllers\Admin\Admins::index');
    $routes->get('admins/create', '\App\Controllers\Admin\Admins::create');
    $routes->post('admins/store', '\App\Controllers\Admin\Admins::store');
    $routes->get('admins/edit/(:num)', '\App\Controllers\Admin\Admins::edit/$1');
    $routes->post('admins/update/(:num)', '\App\Controllers\Admin\Admins::update/$1');
    $routes->get('admins/delete/(:num)', '\App\Controllers\Admin\Admins::delete/$1');

    // Admin Profile
    $routes->get('profile', '\App\Controllers\Admin\Admins::profile');
    $routes->post('profile/update', '\App\Controllers\Admin\Admins::updateProfile');
    $routes->post('profile/enable2fa', '\App\Controllers\Admin\Admins::enable2fa');
    $routes->get('profile/disable2fa', '\App\Controllers\Admin\Admins::disable2fa');
    $routes->get('profile/send-otp', '\App\Controllers\Admin\Admins::sendProfileOtp');

    // Contact Messages
    $routes->get('contact-messages', '\App\Controllers\Admin\ContactMessages::index');
    $routes->get('contact-messages/delete/(:num)', '\App\Controllers\Admin\ContactMessages::delete/$1');

    // PayPal Transactions
    $routes->get('paypal', '\App\Controllers\Admin\PayPalTransactions::index');

    // Menu Management
    $routes->get('menus', '\App\Controllers\Admin\Menus::index');
    $routes->post('menus/store', '\App\Controllers\Admin\Menus::store');
    $routes->post('menus/update/(:num)', '\App\Controllers\Admin\Menus::update/$1');
    $routes->get('menus/delete/(:num)', '\App\Controllers\Admin\Menus::delete/$1');

    // Redirects Manager
    $routes->get('redirects', '\App\Controllers\Admin\Redirects::index');
    $routes->post('redirects/store', '\App\Controllers\Admin\Redirects::store');
    $routes->get('redirects/edit/(:num)', '\App\Controllers\Admin\Redirects::edit/$1');
    $routes->post('redirects/update/(:num)', '\App\Controllers\Admin\Redirects::update/$1');
    $routes->get('redirects/delete/(:num)', '\App\Controllers\Admin\Redirects::delete/$1');

    // Locations
    $routes->get('locations', '\App\Controllers\Admin\Locations::index');
    $routes->get('locations/create', '\App\Controllers\Admin\Locations::create');
    $routes->post('locations/store', '\App\Controllers\Admin\Locations::store');
    $routes->get('locations/edit/(:num)', '\App\Controllers\Admin\Locations::edit/$1');
    $routes->post('locations/update/(:num)', '\App\Controllers\Admin\Locations::update/$1');
    $routes->get('locations/delete/(:num)', '\App\Controllers\Admin\Locations::delete/$1');

    // Location Quotes
    $routes->get('location-quotes', '\App\Controllers\Admin\LocationQuotes::index');
    $routes->post('location-quotes/update-status/(:num)', '\App\Controllers\Admin\LocationQuotes::updateStatus/$1');
    $routes->get('location-quotes/delete/(:num)', '\App\Controllers\Admin\LocationQuotes::delete/$1');
});

// PWA Manifest
$routes->get('manifest.json', '\App\Controllers\Manifest::index');

// Public Routes
$routes->get('dashboard', function () {
    return redirect()->to('admin/dashboard');
});
$routes->get('admin', function () {
    return redirect()->to('admin/dashboard');
});
$routes->get('/', '\App\Controllers\Home::index');
$routes->get('contact', '\App\Controllers\Contact::index');
$routes->post('contact/send', '\App\Controllers\Contact::send');

// PayPal Server-Side Endpoints
$routes->post('paypal/create-order', '\App\Controllers\PayPal::createOrder');
$routes->post('paypal/capture-order', '\App\Controllers\PayPal::captureOrder');

// Projects
$routes->get('projects', '\App\Controllers\Projects::index');
$routes->get('projects/(:segment)', '\App\Controllers\Projects::show/$1');

// Locations
$routes->get('locations', '\App\Controllers\Locations::index');
$routes->get('locations/(:segment)', '\App\Controllers\Locations::show/$1');
$routes->post('locations/submit-quote', '\App\Controllers\Locations::submitQuote');

// ADD THIS: Route to handle the form submission
$routes->post('locations/submit-quote', '\App\Controllers\Locations::submitQuote');

// Posts
$routes->get('posts', '\App\Controllers\Posts::index');
$routes->get('posts/(:segment)', '\App\Controllers\Posts::show/$1');

// Pages (Catch-all for custom pages, careful with strict routes above)
$routes->get('page/(:segment)', '\App\Controllers\Pages::show/$1');
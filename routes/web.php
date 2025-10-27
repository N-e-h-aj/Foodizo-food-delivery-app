<?php

use App\Http\Controllers\AdminMenuController;
use App\Http\Controllers\AllOrders;
use App\Http\Controllers\Auth\OTPVerificationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\Managedelivery;
use App\Http\Controllers\restOrder;
use App\Http\Controllers\RiderController;
use App\Http\Controllers\search;
use App\Models\Rider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\Account;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Categories;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\Register_restaurant_Controller;
use App\Http\Controllers\RestTimingController;
use App\Http\Controllers\UserDetailsController;
use App\Http\Controllers\AllRegisterRestaurant;
use App\Http\Controllers\ProfileController;

// Models
use App\Models\Adress;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Register_restaurant;
use App\Models\User;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ------------------------- USER ROUTES -------------------------

Route::middleware(['auth', 'verified.otp', 'check.role:user'])->prefix('user')->group(function () {

    Route::get('/', function () {
        return redirect()->route('user.dashboard');

    });
    Route::get('/dashboard', function (Request $request) {
        $categories = Category::all();
        $city = $request->cookie('user_city', 'Vapi'); // default to 'Vapi' if cookie not set

        $restaurants = register_restaurant::where('verified','verified')->with(['address'])
            ->whereHas('address', function ($query) use ($city) {
                $query->where('city', $city); // Removed invalid "operator:" named parameter
            })->get();
        return view('user.dashboard', compact('categories', 'restaurants'));
    })->name('user.dashboard');
    Route::view('/food', 'user.food_item');
    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::get('/cart/{menuId}/create', [CartController::class, 'create'])->name('cart.create');
    Route::post('/cart/{menuId}', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cart}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::resource('order', OrderController::class);
    Route::get('aboutUs', fn() => view('about_us'));
    Route::get('career', fn() => view('careers'));
    Route::get('location', [search::class, 'location'])->name('location');
    Route::get('City', [search::class, 'setCity'])->name('set.city');
    Route::get('Search', [search::class, 'setView'])->name('search.setView');
    Route::get('team', fn() => view('team'));
    Route::get('corporate', fn() => view('corporate'));
    Route::get('contact_us', fn() => view('contact_us'));
    Route::get('/view-menu', [search::class, 'viewMenu']);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('user.profile.destroy');
    Route::get('/contact_us', [ContactController::class, 'create']);
    Route::post('/contact', [ContactController::class, 'store']);

});



// ------------------------- RESTAURANT ROUTES -------------------------
Route::middleware(['auth','verified.otp', 'check.role:restaurant'])->prefix('restaurant')->group(function () {

    Route::get('/dashboard', function () {
        return redirect()->route('restaurant.dashboard');
    });
    // Restaurant registration + profile
    Route::get('/dashboard', [Register_restaurant_Controller::class, 'create'])->name('restaurant.register');
    Route::get('/edit/{id}', [Register_restaurant_Controller::class, 'edit'])->name('register_restaurant.edit');
    Route::put('{id}/update', [Register_restaurant_Controller::class, 'update'])->name('register_restaurant.update');
    //    orders pages
    Route::get('/Orders', [restOrder::class, 'view'])->name('restOrder.view');
    Route::get('/Order/{order}', [restOrder::class, 'viewOne'])->name('restOrder.viewOne');
    Route::put('/Orders/accept', [restOrder::class, 'accept'])->name('restOrder.accept');
    Route::get('/orders/json', [restOrder::class, 'json'])->name('restOrder.json');
    Route::post('update/{id}', [Register_restaurant_Controller::class, 'update'])->name('restaurant.update');
    Route::get('/dashboard', action: [Register_restaurant_Controller::class, 'create'])->name('restaurant.dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/create', [Register_restaurant_Controller::class, 'store'])->name('restaurant.restaurant_register');
    Route::put('/Orders/{order}/status', [restOrder::class, 'updateStatus'])
        ->name('restOrder.updateStatus');

    // Restaurant menus
    Route::resource('menu', MenuController::class);
    Route::get('/aboutUs', fn() => view('about_us'));
    Route::get('/career', fn() => view('careers'));
    Route::get('/', [search::class, 'location'])->name('location');
    Route::get('/City', [search::class, 'setCity'])->name('set.city');
    Route::get('/Search', [search::class, 'setView'])->name('search.setView');
    Route::get('/team', fn() => view('team'));
    Route::get('/corporate', fn() => view('corporate'));
     Route::get('/contact_us', [ContactController::class, 'create']);
    Route::post('/contact', [ContactController::class, 'store']);

});

// ------------------------- ADMIN ROUTES -------------------------
Route::middleware(['auth','verified.otp', 'check.role:admin'])->prefix('admin')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('admin.dashboard', [
            'restaurantsCount' => Register_restaurant::count(),
            'categoriesCount' => Category::count(),
            'menusCount' => Menu::count(),
            'usersCount' => User::count(),
            'recentOrders' => Order::with('orderItems.restaurant', 'orderItems.menuItem', 'user')->latest()->take(5)->get(),
        ]);
    })->name('admin.dashboard');
    // profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Categories
    Route::resource('category', Categories::class)->name('get', 'category.index');
    Route::resource(
        'menu_item', AdminMenuController::class);
    Route::get('/category', [Categories::class, 'index'])->name('category.all');

    // Restaurants
    Route::resource('restaurant', AllRegisterRestaurant::class)->name('get', 'restaurant.index');
    Route::get('restaurant/{id}/editStatus', [AllRegisterRestaurant::class, 'editStatus'])->name('restaurant.editStatus');
    Route::put('restaurant/{id}/updateStatus', [AllRegisterRestaurant::class, 'updateStatus'])->name('restaurant.updateStatus');
    Route::delete('/restaurant/{rest_id}/{ad_id}', [AllRegisterRestaurant::class, 'destroy'])->name('restaurant.destroy');

    // User Details
    Route::get('/user_details', [UserDetailsController::class, 'index'])->name('user_details');
    Route::get('/add_user_details', [UserDetailsController::class, 'create'])->name('add_user_details');

    // Accounts
    Route::resource('/account', Account::class);
    //delivery boy
    Route::resource('riders', Managedelivery::class);
    Route::get('rider/{id}/editStatus', [Managedelivery::class, 'editStatus'])->name('riders.editStatus');
    Route::put('rider/{id}/updateStatus', [Managedelivery::class, 'updateStatus'])->name('riders.updateStatus');

    Route::get('/aboutUs', fn() => view('about_us'));
    Route::get('/AllOrders', [AllOrders::class, 'index'])->name('allOrders.index');
    Route::get('/AllOrders/{order}', [AllOrders::class, 'show'])->name('allOrders.show');
    Route::get('/AllOrders/{order}/edit', [AllOrders::class, 'show'])->name('allOrders.edit');
    Route::delete('/orders/{order}', [AllOrders::class, 'destroy'])->name('allOrders.destroy');
    Route::patch('/orders/{order}/status', [AllOrders::class, 'updateStatus'])
        ->name('allOrders.updateStatus');

    Route::get('/aboutUs', fn() => view('about_us'));
    Route::get('/career', fn() => view('careers'));
    Route::get('/', [search::class, 'location'])->name('location');
    Route::get('/City', [search::class, 'setCity'])->name('set.city');
    Route::get('/Search', [search::class, 'setView'])->name('search.setView');
    Route::get('/team', fn() => view('team'));
    Route::resource('contact', ContactController::class);
    Route::get('/contact_us', [ContactController::class, 'create']);
Route::get('/corporate', fn() => view('corporate'));

});

// ------------------------- DELIVERYBOY PROFILE ROUTES -------------------------

Route::middleware(['auth','verified.otp', 'check.role:delivery'])->prefix('delivery')->group(function () {
    Route::get('/', function () {
        return redirect()->route('delivery.dashboard');
    });
    // profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/ride-with-us', [RiderController::class, 'showForm'])->name('delivery.form');
    Route::get('/dashboard', [RiderController::class, 'create'])->name('delivery.dashboard');
    Route::get('/dashboard/edit', [RiderController::class, 'edit'])->name('delivery.edit');
    Route::put('/dashboard/{id}/update', [RiderController::class, 'update'])->name('delivery.update');
    Route::post('/ride-with-us', [RiderController::class, 'store'])->name('rider.store');
    // Deliveries list (Assigned deliveries view)
    Route::get('deliveries', [DeliveryController::class, 'index'])
        ->name('deliveries.index');

    // Show a specific delivery
    Route::get('deliveries/{order}', [DeliveryController::class, 'show'])
        ->name('deliveries.show');
    Route::post('deliveries/{order}/cancel', [DeliveryController::class, 'cancel'])
        ->name('deliveries.cancel');

    // Update delivery status (e.g., picked up, on the way, delivered)
    Route::post('deliveries/{order}/status', [DeliveryController::class, 'updateStatus'])
        ->name('deliveries.updateStatus');

    Route::post('deliveries/{order}/OTP', [DeliveryController::class, 'generateOTP'])
        ->name('deliveries.generateOTP');
    Route::post('deliveries/{order}/verify-otp', [DeliveryController::class, 'verifyOTP'])
        ->name('deliveries.verifyOTP');
    Route::get('Available', function () {
        $user = Auth::id();
        $delivery = Rider::where('user_id', $user)->get()->first();
        return view('delivery.delivery_boy_available', compact('delivery'));
    })->name('delivery.available');
    Route::post('toggle-status', [RiderController::class, 'toggleStatus'])->name('delivery.toggleStatus');
    Route::get('/aboutUs', fn() => view('about_us'));
    Route::get('/career', fn() => view('careers'));
    Route::get('/contact_us', [ContactController::class, 'create']);
    Route::post('/contact', [ContactController::class, 'store']);

    Route::get('/', [search::class, 'location'])->name('location');
    Route::get('/City', [search::class, 'setCity'])->name('set.city');
    Route::get('/Search', [search::class, 'setView'])->name('search.setView');
    Route::get('/team', fn() => view('team'));

    Route::get('/', fn() => view('contact_us'));

    Route::get('/corporate', fn() => view('corporate'));

});



// ------------------------- PUBLIC ROUTES -------------------------

// Route::get('/', function (Request $request) {
//     $menus = Menu::with(['restaurant', 'category', 'restaurant.address'])->get();
//     $city = $request->cookie('city');
//     if (!$city) {
//         $city = "Vapi";
//     }
//     return redirect("/");
// });
Route::get('/contact_us', [ContactController::class, 'create']);
Route::post('/contact', [ContactController::class, 'store']);

Route::get('/view-menu', [search::class, 'viewMenu']);
Route::get('/contact_us', fn() => view('contact_us'));
Route::get('/register_restaurant', fn() => view('restaurant.register_restaurant_form'));
Route::get('/team', fn() => view('team'));
Route::get('/aboutUs', fn() => view('about_us'));
Route::get('/career', fn() => view('careers'));
Route::get('/search', [search::class, 'index'])->name('search');
Route::get('/Category', [search::class, 'cat_view'])->name('cat');
Route::get('/team', fn() => view('team'));
Route::get('/corporate', fn() => view('corporate'));
Route::get('/RideWithUs', fn() => view('ride_with_us'));
Route::get('/', [search::class, 'location'])->name('location');
Route::get('/City', [search::class, 'setCity'])->name('set.city');
Route::get('/Search', [search::class, 'setView'])->name('search.setView');
// Auth scaffolding
require __DIR__ . '/auth.php';

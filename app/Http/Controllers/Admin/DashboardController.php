<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Dish;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Controlador "invokable": només té un mètode, __invoke().
     */
    public function __invoke()
    {
        return view('admin.dashboard', [
            'categoriesCount' => Category::count(),
            'dishesCount' => Dish::count(),
            'clientsCount' => User::clients()->count(),
        ]);
    }
}

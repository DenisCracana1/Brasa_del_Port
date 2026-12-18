<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\DiningTable;
use App\Models\Dish;
use App\Models\Reservation;
use App\Models\Shift;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'categoriesCount' => Category::count(),
            'dishesCount' => Dish::count(),
            'clientsCount' => User::clients()->count(),
            'tablesCount' => DiningTable::enabled()->count(),
            'shiftsCount' => Shift::enabled()->count(),
            'upcomingCount' => Reservation::where('status', Reservation::STATUS_CONFIRMED)
                ->where('starts_at', '>=', now())
                ->count(),
        ]);
    }
}

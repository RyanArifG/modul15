<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $pageTitle = 'Home';
        $positions = Position::withCount('employees')->get();

        $age20to29 = Employee::whereBetween('age', [20, 29])->count();
        $age30to39 = Employee::whereBetween('age', [30, 39])->count();
        $age40to50 = Employee::whereBetween('age', [40, 50])->count();

        return view('home', [
            'pageTitle' => $pageTitle,
            'labels' => $positions->pluck('name'),
            'counts' => $positions->pluck('employees_count'),
            'ageLabels' => ['20-29 tahun', '30-39 tahun', '40-50 tahun'],
            'ageCounts' => [$age20to29, $age30to39, $age40to50],
        ]);
    }
}

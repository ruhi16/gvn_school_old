<?php

namespace App\Http\Controllers;

use App\Http\Livewire\AdminDashboardContainerComp;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        return AdminDashboardContainerComp::class;
    }
}